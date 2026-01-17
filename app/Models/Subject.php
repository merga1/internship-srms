<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'grade_level'];

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
