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
            $table->string('grievance_contact')->nullable()->after('contact');
            $table->string('grievance_email')->nullable()->after('email');
            $table->string('map_screenshot')->nullable()->after('country');
            $table->string('map_link')->nullable()->after('map_screenshot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('distributors', function (Blueprint $table) {
            $table->dropColumn('grievance_contact');
            $table->dropColumn('grievance_email');
            $table->dropColumn('map_screenshot');
            $table->dropColumn('map_link');
        });
    }
};
