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
        Schema::table('customer', function (Blueprint $table) {
            $table->string('contact_person_name')->nullable()->change();
            $table->string('contact_person_phone')->nullable()->change();
            $table->string('client_company_name')->nullable()->change();
            $table->string('client_company_phone')->nullable()->change();
            $table->string('company_email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer', function (Blueprint $table) {
             $table->string('contact_person_name')->nullable(false)->change();
            $table->string('contact_person_phone')->nullable(false)->change();
            $table->string('client_company_name')->nullable(false)->change();
            $table->string('client_company_phone')->nullable(false)->change();
            $table->string('company_email')->nullable(false)->change();
        });
    }
};
