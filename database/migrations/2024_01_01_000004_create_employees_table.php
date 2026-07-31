<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            $table->foreignId('role_id')->constrained('roles');
            $table->date('hire_date')->nullable();
            $table->enum('salary_type', ['none', 'hourly', 'daily', 'weekly', 'biweekly', 'monthly'])->default('none');
            $table->enum('payment_basis', ['none', 'attendance_hours', 'fixed_amount', 'mixed'])->default('none');
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('daily_rate', 10, 2)->nullable();
            $table->decimal('fixed_salary_amount', 10, 2)->nullable();
            $table->boolean('attendance_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
