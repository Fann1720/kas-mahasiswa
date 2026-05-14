@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <!-- Navigation -->
    <div class="bg-gray-800 p-4 rounded-xl mb-6 flex flex-wrap gap-2">
        <a href="{{ route('dashboard') }}" class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">📊 Dashboard</a>
        <a href='/mahasiswa' class="bg-gray-700 px-4 py-2 rounded-lg text-green-400 border border-green-400">👥 Data Anggota</a>
        <a href='/pembayaran_kas' class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">📸 Status Kas</a>
        <a href="#" class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">⏱ Riwayat</a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Detail Mahasiswa</h1>
    <div class="bg-gray-800 p-8 rounded-xl max-w-2xl">
        <div class="space-y-4">
            <p class="text-lg"><span class="text-gray-400">NIM:</span> <span class="font-semibold">{{ $mahasiswa->nim }}</span></p>
            <p class="text-lg"><span class="text-gray-400">Nama:</span> <span class="font-semibold">{{ $mahasiswa->nama }}</span></p>
            <p class="text-lg"><span class="text-gray-400">Semester:</span> <span class="font-semibold">{{ $mahasiswa->semester ?? '-' }}</span></p>
            <p class="text-lg"><span class="text-gray-400">Kelas:</span> <span class="font-semibold">{{ $mahasiswa->kelas->nama_kelas ?? '-' }}</span></p>
            <p class="text-lg"><span class="text-gray-400">No. HP:</span> <span class="font-semibold">{{ $mahasiswa->no_hp }}</span></p>
            <p class="text-lg">
                <span class="text-gray-400">Aktif:</span>
                <span class="{{ $mahasiswa->aktif ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }} px-3 py-1 rounded-full text-sm ml-2">
                    {{ $mahasiswa->aktif ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </p>
        </div>
    </div>
    <a href="{{ route('mahasiswa.index') }}" class="bg-gray-700 hover:bg-gray-600 px-8 py-3 rounded-lg font-bold inline-block mt-6">Kembali ke Daftar</a>
@endsection