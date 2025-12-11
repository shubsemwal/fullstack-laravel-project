<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchase_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('cofe_name');
            $table->string('invoice_number');
            $table->date('invoice_date');

            // Employee / Issuer Info
            $table->string('employee_name');
            $table->string('employee_phone')->nullable();
            $table->string('office_address')->nullable();

            // Company Info
            $table->string('company_name');
            $table->string('company_phone')->nullable();
            $table->string('billing_address')->nullable();
            $table->string('company_email')->nullable();
            $table->string('company_gst')->nullable();
            $table->string('shipping_address')->nullable();

            // Bank Details
            $table->string('bank_name')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('upi_qr_code')->nullable(); 

            // Terms
            $table->longText('term_and_conditions')->nullable();

            // Charges
            $table->decimal('freight_charge', 10, 2)->default(0);
            $table->decimal('courier_charge', 10, 2)->default(0);
            $table->decimal('tax_percentage', 5, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total_before_tax', 12, 2)->default(0);
            $table->decimal('total_after_tax', 12, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_invoices');
    }
};
