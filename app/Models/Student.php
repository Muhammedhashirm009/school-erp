<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'admission_number',
        'class',
        'status',
        'academic_year',
        'joining_date',
        'parent_name',
        'parent_phone',
        'left_at',
        'left_reason',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'left_at' => 'datetime',
    ];

    public function feeInvoices()
    {
        return $this->hasMany(FeeInvoice::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(StudentStatusHistory::class);
    }
}
