<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    use HasFactory;

    protected $fillable = [
        'class',
        'academic_year',
        'fee_type',
        'amount',
        'due_date',
        'frequency',
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function feeInvoices()
    {
        return $this->hasMany(FeeInvoice::class);
    }
}
