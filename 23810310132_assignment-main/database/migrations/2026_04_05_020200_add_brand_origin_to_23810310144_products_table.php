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
        if (! Schema::hasTable('23810310144_products')) {
            return;
        }

        Schema::table('23810310144_products', function (Blueprint $table) {
            if (! Schema::hasColumn('23810310144_products', 'brand_origin')) {
                $table->string('brand_origin', 100)->nullable()->after('discount_percent');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('23810310144_products')) {
            return;
        }

        Schema::table('23810310144_products', function (Blueprint $table) {
            if (Schema::hasColumn('23810310144_products', 'brand_origin')) {
                $table->dropColumn('brand_origin');
            }
        });
    }
};
