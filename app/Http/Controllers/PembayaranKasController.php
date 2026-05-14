<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\PembayaranKas;
use Illuminate\Http\Request;

class PembayaranKasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $bulan = $request->query('bulan');
        $tahun = $request->query('tahun', date('Y'));
        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        // Cast bulan to integer to ensure proper filtering
        if ($bulan) {
            $bulan = (int) $bulan;
        }
        
        $pembayaranKas = PembayaranKas::with('mahasiswa')
            ->when($bulan, function($query) use ($bulan) {
                return $query->where('bulan', $bulan);
            })
            ->where('tahun', $tahun)
            ->get();
        
        return view('pembayaran_kas.index', compact('pembayaranKas', 'bulan', 'tahun', 'monthNames'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mahasiswas = Mahasiswa::all();
        return view('pembayaran_kas.create', compact('mahasiswas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2000',
            'nominal' => 'required|integer|min:0',
            'tanggal_bayar' => 'nullable|date',
            'status' => 'required|in:lunas,belum',
            'dicatat_oleh' => 'nullable|max:100',
            'catatan' => 'nullable',
        ]);

        PembayaranKas::create($request->all());

        return redirect()->route('pembayaran_kas.index')
                         ->with('success', 'Pembayaran Kas berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PembayaranKas $pembayaranKas)
    {
        return view('pembayaran_kas.show', compact('pembayaranKas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PembayaranKas $pembayaranKas)
    {
        $mahasiswas = Mahasiswa::all();
        return view('pembayaran_kas.edit', compact('pembayaranKas', 'mahasiswas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PembayaranKas $pembayaranKas)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2000',
            'nominal' => 'required|integer|min:0',
            'tanggal_bayar' => 'nullable|date',
            'status' => 'required|in:lunas,belum',
            'dicatat_oleh' => 'nullable|max:100',
            'catatan' => 'nullable',
        ]);

        $pembayaranKas->update($request->all());

        return redirect()->route('pembayaran_kas.index')
                         ->with('success', 'Pembayaran Kas berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PembayaranKas $pembayaranKas)
    {
        $pembayaranKas->delete();

        return redirect()->route('pembayaran_kas.index')
                         ->with('success', 'Pembayaran Kas berhasil dihapus.');
    }
}