<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('personal_photo')->default('/folder_for_photos/users/dUser.jpg');
            $table->enum('role', ['customer', 'admin', 'delivery', 'wallet_employee']);
            $table->json('permissions_array')->nullable();
            $table->string('log_key')->nullable();
            $table->string('FSM_Token')->nullable();
            $table->timestamp('email_verified_at');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
