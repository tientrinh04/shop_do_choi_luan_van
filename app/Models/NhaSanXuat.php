<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhaSanXuat extends Model
{
    protected $table = 'NHASANXUAT';
    protected $primaryKey = 'NSX_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['NSX_MA', 'NSX_TEN'];

    public function sanPham()
    {
        return $this->hasMany(SanPham::class, 'NSX_MA', 'NSX_MA');
    }
}
