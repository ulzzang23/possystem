<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_histories', function (Blueprint $table) {
            $table->id();
            $table->string('table_name');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('action'); // e.g., created, updated, deleted
            $table->string('user')->nullable(); // actor identifier (username/email)
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();
            $table->dateTime('timestamp');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_histories');
    }
};
