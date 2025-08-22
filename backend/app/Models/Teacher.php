<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
  /** @use HasFactory<\Database\Factories\TeacherFactory> */
  use HasFactory;


  protected $fillable = [
    'phone',
    'subject',
    'user_id'
  ];


  public function user()
  {
    return $this->belongsTo(User::class);
  }
  public function schedulers()
  {
    return $this->hasMany(Scheduler::class);
  }
}
