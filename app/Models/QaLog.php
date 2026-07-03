<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QaLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'modality_id',
        'status',
        'notes',
        'person'
    ];

    public function modality()
    {
        return $this->belongsTo(Modality::class);
    }
}
