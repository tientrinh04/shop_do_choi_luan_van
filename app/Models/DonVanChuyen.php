<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonVanChuyen extends Model
{
    protected $table = 'DONVANCHUYEN';
    protected $primaryKey = 'DVC_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'DVC_MA', 'DVC_TEN', 'DVC_DIACHI', 'DVC_SDT', 
        'DVC_TGBD', 'DVC_TGHOANTHANH', 'NVC_MA'
    ];

    public function hoaDon()
    {
        return $this->hasMany(HoaDon::class, 'DVC_MA', 'DVC_MA');
    }

    public function nhaVanChuyen()
    {
        return $this->belongsTo(NhaVanChuyen::class, 'NVC_MA', 'NVC_MA');
    }
}
