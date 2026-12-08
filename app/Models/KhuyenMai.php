<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhuyenMai extends Model
{
    protected $table = 'KHUYENMAI';
    protected $primaryKey = 'KM_MA';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'KM_MA',
        'KM_TEN',
        'KM_TGBD',
        'KM_TGKT',
    ];

    /**
     * Quan hệ 1-nhiều với bảng ChiTietKM
     */
    public function chiTietKMs()
    {
        return $this->hasMany(ChiTietKM::class, 'KM_MA', 'KM_MA');
    }
}