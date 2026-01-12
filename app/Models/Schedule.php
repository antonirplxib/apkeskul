<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Teacher;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_name',
        'teacher_name',
        'teacher_id',
        'date',
        'day',
        'start_time',
        'end_time',
        'location',
        'description',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
