<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Domain ClassMonitor
    |--------------------------------------------------------------------------
    |
    | Semua nilai dapat dioverride lewat environment variable. Jangan pernah
    | menaruh kredensial di sini — file ini masuk repository.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Kehadiran Perangkat
    |--------------------------------------------------------------------------
    |
    | Perangkat dianggap "online" bila heartbeat terakhirnya arriving dalam
    | rentang waktu ini. Nilai ini juga dipakai agent untuk menentukan
    | frekuensi polling.
    |
    */

    'presence' => [
        'online_threshold_seconds' => (int) env('CLASSMONITOR_ONLINE_THRESHOLD', 60),
        'offline_threshold_seconds' => (int) env('CLASSMONITOR_OFFLINE_THRESHOLD', 180),
    ],

    /*
    |--------------------------------------------------------------------------
    | Enrollment
    |--------------------------------------------------------------------------
    */

    'enrollment' => [
        'code_ttl_minutes' => (int) env('CLASSMONITOR_ENROLLMENT_TTL', 30),
        'code_length' => (int) env('CLASSMONITOR_ENROLLMENT_CODE_LENGTH', 12),
    ],

    /*
    |--------------------------------------------------------------------------
    | Sesi Pemantauan
    |--------------------------------------------------------------------------
    |
    | Batas durasi protects server dari sesi yang menggantung ketika guru
    | menutup browser tanpa tombol "Hentikan".
    |
    */

    'monitoring' => [
        'max_session_minutes' => (int) env('CLASSMONITOR_MAX_SESSION_MINUTES', 120),
        'default_quality' => (int) env('CLASSMONITOR_DEFAULT_QUALITY', 50),
        'default_fps' => (int) env('CLASSMONITOR_DEFAULT_FPS', 2),
        'default_max_width' => (int) env('CLASSMONITOR_DEFAULT_MAX_WIDTH', 960),
        'min_quality' => 10,
        'max_quality' => 95,
        'min_fps' => 1,
        'max_fps' => 5,
        'min_max_width' => 320,
        'max_max_width' => 1920,
    ],

    /*
    |--------------------------------------------------------------------------
    | Penyimpanan Frame Layar
    |--------------------------------------------------------------------------
    |
    | Frame disimpan di cache file (bukan database) dengan TTL pendek.
    | Atur disk di bawah ke "null" untuk sepenuhnya menolak menyimpan frame
    | (hanya boleh dipakai pada konfigurasi yang benar-benar tanpa penyimpanan).
    |
    */

    'frames' => [
        'disk' => env('CLASSMONITOR_FRAME_DISK', 'local'),
        'directory' => env('CLASSMONITOR_FRAME_DIRECTORY', 'monitoring'),
        'ttl_seconds' => (int) env('CLASSMONITOR_FRAME_TTL', 120),
        'max_bytes' => (int) env('CLASSMONITOR_FRAME_MAX_BYTES', 2 * 1024 * 1024),
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limit (per menit)
    |--------------------------------------------------------------------------
    */

    'rate_limits' => [
        'enrollment' => (int) env('CLASSMONITOR_LIMIT_ENROLLMENT', 10),
        'heartbeat' => (int) env('CLASSMONITOR_LIMIT_HEARTBEAT', 120),
        'frame_upload' => (int) env('CLASSMONITOR_LIMIT_FRAME_UPLOAD', 120),
        'monitoring_start' => (int) env('CLASSMONITOR_LIMIT_MONITORING_START', 30),
    ],

];
