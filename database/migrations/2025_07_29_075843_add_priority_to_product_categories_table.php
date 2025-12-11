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
        Schema::table('product_categories', function (Blueprint $table) {
            $table->unsignedInteger('priority')->nullable()->after('name');

            $table->unique(['main_category_id', 'priority']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
        //      $table->dropForeign(['main_category_id']);

        // $table->dropUnique('product_categories_main_category_id_priority_unique');

        $table->dropColumn('priority');
        });
    }
};
