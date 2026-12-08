<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThoiDiem extends Model
{
    use HasFactory;

    protected $table = 'THOIDIEM';
    protected $primaryKey = 'TD_NGAY';
    public $incrementing = false;
    protected $keyType = 'string'; // Hoặc 'date' / 'datetime' tùy cấu trúc cột trong CSDL
    public $timestamps = false;

    protected $fillable = [
        'TD_NGAY',
    ];

   
    public function giaSanPhams()
    {
        return $this->hasMany(GiaSanPham::class, 'TD_NGAY', 'TD_NGAY');
    }
}