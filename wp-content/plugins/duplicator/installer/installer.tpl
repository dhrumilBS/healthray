<?php
/**
 * Bootstrap utility to exatract the core installer
 *
 * @package Duplicator\Installer
 *
 * Custom params
 *
 * [zipmode] to force extraction zip mode
 *      installer.php?zipmode=auto
 *      installer.php?zipmode=ziparchive
 *      installer.php?zipmode=shellexec
 *
 * [force-extract-installer] to force dup-installer folder overwrite
 *      installer.php?force-extract-installer=(1|on|yes)
 *
 * [dup_folder] to change dup-installer folder name, used by the deploy system
 * only an installer folder name is accepted (dup-installer or dup-installer-[hash]-[date], not checked against this package's hash),
 * any other value uses dup-installer
 *      installer.php?dup_folder=dup-installer-[secondary package hash]
 *
 * [archive] to set the custom folder that contains the archive
 * the archive file name always comes from the embedded package hash, not from this value
 *      installer.php?archive=[archive folder]
 *
 * From the command line it installs in one run, asking the missing values only on a terminal: php installer.php --help
 */

#@@DUP_INSTALLER_CLASSES_EXPANDER@@#

namespace {

    use Duplicator\Installer\Bootstrap\BootstrapRunner;
    use Duplicator\Installer\Bootstrap\BootstrapUtils;
    use Duplicator\Installer\Bootstrap\BootstrapView;
    use Duplicator\Installer\Bootstrap\LogHandler;
    use Duplicator\Installer\Cli\CliBootstrap;

    class InstallerBootstrapData {
        const ARCHIVE_FILENAME       = '@@ARCHIVE@@';
        const ARCHIVE_SIZE           = '@@ARCHIVE_SIZE@@';
        const INSTALLER_DIR_NAME     = 'dup-installer';
        const PACKAGE_HASH           = '@@PACKAGE_HASH@@';
        const SECONDARY_PACKAGE_HASH = '@@SECONDARY_PACKAGE_HASH@@';
        const VERSION                = '@@VERSION@@';
    }

    BootstrapUtils::phpVersionCheck(BootstrapRunner::MINIMUM_PHP_VERSION);
    BootstrapRunner::initSetValues();

    // A shell run, never a web request served by the CLI binary
    if (PHP_SAPI === 'cli' && !isset($_SERVER['REQUEST_METHOD'])) {
        exit(CliBootstrap::run($_SERVER['argv'], InstallerBootstrapData::PACKAGE_HASH));
    }

    $bootError = null;
    $view = '';

    try {
        $boot = BootstrapRunner::getInstance();
        LogHandler::initErrorHandler(array($boot, 'log'));
        $bootView = new BootstrapView();
        $view = $boot->run();
    } catch (Exception $e) {
        $boot->log("[ERROR] Boot msg:" . $e->getMessage() . "\n" . $e->getTraceAsString());
        $boot->appendErrorMessage($e->getMessage());
        $view  = BootstrapView::VIEW_ERROR;
    }

    switch ($view) {
        case BootstrapView::VIEW_REDIRECT:
            $bootView->redirectToInsaller();
            break;
        case BootstrapView::VIEW_ERROR:
            $bootView->renderError();
            break;
        case BootstrapView::VIEW_PASSWORD:
            $bootView->renderPassword();
            break;
    }
}