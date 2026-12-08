<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhieuNhap extends Model
{
    use HasFactory;

    protected $table = 'PHIEUNHAP';
    protected $primaryKey = 'PN_STT';
    public $incrementing = false; // Đặt true nếu PN_STT là Auto Increment trong CSDL
    protected $keyType = 'string'; // Đổi thành 'int' nếu PN_STT là số nguyên
    public $timestamps = false;

    protected $fillable = [
        'PN_STT',
        'NV_MA',
        'NPP_MASO',        
        'PN_NGAYNHAP',
    ];

    public function nhaPhanPhoi()
    {
        return $this->belongsTo(NhaPhanPhoi::class, 'NPP_MASO', 'NPP_MASO');
    }

    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'NV_MA', 'NV_MA');
    }

    public function chiTiet()
    {
        return $this->hasMany(ChiTietPN::class, 'PN_STT', 'PN_STT');
    }
}