<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    | Change this to 'nas' once you have mounted your Synology shared folder.
    | Keep it as 'local' while testing on your PC without the NAS.
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [

        // ── Local disk (default, stores on your PC) ────────────────────────
        'local' => [
            'driver' => 'local',
            'root'   => storage_path('app'),
            'throw'  => false,
        ],

        // ── Public disk ────────────────────────────────────────────────────
        'public' => [
            'driver'     => 'local',
            'root'       => storage_path('app/public'),
            'url'        => env('APP_URL') . '/storage',
            'visibility' => 'public',
            'throw'      => false,
        ],

        // ── Synology NAS disk ──────────────────────────────────────────────
        // This points to your Synology shared folder mounted as a drive.
        //
        // Windows: Mount NAS folder as Z:\ then set NAS_STORAGE_PATH=Z:/LetterFlow
        // Mac:     Mount NAS folder then set NAS_STORAGE_PATH=/Volumes/LetterFlow
        //
        'nas' => [
            'driver' => 'local',
            'root'   => env('NAS_STORAGE_PATH', 'Z:/LetterFlow'),
            'throw'  => false,
        ],

        's3' => [
            'driver'                  => 's3',
            'key'                     => env('AWS_ACCESS_KEY_ID'),
            'secret'                  => env('AWS_SECRET_ACCESS_KEY'),
            'region'                  => env('AWS_DEFAULT_REGION'),
            'bucket'                  => env('AWS_BUCKET'),
            'url'                     => env('AWS_URL'),
            'endpoint'                => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw'                   => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
