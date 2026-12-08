<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\LoaiSanPham;

class NhomSanPham extends Model
{
    use HasFactory;

    protected $table = 'NHOMSANPHAM';
    protected $primaryKey = 'NSP_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'NSP_MA',
        'NSP_TEN',
    ];

    /**
     * Quan hệ với bảng LoaiSanPham (Một nhóm sản phẩm có nhiều loại sản phẩm)[cite: 1]
     */
    public function loaiSanPhams()
    {
        return $this->hasMany(LoaiSanPham::class, 'NSP_MA', 'NSP_MA');
    }
}