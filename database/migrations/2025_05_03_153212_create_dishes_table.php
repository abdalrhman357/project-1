<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();
            $table->string('dish_name');
            $table->text('dish_description');
            $table->decimal('dish_price', 8, 2);
            $table->string('dish_photo')->default('/folder_for_photos/categories/dDish.png');
            $table->integer('dish_serves');
            $table->unsignedInteger('dish_quantity')->default(25);
            $table->decimal('dish_rate', 8, 2)->default(0);
            $table->integer('rate_times')->default(0);
            $table->foreignId('category_id')->references('id')->on('categories')->cascadeOnDelete();
            $table->integer('dish_discount_percentage')->default(0);
            $table->integer('sell_times')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
