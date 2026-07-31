<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_session_id')->constrained('cash_sessions')->onDelete('cascade');
            $table->enum('module', ['academy', 'store', 'general']);
            $table->enum('type', ['withdrawal', 'expense', 'adjustment']);
            $table->decimal('amount', 10, 2);
            $table->string('reason', 255);
            $table->foreignId('made_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
    }
};
