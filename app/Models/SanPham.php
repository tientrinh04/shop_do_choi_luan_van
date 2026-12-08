<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\LoaiSanPham;
use App\Models\NhaSanXuat;
use App\Models\GiaSanPham;
use App\Models\HinhAnhSanPham;
use App\Models\DanhGia;
use App\Models\GiaiDoanPhatTrien;
use App\Models\ChiTietPN; 

class SanPham extends Model
{
    protected $table = 'SANPHAM';
    protected $primaryKey = 'SP_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'SP_MA',
        'LSP_MA',
        'NSX_MA',
        'GDPT_MA', 
        'SP_TEN',
        'SP_MOTA',      
        'SP_GIOITINH',
        'SP_SOLUONGTON',
    ];

    public function loaiSanPham()
    {
        return $this->belongsTo(LoaiSanPham::class, 'LSP_MA', 'LSP_MA');
    }
 
    public function nhaSanXuat()
    {
        return $this->belongsTo(NhaSanXuat::class, 'NSX_MA', 'NSX_MA');
    }
    
    public function giaSanPham()
    {
        return $this->hasMany(GiaSanPham::class, 'SP_MA', 'SP_MA');
    }

    // Đã đúng tên hàm là hinhAnh theo code của bạn
    public function hinhAnh()
    {
        return $this->hasMany(HinhAnhSanPham::class, 'SP_MA', 'SP_MA');
    }
    
    public function danhGia()
    {
        return $this->hasMany(DanhGia::class, 'SP_MA', 'SP_MA')->with('phanHois');
    }

    public function giaiDoanPhatTrien()
    {
        return $this->belongsTo(GiaiDoanPhatTrien::class, 'GDPT_MA', 'GDPT_MA');
    }

    // Bổ sung quan hệ với chi tiết phiếu nhập để lấy ngày nhập[cite: 8]
    public function chiTietPN()
    {
        return $this->hasMany(ChiTietPN::class, 'SP_MA', 'SP_MA');
    }
}