<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HoaDon extends Model
{
    use HasFactory;

    protected $table = 'HOADON';

    protected $primaryKey = 'HD_MA';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'HD_MA',
        'KM_MA',
        'PTTT_MA',
        'DVC_MA',
        'NV_MA',
        'GH_MA',
        'HD_NGAYLAP',
        'HD_TONGTIEN',
        'HD_TRANGTHAI',
        'HD_TRANGTHAI_TT',
    ];

    public function chiTietHD()
    {
        return $this->hasMany(ChiTietHD::class, 'HD_MA', 'HD_MA');
    }

    public function gioHang()
    {
        return $this->belongsTo(GioHang::class, 'GH_MA', 'GH_MA');
    }

    public function phuongThucThanhToan()
    {
        return $this->belongsTo(PhuongThucThanhToan::class, 'PTTT_MA', 'PTTT_MA');
    }

    public function khuyenMai()
    {
        return $this->belongsTo(KhuyenMai::class, 'KM_MA', 'KM_MA');
    }
}