<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\LogsActivity;

class PurchaseInvoiceItem extends Model
{
    use HasFactory,LogsActivity;

    protected $fillable = [
        'purchase_invoice_id',
        'product_id',
        'boq_no',
        'unit',
        'quantity',
        'unit_rate',
        'amount',
        'product_notes'
    ];

    public function purchaseInvoice(): BelongsTo
    {
        return $this->belongsTo(PurchaseInvoice::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
