<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('store_products');
            $table->foreignId('variant_id')->nullable()->constrained('store_product_variants')->nullOnDelete();
            $table->integer('quantity');
            $table->enum('type', ['entry', 'exit', 'adjustment']);
            $table->string('reason', 255);
            $table->string('reference_document', 100)->nullable();
            $table->foreignId('made_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_inventory_movements');
    }
};
