<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhuongThucThanhToan extends Model
{
    protected $table = 'PHUONGTHUCTHANHTOAN';
    protected $primaryKey = 'PTTT_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['PTTT_MA', 'PTTT_TEN'];

    // Quan hệ với hóa đơn
    public function hoaDon()
    {
        return $this->hasMany(HoaDon::class, 'PTTT_MA', 'PTTT_MA');
    }
}
