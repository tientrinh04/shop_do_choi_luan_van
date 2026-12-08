<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanhGia extends Model
{
    protected $table = 'DANHGIA';
    protected $primaryKey = 'DG_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['DG_MA', 'HD_MA', 'KH_MA', 'SP_MA', 'DG_SAO', 'DG_NOIDUNG'];

    // Quan hệ với khách hàng
    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'KH_MA', 'KH_MA');
    }

    // Quan hệ với sản phẩm
    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'SP_MA', 'SP_MA');
    }

    // Quan hệ với phản hồi (nhiều phản hồi)
    public function phanHois()
    {
        return $this->hasMany(PhanHoi::class, 'DG_MA', 'DG_MA');
    }
     public function hoaDon()
    {
        return $this->hasMany(HoaDon::class, 'DG_MA', 'DG_MA');
    }
}
