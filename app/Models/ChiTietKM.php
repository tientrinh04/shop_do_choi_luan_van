<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietKM extends Model
{
    protected $table = 'CHITIET_KM';
    
    // Vì bảng có khóa chính gồm nhiều cột (composite primary key), 
    // Laravel không hỗ trợ mặc định tăng tự động nên cần cấu hình như sau:
    protected $primaryKey = ['KM_MA', 'SP_MA'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'KM_MA',
        'SP_MA',
        'CTKM_TLGIAM',
    ];

    // Khai báo kiểu dữ liệu cho khóa chính nếu cần thiết
    protected $keyType = 'string';

    /**
     * Quan hệ với bảng KhuyenMai (Nhiều chi tiết thuộc một chương trình khuyến mãi)
     */
    public function khuyenMai()
    {
        return $this->belongsTo(KhuyenMai::class, 'KM_MA', 'KM_MA');
    }

    /**
     * Quan hệ với bảng SanPham (Nhiều chi tiết liên kết tới sản phẩm)
     */
    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'SP_MA', 'SP_MA');
    }
}