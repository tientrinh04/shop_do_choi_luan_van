<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhanHoi extends Model
{
    protected $table = 'PHANHOI';
    protected $primaryKey = 'PH_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['PH_MA', 'DG_MA', 'NV_MA', 'PH_NOIDUNG', 'PH_NGAY'];

    // Quan hệ với đánh giá
    public function danhGia()
    {
        return $this->belongsTo(DanhGia::class, 'DG_MA', 'DG_MA');
    }

    // Quan hệ với nhân viên
    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'NV_MA', 'NV_MA');
    }
}
