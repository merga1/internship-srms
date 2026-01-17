<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['student_id', 'amount', 'status', 'due_date'];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
