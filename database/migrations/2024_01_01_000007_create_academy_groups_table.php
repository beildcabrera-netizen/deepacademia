<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->time('schedule_start');
            $table->time('schedule_end');
            $table->string('days_of_week', 20);
            $table->integer('max_capacity');
            $table->foreignId('professor_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->integer('tolerance_minutes')->default(5);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_groups');
    }
};
