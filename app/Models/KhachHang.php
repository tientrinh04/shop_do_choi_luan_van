<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class KhachHang extends Authenticatable
{
    use HasFactory;

    protected $table = 'KHACHHANG';
    protected $primaryKey = 'KH_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'KH_MA',
        'KH_TEN',
        'KH_DIACHI',
        'KH_SDT',
        'KH_EMAIL',
        'KH_NGAYDK',
        'KH_MATKHAU',
        'KH_AVATAR',
        'is_active',
    ];

    public function getAuthPassword()
    {
        return $this->KH_MATKHAU;
    }

    public function validateForPassportPasswordGrant($password)
    {
        return $this->KH_MATKHAU === $password;
    }

    public function check($password)
    {
        return $this->KH_MATKHAU === $password;
    }
}
