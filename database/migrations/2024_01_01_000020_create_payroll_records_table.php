<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->string('period_description', 255);
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->decimal('hours_registered', 5, 2)->default(0);
            $table->decimal('hours_expected', 5, 2)->default(0);
            $table->decimal('hours_payable', 5, 2)->default(0);
            $table->decimal('suggested_amount', 10, 2)->nullable();
            $table->decimal('amount_paid', 10, 2);
            $table->string('salary_type_snapshot', 20);
            $table->string('payment_basis_snapshot', 20);
            $table->decimal('hourly_rate_snapshot', 10, 2)->nullable();
            $table->decimal('fixed_salary_snapshot', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('registered_by')->constrained('users');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_records');
    }
};
