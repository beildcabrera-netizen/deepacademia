<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('store_suppliers');
            $table->enum('status', ['pending', 'received', 'cancelled'])->default('pending');
            $table->decimal('total', 10, 2)->default(0);
            $table->date('order_date');
            $table->date('received_date')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_purchase_orders');
    }
};
