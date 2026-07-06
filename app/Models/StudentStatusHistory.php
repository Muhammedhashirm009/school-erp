<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'status_before',
        'status_after',
        'change_date',
        'reason'
    ];

    protected $casts = [
        'change_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
