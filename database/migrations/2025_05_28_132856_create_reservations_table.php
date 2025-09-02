<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_id')->references('id')->on('tables')->cascadeOnDelete();
            $table->foreignId('customer_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->references('id')->on('orders')->cascadeOnUpdate()->nullOnDelete();
            $table->unsignedTinyInteger('begin_hour');
            $table->enum('time_period', [1, 2, 3]);
            $table->enum('period_shift', ['AM', 'PM']);
            $table->date('reservation_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
