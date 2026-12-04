<?php
/*
 * Copyright © 2016-2026 Localzet Group. All rights reserved.
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'debug' => true,
    'name' => triangle_env('APP_NAME', 'Triangle App'),

    'plugin_alias' => triangle_env('APP_PLUGIN_ALIAS', 'plugin'),
    'plugin_uri' => triangle_env('APP_PLUGIN_URI', 'app'),

    'controller_suffix' => triangle_env('CONTROLLER_SUFFIX', ''),
    'controller_reuse' => triangle_env('CONTROLLER_REUSE', true),

    'http_always_200' => false,
    'http_headers' => [
        'Content-Language' => 'ru',
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Credentials' => 'true',
        'Access-Control-Allow-Methods' => '*',
        'Access-Control-Allow-Headers' => '*',
        'X-Powered-By' => 'Triangle-Core/' . Composer\InstalledVersions::getVersion('triangle/engine'),
    ],
];
