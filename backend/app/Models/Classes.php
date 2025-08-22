<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    /** @use HasFactory<\Database\Factories\ClassesFactory> */
    use HasFactory;


    protected $fillable = [
        'name',
        "capacity",
        "current_students",
        "level_id"
    ];


    public function level()
    {
        return $this->belongsTo(Subject::class);
    }
    public function students()
    {
        return $this->hasMany(Student::class);
    }
    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
    public function Attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    public function schedulers()
    {
        return $this->hasMany(Scheduler::class);
    }
}


