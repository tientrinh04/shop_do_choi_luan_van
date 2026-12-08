<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChiTietPN extends Model
{
    use HasFactory;

    protected $table = 'CHITIET_PN'; // tên bảng đúng
    public $incrementing = false;
    protected $primaryKey = null; // composite key
    public $timestamps = false;

    protected $fillable = [
        'SP_MA',
        'PN_STT',
        'CTPN_SL',
        'CTPN_DG',
    ];

    public function phieuNhap()
    {
        return $this->belongsTo(PhieuNhap::class, 'PN_STT', 'PN_STT');
    }

    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'SP_MA', 'SP_MA');
    }


   
}
