<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            $table->string('barcode', 50)->unique();
            $table->enum('card_type', ['student', 'employee']);
            $table->timestamp('printed_at')->nullable();
            $table->integer('reprinted_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('barcode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
