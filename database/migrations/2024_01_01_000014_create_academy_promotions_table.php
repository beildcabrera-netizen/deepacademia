<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_promotions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 20)->unique();
            $table->enum('type', ['percentage', 'fixed_amount', 'bogo', 'custom']);
            $table->decimal('value', 10, 2)->nullable();
            $table->enum('applies_to', ['enrollment', 'plan', 'product']);
            $table->foreignId('plan_id')->nullable()->constrained('academy_plans')->nullOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('max_uses')->nullable();
            $table->integer('uses_count')->default(0);
            $table->enum('requires_condition', ['none', 'bring_friend', 'min_months', 'max_months'])->default('none');
            $table->string('condition_value', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_promotions');
    }
};
