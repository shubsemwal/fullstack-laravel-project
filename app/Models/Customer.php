<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // Optional: Specify table name if it doesn't follow Laravel naming convention
    protected $table = 'customer';

    // Fields that are mass assignable
    protected $fillable = [
        'contact_person_name',
        'contact_person_phone',
        'contact_person_email',
        'client_company_name',
        'client_company_phone',
        'billing_address',
        'shipping_address',
        'company_email',
        'company_gst',
    ];
}
