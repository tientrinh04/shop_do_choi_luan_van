<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HinhAnhSanPham extends Model
{
    protected $table = 'HINHANHSANPHAM';

    protected $primaryKey = 'HA_MA';

    protected $keyType = 'string';

    // HA_MA là mã chuỗi (vd: HA001), không phải AUTO_INCREMENT
    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'HA_MA',
        'SP_MA',
        'HA_DUONGDAN',
        'HA_GOCCHUP',
        'HA_VECTOR',
    ];

    public function sanPham()
    {
        return $this->belongsTo(SanPham::class, 'SP_MA', 'SP_MA');
    }
}