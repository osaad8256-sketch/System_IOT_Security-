<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reading extends Model
{
    use HasFactory;
    protected $fillable = ['device_id', 'temperature', 'power_value', 'status', 'anomaly_probability'];

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }
}
