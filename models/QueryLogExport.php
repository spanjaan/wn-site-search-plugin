<?php

namespace SpAnjaan\Sitesearch\Models;

use Backend\Models\ExportModel;
use Winter\Storm\Database\Model;

/**
 * QueryLogExport Model
 */
class QueryLogExport extends ExportModel
{
    public function exportData($columns, $sessionKey = null)
    {
        $subscribers = QueryLog::all();
        $subscribers->each(function ($subscriber) use ($columns): void {
            $subscriber->addVisible($columns);
        });

        return $subscribers->toArray();
    }
}
