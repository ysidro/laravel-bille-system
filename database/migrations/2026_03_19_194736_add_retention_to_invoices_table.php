<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->boolean('apply_retention')->default(false)->after('discount');
            $table->decimal('retention_amount', 10, 2)->default(0)->after('apply_retention');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['apply_retention', 'retention_amount']);
        });
    }
};
