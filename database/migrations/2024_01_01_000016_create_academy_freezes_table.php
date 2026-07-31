<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_freezes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('academy_enrollments')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('days_requested');
            $table->integer('days_approved');
            $table->foreignId('approved_by')->constrained('users');
            $table->timestamp('approved_at');
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
            $table->text('notes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_freezes');
    }
};
