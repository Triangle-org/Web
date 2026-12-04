<?php
/*
 * Copyright © 2016-2026 Localzet Group. All rights reserved.
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'client' => triangle_env('REDIS_CLIENT', 'predis'),

    'options' => [
        'cluster' => triangle_env('REDIS_CLUSTER', 'redis'),
        'prefix' => triangle_env('REDIS_PREFIX', 'triangle_'),
    ],

    'default' => [
        'url' => triangle_env('REDIS_URL'),
        'host' => triangle_env('REDIS_HOST', '127.0.0.1'),
        'port' => triangle_env('REDIS_PORT', '6379'),
        'password' => triangle_env('REDIS_PASSWORD'),
        'database' => triangle_env('REDIS_DB', '0'),
    ],

    'cache' => [
        'url' => triangle_env('REDIS_URL'),
        'host' => triangle_env('REDIS_HOST', '127.0.0.1'),
        'port' => triangle_env('REDIS_PORT', '6379'),
        'password' => triangle_env('REDIS_PASSWORD'),
        'database' => triangle_env('REDIS_DB_CACHE', '1'),
    ],
];