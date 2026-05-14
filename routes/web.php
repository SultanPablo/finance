<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->prefix('app')->group(function () {

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return Inertia::render('Admin/Dashboard');
        })->name('dashboard');

        // Financial Periods
        Route::resource('financial-periods', \App\Http\Controllers\Admin\FinancialPeriodController::class);
        Route::post('financial-periods/{financialPeriod}/finalize', [\App\Http\Controllers\Admin\FinancialPeriodController::class, 'finalize'])
            ->name('financial-periods.finalize');

        // Operating Expenses
        Route::get('operating-expenses', [\App\Http\Controllers\Admin\OperatingExpenseController::class, 'index'])->name('operating-expenses.index');
        Route::post('operating-expenses', [\App\Http\Controllers\Admin\OperatingExpenseController::class, 'store'])->name('operating-expenses.store');
        Route::put('operating-expenses/{operatingExpense}', [\App\Http\Controllers\Admin\OperatingExpenseController::class, 'update'])->name('operating-expenses.update');
        Route::delete('operating-expenses/{operatingExpense}', [\App\Http\Controllers\Admin\OperatingExpenseController::class, 'destroy'])->name('operating-expenses.destroy');

        // Other Income / Expenses
        Route::get('other-income-expenses', [\App\Http\Controllers\Admin\OtherIncomeExpenseController::class, 'index'])->name('other-income-expenses.index');
        Route::post('other-income-expenses', [\App\Http\Controllers\Admin\OtherIncomeExpenseController::class, 'store'])->name('other-income-expenses.store');
        Route::put('other-income-expenses/{otherIncomeExpense}', [\App\Http\Controllers\Admin\OtherIncomeExpenseController::class, 'update'])->name('other-income-expenses.update');
        Route::delete('other-income-expenses/{otherIncomeExpense}', [\App\Http\Controllers\Admin\OtherIncomeExpenseController::class, 'destroy'])->name('other-income-expenses.destroy');

        // Income Statements
        Route::get('financial-periods/{financialPeriod}/income-statement', [\App\Http\Controllers\Admin\IncomeStatementController::class, 'show'])->name('income-statements.show');
        Route::get('financial-periods/{financialPeriod}/income-statement/generate', [\App\Http\Controllers\Admin\IncomeStatementController::class, 'generate'])->name('income-statements.generate');
        Route::post('financial-periods/{financialPeriod}/income-statement', [\App\Http\Controllers\Admin\IncomeStatementController::class, 'store'])->name('income-statements.store');

        // Cash Flow Statements
        Route::get('financial-periods/{financialPeriod}/cash-flow', [\App\Http\Controllers\Admin\CashFlowStatementController::class, 'show'])->name('cash-flow.show');
        Route::post('financial-periods/{financialPeriod}/cash-flow', [\App\Http\Controllers\Admin\CashFlowStatementController::class, 'store'])->name('cash-flow.store');

        // Balance Sheets
        Route::get('financial-periods/{financialPeriod}/balance-sheet', [\App\Http\Controllers\Admin\BalanceSheetController::class, 'show'])->name('balance-sheet.show');
        Route::post('financial-periods/{financialPeriod}/balance-sheet', [\App\Http\Controllers\Admin\BalanceSheetController::class, 'store'])->name('balance-sheet.store');
    });

    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Staff\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('kategori', \App\Http\Controllers\Staff\KategoriController::class);
        Route::resource('produk', \App\Http\Controllers\Staff\ProdukController::class);
        Route::get('/pos', [\App\Http\Controllers\Staff\PosController::class, 'index'])->name('pos');
        Route::post('/pos', [\App\Http\Controllers\Staff\PosController::class, 'store'])->name('pos.store');
        Route::get('/history', [\App\Http\Controllers\Staff\HistoryController::class, 'index'])->name('history');
        Route::get('/history/{transaksi}', [\App\Http\Controllers\Staff\HistoryController::class, 'show'])->name('history.show');
        Route::get('/profile', [\App\Http\Controllers\Staff\ProfileController::class, 'edit'])->name('profile');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
