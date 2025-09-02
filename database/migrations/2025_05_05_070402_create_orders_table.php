<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_customer_id')->references('id')->on('users')->cascadeOnDelete();

            $table->foreignId('order_driver_id')->nullable()->references('id')->on('users')->cascadeOnDelete();

            $table->double('order_total_price')->nullable();

            $table->enum('order_status', ['internal', 'to_be_delivered', 'on_delivering', 'received'])->default('to_be_delivered');

            $table->enum('payment_status', ['paid', 'cash'])->default('cash');

            $table->string('location_for_delivering')->nullable();

            $table->string('order_ensuring_barcode')->nullable();

            $table->decimal('order_final_price_after_discount', 8, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
