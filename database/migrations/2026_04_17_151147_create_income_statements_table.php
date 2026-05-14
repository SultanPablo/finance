<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('income_statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('financial_periods')->onDelete('cascade');

            $table->decimal('gross_revenue', 15, 2)->default(0);
            $table->decimal('sales_discount', 15, 2)->default(0);
            $table->decimal('net_revenue', 15, 2)->default(0);

            $table->decimal('cogs', 15, 2)->default(0);
            $table->decimal('gross_profit', 15, 2)->default(0);

            $table->decimal('operating_expenses', 15, 2)->default(0);
            $table->decimal('operating_profit', 15, 2)->default(0);

            $table->decimal('other_income', 15, 2)->default(0);
            $table->decimal('other_expenses', 15, 2)->default(0);

            $table->decimal('net_profit', 15, 2)->default(0);

            $table->timestamps();

            $table->index('period_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('income_statements');
    }
};
