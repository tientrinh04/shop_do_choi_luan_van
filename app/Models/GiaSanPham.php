<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiaSanPham extends Model
{
    use HasFactory;

    protected $table = 'GIASANPHAM';
    
    // Đối với bảng có khóa chính tổ hợp hoặc không dùng id chuẩn, 
    // không khai báo primaryKey dạng mảng để tránh lỗi truy vấn của Eloquent
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'SP_MA',
        'TD_NGAY',
        'GSP_DG',
    ];

    /**
     * Quan hệ với bảng SanPham
     */
    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'SP_MA', 'SP_MA');
    }

    /**
     * Quan hệ với bảng ThoiDiem
     */
    public function thoiDiem()
    {
        return $this->belongsTo(ThoiDiem::class, 'TD_NGAY', 'TD_NGAY');
    }
}