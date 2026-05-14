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
        Schema::create('cash_flow_statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('financial_periods')->onDelete('cascade');
            $table->foreignId('income_statement_id')->constrained('income_statements')->onDelete('cascade');

            $table->decimal('operating_inflow', 15, 2)->default(0);
            $table->decimal('operating_outflow', 15, 2)->default(0);
            $table->decimal('net_operating', 15, 2)->default(0);

            $table->decimal('investing_inflow', 15, 2)->nullable()->default(0);
            $table->decimal('investing_outflow', 15, 2)->nullable()->default(0);
            $table->decimal('net_investing', 15, 2)->default(0);

            $table->decimal('financing_inflow', 15, 2)->nullable()->default(0);
            $table->decimal('financing_outflow', 15, 2)->nullable()->default(0);
            $table->decimal('net_financing', 15, 2)->default(0);

            $table->decimal('opening_cash', 15, 2)->default(0);
            $table->decimal('closing_cash', 15, 2)->default(0);

            $table->timestamps();

            $table->index('period_id');
            $table->index('income_statement_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_flow_statements');
    }
};
