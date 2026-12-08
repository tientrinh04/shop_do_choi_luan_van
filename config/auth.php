<?php
return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'khachhang' => [
            'driver' => 'session',
            'provider' => 'khachhangs',
        ],

        'nhanvien' => [
        'driver' => 'session',
        'provider' => 'nhanviens',
    ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'khachhangs' => [
            'driver' => 'eloquent',
            'model' => App\Models\KhachHang::class,
        ],

        'nhanviens' => [  
            'driver' => 'eloquent',
            'model' => App\Models\NhanVien::class,
        ],
    ],
];
