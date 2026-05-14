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
        Schema::create('balance_sheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('financial_periods')->onDelete('cascade');
            $table->foreignId('income_statement_id')->constrained('income_statements')->onDelete('cascade');
            $table->foreignId('cash_flow_id')->constrained('cash_flow_statements')->onDelete('cascade');

            $table->decimal('cash', 15, 2)->default(0);

            $table->decimal('accounts_receivable', 15, 2)->nullable()->default(0);
            $table->decimal('inventory', 15, 2)->nullable()->default(0);
            $table->decimal('fixed_assets', 15, 2)->nullable()->default(0);

            $table->decimal('total_assets', 15, 2)->default(0);

            $table->decimal('accounts_payable', 15, 2)->nullable()->default(0);
            $table->decimal('short_term_debt', 15, 2)->nullable()->default(0);
            $table->decimal('long_term_debt', 15, 2)->nullable()->default(0);

            $table->decimal('total_liabilities', 15, 2)->default(0);

            $table->decimal('owner_equity', 15, 2)->default(0);
            $table->decimal('retained_earnings', 15, 2)->default(0);

            $table->decimal('total_equity', 15, 2)->default(0);

            $table->timestamps();

            $table->index('period_id');
            $table->index('income_statement_id');
            $table->index('cash_flow_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('balance_sheets');
    }
};
