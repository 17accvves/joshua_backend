<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modality extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'room_location',
        'serial_number',
        'status',
    ];

    public function qaLogs()
    {
        return $this->hasMany(QaLog::class)->orderBy('created_at', 'desc');
    }
}
