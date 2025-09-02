<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreignId('item_dish_id')->references('id')->on('dishes')->cascadeOnDelete();
            $table->integer('item_quantity');
            $table->double('item_total_price');
            $table->double('item_current_price');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
