<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class DashboardStatsCache
{
    private const VERSION_KEY = 'dashboard.stats.version';

    public static function version(): int
    {
        return (int) Cache::rememberForever(self::VERSION_KEY, fn () => 1);
    }

    public static function bump(): void
    {
        $v = self::version();
        Cache::forever(self::VERSION_KEY, $v + 1);
    }
}

