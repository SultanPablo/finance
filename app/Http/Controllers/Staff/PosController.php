<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StorePosRequest;
use App\Models\Kategori;
use App\Models\Produk;
use App\Services\PosService;
use Inertia\Inertia;

class PosController extends Controller
{
    public function __construct(
        protected PosService $posService
    ) {}

    public function index()
    {
        return Inertia::render('Staff/Pos', [
            'produks'   => Produk::with('kategori')->where('is_active', true)->get(),
            'kategoris' => Kategori::where('is_active', true)->get(),
        ]);
    }

    public function store(StorePosRequest $request)
    {
        $this->posService->processCheckout(
            $request->validated('items'),
            $request->validated('summary'),
            auth()->id()
        );

        return redirect()->back()->with('success', 'Transaksi berhasil disimpan.');
    }
}
