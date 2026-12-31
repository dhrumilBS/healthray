<?php

declare(strict_types=1);

namespace Duplicator\Utils\UsageStatistics\Telemetry\Actions;

use InvalidArgumentException;

/**
 * An action of the plugin as telemetry names it: its key and the meaning of its free fields.
 * ActionTracker::define() declares one.
 */
class ActionDefinition
{
    const KEY_PATTERN       = '/^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/';
    const KEY_MAX_LENGTH    = 64;
    const MAX_TEXT_FIELDS   = 7;
    const MAX_NUMBER_FIELDS = 10;
    const TEXT_MAX_LENGTH   = 128;

    /** @var string */
    protected $key;
    /** @var string[] Names of the text parameters, in the order of their free fields */
    protected $textFields;
    /** @var string[] Names of the numeric parameters, in the order of their free fields */
    protected $numberFields;

    /**
     * @param string   $key          Action key, as object.verb
     * @param string[] $textFields   Names of the text parameters with few possible values, counted by value
     * @param string[] $numberFields Names of the numeric parameters, sent only with an error
     */
    public function __construct(string $key, array $textFields = [], array $numberFields = [])
    {
        if (strlen($key) > self::KEY_MAX_LENGTH || preg_match(self::KEY_PATTERN, $key) !== 1) {
            throw new InvalidArgumentException('Invalid telemetry action key: ' . $key);
        }
        if (count($textFields) > self::MAX_TEXT_FIELDS || count($numberFields) > self::MAX_NUMBER_FIELDS) {
            throw new InvalidArgumentException('Too many free fields for the telemetry action: ' . $key);
        }

        $this->key          = $key;
        $this->textFields   = array_values($textFields);
        $this->numberFields = array_values($numberFields);
    }

    /**
     * @return string[] Names of the text parameters, in the order of their free fields
     */
    public function getTextFields(): array
    {
        return $this->textFields;
    }

    /**
     * @return string[] Names of the numeric parameters, in the order of their free fields
     */
    public function getNumberFields(): array
    {
        return $this->numberFields;
    }

    /**
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }

    /**
     * Text free fields of an execution, by position. A parameter with several values keeps them all.
     *
     * @param array<string,mixed> $params Parameters of the execution, by name
     *
     * @return array<int,string[]> Values of each text field; an empty list when the parameter is missing
     */
    public function textValues(array $params): array
    {
        $values = [];
        foreach ($this->textFields as $index => $name) {
            $raw            = $params[$name] ?? [];
            $raw            = is_array($raw) ? $raw : [$raw];
            $values[$index] = [];
            foreach ($raw as $value) {
                if (is_scalar($value) && (string) $value !== '') {
                    $values[$index][] = substr((string) $value, 0, self::TEXT_MAX_LENGTH);
                }
            }
            $values[$index] = array_values(array_unique($values[$index]));
        }

        return $values;
    }

    /**
     * Numeric free fields of an execution, by position.
     *
     * @param array<string,mixed> $params Parameters of the execution, by name
     *
     * @return array<int,float>
     */
    public function numberValues(array $params): array
    {
        $values = [];
        foreach ($this->numberFields as $index => $name) {
            if (isset($params[$name]) && is_numeric($params[$name])) {
                $values[$index] = (float) $params[$name];
            }
        }

        return $values;
    }
}
