<?php
/**
 * General Configuration
 *
 * @see \CraftCms\Cms\Config\GeneralConfig
 */

use CraftCms\Cms\Config\GeneralConfig;

$isDev = env('APP_ENV') === 'local';
$isProd = env('APP_ENV') === 'production';

return GeneralConfig::create()
    ->defaultWeekStartDay(1)
    ->allowAdminChanges($isDev)
    ->disallowRobots(!$isProd);
