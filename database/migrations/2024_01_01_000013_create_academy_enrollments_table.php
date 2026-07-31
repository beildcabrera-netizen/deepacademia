<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('group_id')->constrained('academy_groups');
            $table->foreignId('plan_id')->constrained('academy_plans');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('original_end_date');
            $table->decimal('price_paid', 10, 2);
            $table->enum('status', ['active', 'frozen', 'completed', 'cancelled'])->default('active');
            $table->timestamps();

            $table->index(['student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_enrollments');
    }
};
