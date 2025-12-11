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
        Schema::create('customer', function (Blueprint $table) {
            $table->id();
            $table->string('contact_person_name');
            $table->string('contact_person_phone');
            $table->string('contact_person_email')->nullable();
            $table->string('client_company_name');
            $table->string('client_company_phone');
            $table->text('billing_address')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('company_email')->unique();
            $table->string('company_gst')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer');
    }
};
