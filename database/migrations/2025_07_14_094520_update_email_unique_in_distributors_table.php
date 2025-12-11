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
        Schema::table('distributors', function (Blueprint $table) {
            $table->dropUnique(['email']);

            $table->string('email')->nullable()->change();
            $table->string('contact')->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->string('country')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('distributors', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->string('contact')->nullable(false)->change();
            $table->text('address')->nullable(false)->change();
            $table->string('country')->nullable(false)->change();

            $table->unique('email');
        });
    }
};
