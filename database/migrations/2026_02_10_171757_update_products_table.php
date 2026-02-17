<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Добавляем недостающие поля
            if (!Schema::hasColumn('products', 'short_description')) {
                $table->text('short_description')->nullable()->after('description');
            }
            
            if (!Schema::hasColumn('products', 'material')) {
                $table->string('material')->nullable()->after('sku');
            }
            
            if (!Schema::hasColumn('products', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('is_active');
            }
            
            if (!Schema::hasColumn('products', 'views')) {
                $table->integer('views')->default(0)->after('is_featured');
            }
            
            if (!Schema::hasColumn('products', 'sales_count')) {
                $table->integer('sales_count')->default(0)->after('views');
            }
            
            // Изменяем существующие поля если нужно
            if (Schema::hasColumn('products', 'old_price')) {
                $table->decimal('old_price', 10, 2)->nullable()->change();
            }
            
            if (Schema::hasColumn('products', 'size_chart')) {
                $table->text('size_chart')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'short_description',
                'material',
                'is_featured',
                'views',
                'sales_count'
            ]);
            
            // Восстанавливаем оригинальные типы
            if (Schema::hasColumn('products', 'old_price')) {
                $table->decimal('old_price', 8, 2)->nullable()->change();
            }
            
            if (Schema::hasColumn('products', 'size_chart')) {
                $table->string('size_chart')->nullable()->change();
            }
        });
    }
};