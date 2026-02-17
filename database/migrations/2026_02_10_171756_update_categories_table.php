<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Проверяем существование столбцов перед добавлением
            if (!Schema::hasColumn('categories', 'description')) {
                $table->text('description')->nullable()->after('slug');
            }
            
            if (!Schema::hasColumn('categories', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
            
            if (!Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('image');
            }
            
            if (!Schema::hasColumn('categories', 'order')) {
                $table->integer('order')->default(0)->after('parent_id');
            }
            
            // Удаляем существующие поля type и gender если они есть
            if (Schema::hasColumn('categories', 'type')) {
                $table->dropColumn('type');
            }
            
            if (Schema::hasColumn('categories', 'gender')) {
                $table->dropColumn('gender');
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['description', 'image', 'is_active', 'order']);
            
            // Восстанавливаем удаленные поля
            $table->string('type')->nullable();
            $table->string('gender')->nullable();
        });
    }
};