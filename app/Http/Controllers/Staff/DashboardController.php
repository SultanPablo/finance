<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisWeek = [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()];
        $thisMonth = [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()];

        $stats = [
            'daily_sales' => Transaksi::where('status', 'selesai')->whereDate('tanggal', $today)->sum('grand_total'),
            'weekly_sales' => Transaksi::where('status', 'selesai')->whereBetween('tanggal', $thisWeek)->sum('grand_total'),
            'monthly_sales' => Transaksi::where('status', 'selesai')->whereBetween('tanggal', $thisMonth)->sum('grand_total'),
        ];

        $lowStockProducts = Produk::where('is_active', true)
            ->whereNotNull('stock')
            ->where('stock', '<=', 0)
            ->with('kategori')
            ->get();

        return Inertia::render('Staff/Dashboard', [
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
