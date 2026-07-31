<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_session_id')->constrained('cash_sessions');
            $table->foreignId('enrollment_id')->constrained('academy_enrollments');
            $table->foreignId('student_id')->constrained('students');
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['cash', 'transfer', 'card']);
            $table->foreignId('promotion_id')->nullable()->constrained('academy_promotions')->nullOnDelete();
            $table->foreignId('registered_by')->constrained('users');
            $table->string('receipt_number', 50)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_payments');
    }
};
