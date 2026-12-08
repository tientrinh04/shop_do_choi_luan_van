<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChucVu extends Model
{
    use HasFactory;

    // Nếu tên bảng không theo chuẩn Laravel (plural snake_case), khai báo:
    protected $table = 'CHUCVU';

    // Khóa chính
    protected $primaryKey = 'CV_MA';

    // Nếu khóa chính không tự tăng
    public $incrementing = false;

    protected $keyType = 'string';

    // Cho phép insert các cột này
    protected $fillable = [
        'CV_MA',
        'CV_TEN',
        'CV_CALAMVIEC',
    ];

    // Không dùng timestamps (created_at, updated_at)
    public $timestamps = false;

    // Quan hệ với nhân viên
    public function nhanviens()
    {
        return $this->hasMany(NhanVien::class, 'CV_MA', 'CV_MA');
    }
}
