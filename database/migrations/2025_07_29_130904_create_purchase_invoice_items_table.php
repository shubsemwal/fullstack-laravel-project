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
        Schema::create('purchase_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_invoice_id')->constrained()->onDelete('cascade');
            $table->integer('boq_no')->nullable();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('unit');
            $table->integer('quantity');
            $table->decimal('unit_rate', 10, 2);
            $table->decimal('amount', 10, 2)->default(0);
            $table->longText('product_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_invoice_items');
    }
};
