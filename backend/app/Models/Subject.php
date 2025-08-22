<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    /** @use HasFactory<\Database\Factories\SubjectFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        "level_id",
    ];


    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
     public function schedulers()
    {
        return $this->hasMany(Scheduler::class);
    }
}
