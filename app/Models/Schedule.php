<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_id',
        'date',
        'start_time',
        'end_time',
        'activity',
        'pic',
        'location',
        'attendance_open',
        'attendance_close',
    ];

    public function training()
    {
        return $this->belongsTo(Training::class);
    }
}