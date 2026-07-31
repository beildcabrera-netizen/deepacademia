<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->enum('type', ['regular', 'special']);
            $table->enum('subtype', ['monthly', 'quarterly', 'semester', 'intensive', 'summer', 'private', 'therapeutic'])->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('duration_days');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_plans');
    }
};
