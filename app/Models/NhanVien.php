<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class NhanVien extends Authenticatable
{
    use Notifiable;

    protected $table = 'NHANVIEN';
    protected $primaryKey = 'NV_MA';
    public $incrementing = false; 
    public $timestamps = false;
    protected $keyType = 'string';

    protected $fillable = [
        'NV_MA',
        'CV_MA',
        'NV_TEN',
        'NV_DIACHI',
        'NV_SDT',
        'NV_EMAIL',
        'NV_NGAYSINH',
        'NV_TENDANGNHAP',
        'NV_MATKHAU',
        'NV_AVATAR'
    ];

    protected $hidden = [
        'NV_MATKHAU'
    ];

    protected $casts = [
        'NV_NGAYSINH' => 'date',
    ];

    public function getAuthPassword()
    {
        return $this->NV_MATKHAU;
    }

    public function chucvu()
    {
        return $this->belongsTo(ChucVu::class, 'CV_MA', 'CV_MA');
    }
}
