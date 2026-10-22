<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Label Domain ClassMonitor (Bahasa Indonesia)
    |--------------------------------------------------------------------------
    |
    | Dipakai oleh antarmuka React, view Blade, dan pesan error domain.
    |
    */

    'app_name' => 'ClassMonitor',
    'app_tagline' => 'Manajemen Komputer Laboratorium Kelas',

    'device' => [
        'status' => [
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'disabled' => 'Nonaktif',
        ],
        'online' => 'Online',
        'offline' => 'Offline',
        'never_seen' => 'Bel pernah terhubung',
        'last_seen' => 'Terakhir terlihat',
        'not_assigned' => 'Belum ditugaskan',
    ],

    'classroom' => [
        'role' => [
            'owner' => 'Pengelola',
            'teacher' => 'Guru',
            'observer' => 'Observator',
        ],
    ],

    'session' => [
        'status' => [
            'pending' => 'Menunggu',
            'active' => 'Aktif',
            'stopped' => 'Selesai',
            'expired' => 'Kedaluwarsa',
        ],
    ],

    'errors' => [
        'device_not_approved' => 'Perangkat ini belum disetujui sehingga tidak dapat dipantau.',
        'device_disabled' => 'Perangkat ini dinonaktifkan sehingga tidak dapat dipantau.',
        'device_offline' => 'Perangkat sedang offline. Tunggu hingga perangkat terhubung kembali.',
        'classroom_forbidden' => 'Anda tidak memiliki akses ke kelas ini.',
        'session_not_active' => 'Sesi pemantauan tidak aktif atau sudah berakhir.',
        'frame_expired' => 'Gambar layar sudah kedaluwarsa. Minta pratinjau baru.',
        'enrollment_invalid' => 'Kode enrolling tidak valid atau sudah kedaluwarsa.',
        'enrollment_used' => 'Kode enrolling sudah pernah digunakan.',
    ],

];
