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
        $semester = $request->query('semester');
        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        // Cast bulan and semester to integer to ensure proper filtering
        if ($bulan) {
            $bulan = (int) $bulan;
        }
        if ($semester) {
            $semester = (int) $semester;
        }

        $pembayaranKas = PembayaranKas::with('mahasiswa')
            ->when($bulan, function($query) use ($bulan) {
                return $query->where('bulan', $bulan);
            })
            ->when($semester, function($query) use ($semester) {
                return $query->whereHas('mahasiswa', function($sub) use ($semester) {
                    $sub->where('semester', $semester);
                });
            })
            ->where('tahun', $tahun)
            ->get();

        return view('pembayaran_kas.index', compact('pembayaranKas', 'bulan', 'tahun', 'semester', 'monthNames'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $semester = $request->query('semester');
        $semesters = Mahasiswa::select('semester')
            ->distinct()
            ->whereNotNull('semester')
            ->orderBy('semester')
            ->pluck('semester');

        $mahasiswas = Mahasiswa::when($semester, function($query) use ($semester) {
                return $query->where('semester', $semester);
            })
            ->orderBy('nama')
            ->get();

        return view('pembayaran_kas.create', compact('mahasiswas', 'semester', 'semesters'));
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
    public function edit(Request $request, PembayaranKas $pembayaranKas)
    {
        $semester = $request->query('semester');
        $semesters = Mahasiswa::select('semester')
            ->distinct()
            ->whereNotNull('semester')
            ->orderBy('semester')
            ->pluck('semester');

        $mahasiswas = Mahasiswa::when($semester, function($query) use ($semester, $pembayaranKas) {
                    return $query->where(function($sub) use ($semester, $pembayaranKas) {
                        $sub->where('semester', $semester)
                            ->orWhere('id', $pembayaranKas->mahasiswa_id);
                    });
                })
                ->orderBy('nama')
                ->get();

        return view('pembayaran_kas.edit', compact('pembayaranKas', 'mahasiswas', 'semester', 'semesters'));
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