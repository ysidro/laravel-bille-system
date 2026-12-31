<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('category', ['hosting', 'domain', 'software', 'tool', 'service', 'resource', 'other'])->default('other');
            $table->decimal('amount', 12, 2);
            $table->string('currency')->default('USD');
            $table->enum('billing_cycle', ['one_time', 'monthly', 'quarterly', 'yearly'])->default('monthly');
            $table->date('billing_date');
            $table->date('next_billing_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('provider')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
