<?php
/*
 * Copyright © 2016-2026 Localzet Group. All rights reserved.
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'default' => [
        'handlers' => [
            [
                'class' => Monolog\Handler\RotatingFileHandler::class,
                'constructor' => [
                    runtime_path(triangle_env('LOG_FILE_NAME', 'logs/triangle.log')),
                    (int)triangle_env('LOG_FILE_COUNT', 7),
                    triangle_env('LOG_FILE_LEVEL', Monolog\Logger::DEBUG),
                ],
                'formatter' => [
                    'class' => Monolog\Formatter\LineFormatter::class,
                    'constructor' => [
                        triangle_env('LOG_FILE_FORMAT'),
                        triangle_env('LOG_FILE_DATE_FORMAT', 'Y-m-d H:i:s'),
                        triangle_env('LOG_FILE_INLINE_BREAKS', true)
                    ],
                ],
            ],
        ],
    ],
];
