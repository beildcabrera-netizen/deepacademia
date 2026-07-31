<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credit_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('enrollment_id')->nullable()->constrained('academy_enrollments')->nullOnDelete();
            $table->decimal('amount', 10, 2);
            $table->text('reason');
            $table->foreignId('adjusted_by')->constrained('users');
            $table->foreignId('applied_to_payment_id')->nullable()->constrained('academy_payments')->nullOnDelete();
            $table->enum('status', ['pending', 'applied', 'expired'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_adjustments');
    }
};
