<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietGH extends Model
{
    protected $table = 'CHITIET_GH';
    public $incrementing = false;
    protected $primaryKey = null;
    public $timestamps = false;

    protected $fillable = ['GH_MA','SP_MA','CTGH_SL','CTGH_DG'];

    public function gioHang()
    {
        return $this->belongsTo(GioHang::class, 'GH_MA', 'GH_MA');
    }

    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'SP_MA', 'SP_MA');
    }
}
