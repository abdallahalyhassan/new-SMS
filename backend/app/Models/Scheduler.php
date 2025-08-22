<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scheduler extends Model
{
    /** @use HasFactory<\Database\Factories\SchedulerFactory> */
    use HasFactory;

     protected $fillable = [
        'teacher_id',
        'class_id',
        'subject_id',
        'day_of_week',
        'period'
    ];

    public function classes()
    {
        return $this->belongsTo(Classes::class);
    }
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
