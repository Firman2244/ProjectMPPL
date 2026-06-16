<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('menu_items', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('category'); // Kopi, Non Kopi, Kue & Roti, Hidangan Utama
        $table->decimal('price', 10, 2);
        $table->string('short_desc');
        $table->text('long_desc');
        $table->string('image');
        $table->json('ingredients');
        $table->string('calories')->nullable();
        $table->decimal('rating', 2, 1)->default(0);
        $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
