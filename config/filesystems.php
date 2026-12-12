<?php

return [

    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Public storage
        |--------------------------------------------------------------------------
        |
        | Lokal:
        | PUBLIC_FILESYSTEM_DRIVER=local
        |
        | Vercel:
        | PUBLIC_FILESYSTEM_DRIVER=s3
        | Supabase S3 endpoints use a driver that omits unsupported ACL headers.
        |
        */

        'public' => env('PUBLIC_FILESYSTEM_DRIVER', 'local') === 's3'
            ? [
                'driver' => str_ends_with(
                    (string) parse_url(
                        (string) env('AWS_ENDPOINT'),
                        PHP_URL_HOST
                    ),
                    '.storage.supabase.co'
                ) ? 'supabase-s3' : 's3',
                'key' => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
                'region' => env('AWS_DEFAULT_REGION'),
                'bucket' => env('AWS_BUCKET'),
                'url' => env('AWS_URL'),
                'endpoint' => env('AWS_ENDPOINT'),
                'use_path_style_endpoint' => env(
                    'AWS_USE_PATH_STYLE_ENDPOINT',
                    true
                ),
                'visibility' => 'public',
                'throw' => true,
                'report' => true,
            ]
            : [
                'driver' => 'local',
                'root' => storage_path('app/public'),
                'url' => rtrim(
                    (string) env('APP_URL', 'http://localhost'),
                    '/'
                ).'/storage',
                'visibility' => 'public',
                'throw' => false,
                'report' => false,
            ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env(
                'AWS_USE_PATH_STYLE_ENDPOINT',
                true
            ),
            'throw' => true,
            'report' => true,
        ],

    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
