<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\LogsActivity;
use Illuminate\Support\Carbon;


class PurchaseInvoice extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'company_id',
        'bank_account_id',
        'customer_id',
        'created_by',
        'prefix',
        'invoice_number',
        'invoice_date',
        'employee_name',
        'employee_phone',
        'company_name',
        'company_phone',
        'billing_address',
        'company_email',
        'company_gst',
        'shipping_address',
        'term_and_conditions',
        'freight_charge',
        'courier_charge',
        'tax_percentage',
        'tax_amount',
        'total_before_tax',
        'total_after_tax',
        'courier_comments',
        'payment_status',
    ];

    public function createdBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function purchaseInvoiceItems(): HasMany
    {
        return $this->hasMany(PurchaseInvoiceItem::class);
    }

    protected static function booted()
    {
        static::creating(function ($invoice) {
            if (empty($invoice->prefix)) {
                throw new \Exception("Prefix is required to generate invoice number.");
            }

            $financialYear = self::getFinancialYear();
            $prefix = $invoice->prefix;

            $lastInvoice = self::where('prefix', $prefix)
                ->latest('id')
                ->first();

            $nextNumber = 1;

            if ($lastInvoice) {
                $lastNumber = $lastInvoice->invoice_number;
                $nextNumber = $lastNumber + 1;
            }

            $invoice->invoice_number = $nextNumber;
        });
    }

    public static function getFinancialYear(): string
    {
        $date = Carbon::now();
        $year = $date->year;

        if ($date->month < 4) {
            $start = $year - 1;
            $end = $year;
        } else {
            $start = $year;
            $end = $year + 1;
        }

        return $start . '-' . substr($end, -2);
    }
}
