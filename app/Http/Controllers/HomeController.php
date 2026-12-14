<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->input('search');
        $penerbit = $request->input('penerbit');
        $status   = $request->input('status');
        $sort     = $request->input('sort');

        $query = Buku::query()
            ->when($search, function ($q, $search) {
                $q->where(function ($w) use ($search) {
                    $w->where('judul', 'like', "%{$search}%")
                      ->orWhere('penulis', 'like', "%{$search}%")
                      ->orWhere('penerbit', 'like', "%{$search}%");
                });
            })
            ->when($penerbit, fn ($q, $penerbit) => $q->where('penerbit', $penerbit))
            ->when($status === 'tersedia', fn ($q) => $q->where('stok', '>', 0))
            ->when($status === 'habis', fn ($q) => $q->where('stok', '<=', 0));

        match ($sort) {
            'judul' => $query->orderBy('judul'),
            'tahun' => $query->orderByDesc('tahun_terbit'),
            'stok'  => $query->orderByDesc('stok'),
            default => $query->latest(),
        };

        $buku = $query->paginate(8)->withQueryString();

        $listPenerbit = Buku::select('penerbit')
            ->whereNotNull('penerbit')
            ->distinct()
            ->orderBy('penerbit')
            ->pluck('penerbit');

        return view('home', compact('buku', 'listPenerbit'));
    }

    public function show(Buku $buku)
    {
        return view('home_show', compact('buku'));
    }
} 
