<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name');
            $table->date('date');
            $table->time('time');
            $table->integer('guests');
            $table->string('duration');
            $table->string('floor');
            $table->string('seating')->nullable();
            $table->string('occasion')->nullable();
            $table->text('special_requests')->nullable();
            $table->string('status')->default('awaiting_payment');
            $table->string('payment_receipt')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
