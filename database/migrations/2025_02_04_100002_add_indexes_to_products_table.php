<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Индексы для запросов в ProductFilter:
     * - price: фильтр по диапазону (>=, <=) и сортировка
     * - in_stock: фильтр по наличию
     * - rating: фильтр (>=) и сортировка
     * - created_at: сортировка "newest"
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index('price');
            $table->index('in_stock');
            $table->index('rating');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['price']);
            $table->dropIndex(['in_stock']);
            $table->dropIndex(['rating']);
            $table->dropIndex(['created_at']);
        });
    }
};
