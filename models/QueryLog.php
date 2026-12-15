<?php

namespace SpAnjaan\Sitesearch\Models;

use Cache;
use Winter\Storm\Database\Model;
use Winter\Storm\Database\Traits\Validation;

/**
 * QueryLog Model
 */
class QueryLog extends Model
{
    use Validation;

    public $timestamps = false;

    public $table = 'spanjaan_sitesearch_query_logs';

    public $fillable = [
        'query',
        'domain',
        'location',
        'useragent',
    ];

    public $rules = [
        'query' => 'required',
    ];

    /**
     * Cleanup old search queries.
     *
     * This method is called with each search. Cleanup happens
     * once a day at most.
     */
    public static function cleanup(): void
    {
        if (Cache::has('sitesearch.cleanup_locked')) {
            return;
        }

        Cache::put('sitesearch.cleanup_locked', true, now()->addDay());

        $deadline = now()->subDays((int) Settings::get('log_keep_days', 365));

        self::where('created_at', '<=', $deadline)->delete();
    }

    public function beforeCreate(): void
    {
        $this->domain = parse_url(request()->fullUrl(), PHP_URL_HOST);
        $this->location = request()->getPathInfo();
        $this->useragent = request()->userAgent();
        $this->session_id = session()->getId();
        $this->created_at = now();
    }
}
