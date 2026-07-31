<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->date('date');
            $table->time('entry_time');
            $table->time('exit_time')->nullable();
            $table->enum('entry_method', ['barcode', 'manual']);
            $table->enum('exit_method', ['barcode', 'manual'])->nullable();
            $table->foreignId('entry_verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('exit_verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['inside', 'completed', 'auto_closed', 'paused'])->default('inside');
            $table->decimal('raw_hours', 5, 2)->nullable();
            $table->decimal('payable_hours', 5, 2)->nullable();
            $table->time('paused_at')->nullable();
            $table->time('resumed_at')->nullable();
            $table->integer('total_pause_minutes')->default(0);
            $table->time('auto_closed_at')->nullable();
            $table->timestamps();

            $table->index(['employee_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_attendances');
    }
};
