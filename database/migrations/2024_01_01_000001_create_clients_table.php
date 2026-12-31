<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tax_id')->nullable()->comment('NIT/RUC/CIF/ITBIS');
            $table->string('tax_type')->default('ITBIS')->comment('ITBIS, IVA, TAX');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('DO')->comment('DO = Dominican Republic, US = United States');
            $table->string('currency')->default('DOP')->comment('DOP, USD');
            $table->decimal('tax_rate', 5, 2)->default(18.00)->comment('ITBIS 18% RD, Tax rate USA');
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
