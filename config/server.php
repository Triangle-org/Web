<?php
/*
 * Copyright © 2016-2026 Localzet Group. All rights reserved.
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'error_reporting' => E_ALL,
    'default_timezone' => triangle_env('APP_TIMEZONE', 'Europe/Moscow'),

    // Для основного сервера
    'name' => triangle_env('APP_NAME', 'Triangle App'),
    'count' => triangle_env('SERVER_COUNT', cpu_count() * 4),

    'listen' => triangle_env('SERVER_LISTEN', 'http://127.0.0.1:8000'),
    'context' => [],

    'user' => triangle_env('SERVER_USER', ''),
    'group' => triangle_env('SERVER_GROUP', ''),

    'reloadable' => triangle_env('SERVER_RELOADABLE', true),
    'reusePort' => triangle_env('SERVER_REUSE_PORT', false),

    'handler' => Triangle\Http\App::class,
    'constructor' => [
        'requestClass' => Triangle\Request::class,
        'logger' => support\Log::channel(),
        'basePath' => run_path(),
        'appPath' => run_path('app'),
        'configPath' => run_path('config'),
        'publicPath' => run_path('public'),
        'runtimePath' => run_path('runtime'),
    ],

    // Для мастер-процесса
    'master' => [
        // Все пути относительны внутри runtime_path()
        'pidFile' => triangle_env('SERVER_FILE_PID', 'triangle.pid'),
        'statusFile' => triangle_env('SERVER_FILE_STATUS', 'triangle.status'),
        'stdoutFile' => triangle_env('SERVER_FILE_STDOUT', 'logs/stdout.log'),
        'logFile' => triangle_env('SERVER_FILE_LOG', 'logs/server.log'),
    ]
];
