<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_session_id')->constrained('cash_sessions');
            $table->decimal('total', 10, 2);
            $table->enum('payment_method', ['cash', 'transfer', 'card', 'mixed']);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->foreignId('registered_by')->constrained('users');
            $table->string('ticket_number', 50)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_sales');
    }
};
