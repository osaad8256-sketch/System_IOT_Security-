<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;
    protected $fillable = ['reading_id', 'device_id', 'message', 'severity'];

    public function reading()
    {
        return $this->belongsTo(Reading::class);
    }
}
