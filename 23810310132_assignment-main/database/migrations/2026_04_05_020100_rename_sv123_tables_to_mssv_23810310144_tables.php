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
        if (Schema::hasTable('sv123_products')) {
            Schema::table('sv123_products', function (Blueprint $table) {
                $table->dropForeign(['category_id']);
            });
        }

        if (Schema::hasTable('sv123_categories') && ! Schema::hasTable('23810310144_categories')) {
            Schema::rename('sv123_categories', '23810310144_categories');
        }

        if (Schema::hasTable('sv123_products') && ! Schema::hasTable('23810310144_products')) {
            Schema::rename('sv123_products', '23810310144_products');
        }

        if (Schema::hasTable('23810310144_products')) {
            Schema::table('23810310144_products', function (Blueprint $table) {
                $table->foreign('category_id')
                    ->references('id')
                    ->on('23810310144_categories')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('23810310144_products')) {
            Schema::table('23810310144_products', function (Blueprint $table) {
                $table->dropForeign(['category_id']);
            });
        }

        if (Schema::hasTable('23810310144_products') && ! Schema::hasTable('sv123_products')) {
            Schema::rename('23810310144_products', 'sv123_products');
        }

        if (Schema::hasTable('23810310144_categories') && ! Schema::hasTable('sv123_categories')) {
            Schema::rename('23810310144_categories', 'sv123_categories');
        }

        if (Schema::hasTable('sv123_products')) {
            Schema::table('sv123_products', function (Blueprint $table) {
                $table->foreign('category_id')
                    ->references('id')
                    ->on('sv123_categories')
                    ->onDelete('cascade');
            });
        }
    }
};
