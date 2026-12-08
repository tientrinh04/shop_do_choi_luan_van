<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NhaPhanPhoi extends Model
{
    use HasFactory;

    protected $table = 'NHAPHANPHOI';
    protected $primaryKey = 'NPP_MASO';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'NPP_MASO',
        'NPP_TEN',
        'NPP_MOTA',
    ];

    // Quan hệ với chi tiết phiếu nhập
    public function chiTietPhieuNhap()
    {
        return $this->hasMany(ChiTietPN::class, 'NPP_MASO', 'NPP_MASO');
    }
}
