<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiaiDoanPhatTrien extends Model
{
    use HasFactory;

    protected $table = 'GIAIDOANPHATTRIEN';
    
    protected $primaryKey = 'GDPT_MA';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'GDPT_MA',
        'GDPT_TEN',
        'GDPT_DT_MIN',
        'GDPT_DT_MAX',
        'GDPT_MOTA',
    ];

    // Một giai đoạn phát triển (độ tuổi) sẽ có nhiều sản phẩm thuộc về nó
    public function sanPhams()
    {
        return $this->hasMany(SanPham::class, 'GDPT_MA', 'GDPT_MA');
    }
}