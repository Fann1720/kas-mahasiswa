<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $semester = $request->query('semester');
        $kelasId = $request->query('kelas');

        $kelasOptions = [];
        if ($semester == 4) {
            $kelasOptions = Kelas::where('semester', 4)->orderBy('nama_kelas')->get();
        }

        $mahasiswas = Mahasiswa::with('kelas')
            ->when($semester, function($query) use ($semester) {
                return $query->where('semester', $semester);
            })
            ->when($kelasId, function($query) use ($kelasId) {
                return $query->where('kelas_id', $kelasId);
            })
            ->get();

        return view('mahasiswa.index', compact('mahasiswas', 'semester', 'kelasId', 'kelasOptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::orderBy('semester')->orderBy('nama_kelas')->get();
        return view('mahasiswa.create', compact('kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim|max:20',
            'nama' => 'required|max:100',
            'semester' => 'nullable|integer|min:1|max:12',
            'kelas_id' => 'nullable|exists:kelas,id',
            'no_hp' => 'nullable|max:20',
            'aktif' => 'boolean',
        ]);

        $data = $request->all();
        $data['aktif'] = $request->has('aktif') ? 1 : 0;

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        $kelas = Kelas::orderBy('semester')->orderBy('nama_kelas')->get();
        return view('mahasiswa.edit', compact('mahasiswa', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim' => 'required|max:20|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama' => 'required|max:100',
            'semester' => 'nullable|integer|min:1|max:12',
            'kelas_id' => 'nullable|exists:kelas,id',
            'no_hp' => 'nullable|max:20',
            'aktif' => 'boolean',
        ]);

        $data = $request->all();
        $data['aktif'] = $request->has('aktif') ? 1 : 0;

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Mahasiswa berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Mahasiswa berhasil dihapus.');
    }
}