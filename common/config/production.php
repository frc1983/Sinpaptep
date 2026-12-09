<?php

/**
 * Production-only overrides.
 *
 * This file is loaded after *-local.php files so stale configuration left on a
 * shared hosting account can never replace credentials provided at deploy time.
 */
if (!defined('YII_ENV') || YII_ENV !== 'prod') {
    return [];
}

return [
    'components' => [
        'db' => [
            'dsn' => app_env('DB_DSN', ''),
            'username' => app_env('DB_USERNAME', ''),
            'password' => app_env('DB_PASSWORD', ''),
        ],
        'mailer' => [
            'useFileTransport' => filter_var(app_env('MAILER_USE_FILE_TRANSPORT', '0'), FILTER_VALIDATE_BOOLEAN),
            'transport' => [
                'dsn' => app_env('MAILER_DSN', ''),
            ],
        ],
    ],
];
