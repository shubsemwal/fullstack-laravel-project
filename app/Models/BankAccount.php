<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class BankAccount extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'company_id',
        'bank_name',
        'branch_name',
        'account_number',
        'ifsc_code',
        'upi_qr_code',
        'is_active',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
