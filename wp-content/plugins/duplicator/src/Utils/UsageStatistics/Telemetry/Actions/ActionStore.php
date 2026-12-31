<?php

declare(strict_types=1);

namespace Duplicator\Utils\UsageStatistics\Telemetry\Actions;

use Duplicator\Utils\UsageStatistics\Telemetry\TelemetryEntity;

/**
 * Action rows a request collects in memory and hands to the telemetry entity once, when it ends.
 * The entity decides what is kept.
 */
class ActionStore
{
    /** @var array<string,array<string,int>> Executions of each row key collected by this request, by outcome */
    private $pendingCounts = [];
    /** @var array<int,array{key:string,cap:string,row:array<string,scalar>}> Error rows collected by this request */
    private $pendingErrors = [];
    /** @var array<string,array<string,int>> Executions the last getEvents() read, by row key and outcome */
    private $readCounts = [];
    /** @var array<string,array<string,scalar>> Error rows the last getEvents() read, by the key of their error */
    private $readErrors = [];

    /**
     * Collect one execution of an action: how it ended and, when a failure stopped it, that failure.
     *
     * @param string               $action   Action key
     * @param string               $origin   Who asked for the action
     * @param array<int,string[]>  $texts    Values of the text free fields, by position
     * @param array<int,float>     $numbers  Numeric free fields, by position
     * @param string               $outcome  One of the ActionTracker::OUTCOME_* constants
     * @param ?array<string,mixed> $error    failure_code, severity, error_message and operation of the failure
     * @param float                $duration Duration of the execution in seconds
     *
     * @return void
     */
    public function add(string $action, string $origin, array $texts, array $numbers, string $outcome, ?array $error, float $duration): void
    {
        foreach (self::countCombinations($texts) as $combination) {
            $key = (string) wp_json_encode([$action, $origin, $combination]);
            $this->pendingCounts[$key][$outcome] = ($this->pendingCounts[$key][$outcome] ?? 0) + 1;
        }

        if ($error === null) {
            return;
        }

        $row = [
            'action'        => $action,
            'origin'        => $origin,
            'operation'     => (string) $error['operation'],
            'failure_code'  => (int) $error['failure_code'],
            'severity'      => (string) $error['severity'],
            'error_message' => (string) $error['error_message'],
            'occurred_at'   => time(),
            'duration'      => round($duration, 3),
            'occurrences'   => 1,
        ];
        foreach ($texts as $index => $values) {
            if ($values !== []) {
                $row['s' . ($index + 1)] = implode(',', $values);
            }
        }
        foreach ($numbers as $index => $value) {
            $row['n' . ($index + 1)] = $value;
        }

        $this->pendingErrors[] = [
            // The same error again is counted on its row: only its time and the numeric fields are left out
            'key' => (string) wp_json_encode([$action, $origin, $row['operation'], $row['failure_code'], $row['severity'], $row['error_message'], $texts]),
            'cap' => $action . '|' . $row['error_message'],
            'row' => $row,
        ];
    }

    /**
     * Hand what this request collected to the telemetry entity. Called once, when the request ends.
     *
     * @return void
     */
    public function persist(): void
    {
        if ($this->pendingCounts === [] && $this->pendingErrors === []) {
            return;
        }

        TelemetryEntity::getInstance()->addActionRows($this->pendingCounts, $this->pendingErrors);
        $this->pendingCounts = [];
        $this->pendingErrors = [];
    }

    /**
     * The stored rows of the period as telemetry events, counts first.
     *
     * @return array<int,array{event_type:string,fields:array<string,scalar>}>
     */
    public function getEvents(): array
    {
        $entity           = TelemetryEntity::getInstance();
        $this->readCounts = $entity->getActionCounts();
        $this->readErrors = $entity->getActionErrors();
        $events           = [];
        foreach ($this->readCounts as $key => $count) {
            $parts = json_decode((string) $key, true);
            if (!is_array($parts) || count($parts) !== 3 || !is_array($parts[2])) {
                continue;
            }
            $fields = [
                'action'        => (string) $parts[0],
                'origin'        => (string) $parts[1],
                'ok_count'      => (int) ($count[ActionTracker::OUTCOME_OK] ?? 0),
                'failed_count'  => (int) ($count[ActionTracker::OUTCOME_FAILED] ?? 0),
                'handled_count' => (int) ($count[ActionTracker::OUTCOME_HANDLED] ?? 0),
                'period_start'  => $entity->getActionPeriodStart(),
            ];
            foreach ($parts[2] as $index => $value) {
                if ($value !== '') {
                    $fields['s' . ((int) $index + 1)] = (string) $value;
                }
            }
            $events[] = [
                'event_type' => 'action_count',
                'fields'     => $fields,
            ];
        }
        foreach ($this->readErrors as $row) {
            $events[] = [
                'event_type' => 'action_error',
                'fields'     => $row,
            ];
        }

        return $events;
    }

    /**
     * Start a new period after a send: drop the rows the last getEvents() read, keeping the ones
     * written since then.
     *
     * @return void
     */
    public function startNewPeriod(): void
    {
        TelemetryEntity::getInstance()->startNewActionPeriod($this->readCounts, $this->readErrors);
        $this->readCounts = [];
        $this->readErrors = [];
    }

    /**
     * Drop everything, stored and collected.
     *
     * @return void
     */
    public function clear(): void
    {
        $this->pendingCounts = [];
        $this->pendingErrors = [];
        $this->readCounts    = [];
        $this->readErrors    = [];
        TelemetryEntity::getInstance()->clearActions();
    }

    /**
     * Rows that count one execution: the total row, with every text field empty, and one row per
     * combination of the values of the text fields.
     *
     * @param array<int,string[]> $texts Values of the text free fields, by position
     *
     * @return array<int,string[]> Text fields of each row, by position
     */
    private static function countCombinations(array $texts): array
    {
        $total = array_fill(0, count($texts), '');
        $rows  = [[]];
        $any   = false;
        foreach ($texts as $values) {
            if ($values !== []) {
                $any = true;
            }
            $next = [];
            foreach ($rows as $row) {
                foreach ($values === [] ? [''] : $values as $value) {
                    $next[] = array_merge($row, [$value]);
                }
            }
            $rows = $next;
        }

        return $any ? array_merge([$total], $rows) : [$total];
    }
}
