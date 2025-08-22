<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    /** @use HasFactory<\Database\Factories\QuestionFactory> */
    use HasFactory;
    protected $fillable = [
        'type',
        'question',
        'options',
        'correct_answer',
        'points',
        'subject_id'
    ];

     public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function exams()
    {
        return $this->belongsToMany(Exam::class);
    }
}
