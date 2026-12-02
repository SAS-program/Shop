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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('category');      // Категория (Обувь, Аксессуары)
            $table->string('subcategory');   // Подкатегория (Кроссовки, Ботинки)
            $table->string('manufacturer');  // Производство
            $table->string('name');          // Наименование
            $table->string('image')->nullable(); // Путь к изображению
            $table->text('composition');     // Состав
            $table->text('description');     // Описание
            $table->decimal('price', 10, 2); // Цена в рублях
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
