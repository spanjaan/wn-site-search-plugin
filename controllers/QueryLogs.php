<?php

namespace SpAnjaan\Sitesearch\Controllers;

use Backend\Behaviors\FormController;
use Backend\Behaviors\ImportExportController;
use Backend\Behaviors\ListController;
use Backend\Classes\Controller;
use BackendMenu;
use System\Classes\SettingsManager;

/**
 * Query Logs Backend Controller
 */
class QueryLogs extends Controller
{
    /**
     * @var array Behaviors that are implemented by this controller.
     */
    public $implement = [
        FormController::class,
        ListController::class,
        ImportExportController::class,
    ];

    public $formConfig = 'config_form.yaml';

    public $listConfig = 'config_list.yaml';

    public $importExportConfig = 'config_import_export.yaml';

    public $requiredPermissions = ['spanjaan.sitesearch.view_log'];

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Winter.System', 'system', 'settings');
        SettingsManager::setContext('SpAnjaan.Sitesearch', 'querylogs');
    }
}
