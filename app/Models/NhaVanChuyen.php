<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhaVanChuyen extends Model
{
    protected $table = 'NHAVANCHUYEN'; // tên bảng trong DB
    protected $primaryKey = 'NVC_MA';    // khóa chính
    public $incrementing = false;        // KHÔNG tự tăng
    protected $keyType = 'string';       // CHAR/STRING
    public $timestamps = false;          // không có created_at, updated_at

    protected $fillable = [
        'NVC_MA',
        'NVC_TEN',
        'NVC_CHIPHI',
        'NVC_MOTA',
    ];

    // Quan hệ với đơn vận chuyển
    public function donvanchuyen()
    {
        return $this->hasMany(DonVanChuyen::class, 'NVC_MA', 'NVC_MA');
    }
}
