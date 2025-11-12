<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->dateTime('order_date');
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->unsignedBigInteger('cash_id')->nullable();
            $table->decimal('total_cost_before', 15, 2)->default(0);
            $table->decimal('percent_discount', 5, 2)->default(0);
            $table->decimal('amount_discount', 15, 2)->default(0);
            $table->decimal('input_payment', 15, 2)->default(0);
            $table->decimal('return_payment', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->string('status')->default('pending');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->string('type_payment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
