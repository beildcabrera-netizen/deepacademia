<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('ci_number', 20)->unique();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('full_name', 100)->virtualAs("CONCAT(first_name, ' ', last_name)");
            $table->string('phone', 20)->nullable();
            $table->string('whatsapp_phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('emergency_contact_name', 100)->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->timestamps();

            $table->index('ci_number');
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
