<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SanPham; 
use App\Models\NhomSanPham;

class LoaiSanPham extends Model
{
    use HasFactory;

    protected $table = 'LOAISANPHAM';
    protected $primaryKey = 'LSP_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'LSP_MA',
        'NSP_MA', 
        'LSP_TEN',
        'LSP_GHICHU'
    ];

    public function nhomSanPham()
    {
        return $this->belongsTo(NhomSanPham::class, 'NSP_MA', 'NSP_MA');
    }

    public function sanPhams()
    {
        return $this->hasMany(SanPham::class, 'LSP_MA', 'LSP_MA');
    }
}