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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Назва туру (для відображення в картці)
            $table->text('description')->nullable(); // Детальний опис
            $table->integer('price'); // Вартість
            $table->string('image')->nullable(); // Посилання на фото (URL)
            
            // Зв'язок з таблицею категорій для фільтрації
            // Переконайся, що міграція категорій створена раніше за цю!
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};