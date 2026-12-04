<?php
/*
 * Copyright © 2016-2026 Localzet Group. All rights reserved.
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

return [
    'default' => triangle_env('DB_CONNECTION', 'mysql'),
    'connections' => [
        'sqlite' => [
            'driver' => 'sqlite',
            'url' => triangle_env('DB_SQLITE_URL', triangle_env('DB_URL')),
            'prefix' => triangle_env('DB_SQLITE_PREFIX', triangle_env('DB_PREFIX', '')),
            'database' => base_path(triangle_env('DB_SQLITE_DATABASE', triangle_env('DB_DATABASE', 'resources/database.sqlite'))),
            'foreign_key_constraints' => triangle_env('DB_FOREIGN_KEYS', true),
        ],

        'mysql' => [
            'driver' => 'mysql',
            'url' => triangle_env('DB_MYSQL_URL', triangle_env('DB_URL')),
            'host' => triangle_env('DB_MYSQL_HOST', triangle_env('DB_HOST', '127.0.0.1')),
            'port' => triangle_env('DB_MYSQL_PORT', triangle_env('DB_PORT', 3306)),
            'prefix' => triangle_env('DB_MYSQL_PREFIX', triangle_env('DB_PREFIX', '')),
            'database' => triangle_env('DB_MYSQL_DATABASE', triangle_env('DB_DATABASE', 'database')),
            'username' => triangle_env('DB_MYSQL_USERNAME', triangle_env('DB_USERNAME', 'root')),
            'password' => triangle_env('DB_MYSQL_PASSWORD', triangle_env('DB_PASSWORD', '')),
            'charset' => triangle_env('DB_MYSQL_CHARSET', triangle_env('DB_CHARSET', 'utf8mb4')),
            'unix_socket' => triangle_env('DB_MYSQL_SOCKET', triangle_env('DB_SOCKET', '')),
            'collation' => 'utf8mb4_unicode_ci',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                (defined('Pdo\\Mysql::ATTR_SSL_CA')
                    ? constant('Pdo\\Mysql::ATTR_SSL_CA')
                    : PDO::MYSQL_ATTR_SSL_CA) => triangle_env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => triangle_env('DB_PGSQL_URL', triangle_env('DB_URL')),
            'host' => triangle_env('DB_PGSQL_HOST', triangle_env('DB_HOST', '127.0.0.1')),
            'port' => triangle_env('DB_PGSQL_PORT', triangle_env('DB_PORT', 5432)),
            'prefix' => triangle_env('DB_PGSQL_PREFIX', triangle_env('DB_PREFIX', '')),
            'database' => triangle_env('DB_PGSQL_DATABASE', triangle_env('DB_DATABASE', 'database')),
            'username' => triangle_env('DB_PGSQL_USERNAME', triangle_env('DB_USERNAME', 'root')),
            'password' => triangle_env('DB_PGSQL_PASSWORD', triangle_env('DB_PASSWORD', '')),
            'charset' => triangle_env('DB_PGSQL_CHARSET', triangle_env('DB_CHARSET', 'utf8')),
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => 'prefer',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => triangle_env('DB_SQLSRV_URL', triangle_env('DB_URL')),
            'host' => triangle_env('DB_SQLSRV_HOST', triangle_env('DB_HOST', '127.0.0.1')),
            'port' => triangle_env('DB_SQLSRV_PORT', triangle_env('DB_PORT', 1433)),
            'prefix' => triangle_env('DB_SQLSRV_PREFIX', triangle_env('DB_PREFIX', '')),
            'database' => triangle_env('DB_SQLSRV_DATABASE', triangle_env('DB_DATABASE', 'database')),
            'username' => triangle_env('DB_SQLSRV_USERNAME', triangle_env('DB_USERNAME', 'root')),
            'password' => triangle_env('DB_SQLSRV_PASSWORD', triangle_env('DB_PASSWORD', '')),
            'charset' => triangle_env('DB_SQLSRV_CHARSET', triangle_env('DB_CHARSET', 'utf8')),
            'encrypt' => triangle_env('DB_SQLSRV_ENCRYPT', triangle_env('DB_ENCRYPT', 'yes')),
            'trust_server_certificate' => triangle_env('DB_SQLSRV_TRUST_SERVER_CERTIFICATE', 'false'),
            'prefix_indexes' => true,
        ],

        'mongodb' => [
            'driver' => 'mongodb',
            'url' => triangle_env('DB_MONGODB_URL', triangle_env('DB_URL')),
            'host' => triangle_env('DB_MONGODB_HOST', triangle_env('DB_HOST', '127.0.0.1')),
            'port' => triangle_env('DB_MONGODB_PORT', triangle_env('DB_PORT', 27017)),
            'database' => triangle_env('DB_MONGODB_DATABASE', triangle_env('DB_DATABASE', 'database')),
            'username' => triangle_env('DB_MONGODB_USERNAME', triangle_env('DB_USERNAME', 'root')),
            'password' => triangle_env('DB_MONGODB_PASSWORD', triangle_env('DB_PASSWORD', '')),
            'options' => [
                'directConnection' => triangle_env('DB_MONGODB_DIRECT_CONNECTION', 'true'),
                'authSource' => triangle_env('DB_MONGODB_AUTH_SOURCE', 'admin'),
                'appname' => triangle_env('DB_MONGODB_APP_NAME', triangle_env('APP_NAME', 'Triangle App')),
            ],
        ],
    ],
];
