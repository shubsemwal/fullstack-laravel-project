<?php

namespace App\Models;

use Filament\Panel\Concerns\HasFont;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'prefix',
        'office_address',
    ];

    // Alias for compatibility with form repeater and creation logic
    public function bank_accounts()
    {
        return $this->bankAccounts();
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class);
    }
}
