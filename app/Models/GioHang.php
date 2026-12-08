<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GioHang extends Model
{
    use HasFactory;

    // Tên bảng
    protected $table = 'GIOHANG';

    // Khóa chính
    protected $primaryKey = 'GH_MA';

    // Khóa chính không phải auto-increment
    public $incrementing = false;

    // Kiểu dữ liệu khóa chính
    protected $keyType = 'string';

    // Không dùng timestamps (created_at, updated_at)
    public $timestamps = false;

    // Các cột có thể gán giá trị hàng loạt
    protected $fillable = [
        'GH_MA',
        'KH_MA',
    ];

    // Quan hệ với KhachHang
    public function khachhang()
    {
        return $this->belongsTo(KhachHang::class, 'KH_MA', 'KH_MA');
    }

    // Quan hệ với ChiTietGioHang (nếu có)
    public function chiTiet()
    {
        return $this->hasMany(ChiTietGH::class, 'GH_MA', 'GH_MA');
    }
}
