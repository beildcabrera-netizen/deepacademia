<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('enrollment_id')->constrained('academy_enrollments');
            $table->foreignId('group_id')->constrained('academy_groups');
            $table->date('date');
            $table->time('entry_time');
            $table->enum('entry_method', ['barcode', 'manual']);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_within_window')->default(true);
            $table->integer('minutes_late')->default(0);
            $table->timestamps();

            $table->unique(['student_id', 'date']);
            $table->index(['group_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_student_attendances');
    }
};
