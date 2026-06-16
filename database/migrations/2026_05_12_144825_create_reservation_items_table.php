<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('reservation_items', function (Blueprint $table) {
        $table->id();
        $table->string('reservation_id');
        $table->foreign('reservation_id')->references('id')->on('reservations')->cascadeOnDelete();
        $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
        $table->integer('quantity');
        $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation_items');
    }
};
