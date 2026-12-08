<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChiTietHD extends Model
{
    use HasFactory;

    protected $table = 'CHITIET_HD';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['HD_MA','SP_MA','CTHD_SL','CTHD_DG'];

    public function hoaDon()
    {
        return $this->belongsTo(HoaDon::class, 'HD_MA', 'HD_MA');
    }

    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'SP_MA', 'SP_MA');
    }
}
