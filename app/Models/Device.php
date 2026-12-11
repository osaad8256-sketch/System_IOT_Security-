<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_code',
        'name',
        'status',
        'last_seen_at',
    ];

    /**
     * علاقة الجهاز بالقراءات (Readings)
     * الجهاز الواحد ليه قراءات كتير
     */
    public function readings()
    {
        return $this->hasMany(Reading::class, 'device_id', 'device_code');
    }
}
