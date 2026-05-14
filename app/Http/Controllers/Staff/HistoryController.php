<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('user');

        if ($request->search) {
            $query->where('id', 'like', '%' . $request->search . '%');
        }

        if ($request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        return Inertia::render('Staff/History', [
            'transaksis' => $query->latest()->get(),
            'filters' => $request->only(['search', 'tanggal']),
        ]);
    }

    public function show(Transaksi $transaksi)
    {
        return response()->json([
            'transaksi' => $transaksi->load(['detail_transaksis', 'diskon_transaksis']),
        ]);
    }
}
