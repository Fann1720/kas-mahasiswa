@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <!-- Navigation -->
    <div class="bg-gray-800 p-4 rounded-xl mb-6 flex flex-wrap gap-2">
        <a href="{{ route('dashboard') }}" class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">📊 Dashboard</a>
        <a href='/mahasiswa' class="bg-gray-700 px-4 py-2 rounded-lg text-green-400 border border-green-400">👥 Data Anggota</a>
        <a href='/pembayaran_kas' class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">📸 Status Kas</a>
        <a href="#" class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">⏱ Riwayat</a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Edit Mahasiswa</h1>

    @if ($errors->any())
        <div class="bg-red-900 text-red-300 p-4 rounded-xl mb-6 border border-red-700">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-gray-800 p-8 rounded-xl">
        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-6">
                <label class="block text-gray-300 mb-2 font-semibold">NIM:</label>
                <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required class="w-full md:w-1/2 p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
            <div class="mb-6">
                <label class="block text-gray-300 mb-2 font-semibold">Nama:</label>
                <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required class="w-full md:w-1/2 p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
            <div class="mb-6">
                <label class="block text-gray-300 mb-2 font-semibold">Semester:</label>
                <input type="text" name="semester" value="{{ old('semester', $mahasiswa->semester) }}" placeholder="Contoh: 4, 6, dll" class="w-full md:w-1/2 p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
            <div class="mb-6">
                <label class="block text-gray-300 mb-2 font-semibold">Kelas:</label>
                <select name="kelas_id" class="w-full md:w-1/2 p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="">-- Pilih kelas --</option>
                    @foreach($kelas as $kelasItem)
                        <option value="{{ $kelasItem->id }}" {{ old('kelas_id', $mahasiswa->kelas_id) == $kelasItem->id ? 'selected' : '' }}>{{ $kelasItem->nama_kelas }} (Semester {{ $kelasItem->semester }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-6">
                <label class="block text-gray-300 mb-2 font-semibold">No. HP:</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $mahasiswa->no_hp) }}" class="w-full md:w-1/2 p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
            </div>
            <div class="mb-8 flex items-center gap-3">
                <input type="checkbox" name="aktif" id="aktif" value="1" {{ old('aktif', $mahasiswa->aktif) ? 'checked' : '' }} class="w-5 h-5 accent-green-500">
                <label for="aktif" class="text-gray-300 font-semibold">Aktif</label>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-green-500 hover:bg-green-600 px-8 py-3 rounded-lg font-bold">Update</button>
                <a href="{{ route('mahasiswa.index') }}" class="bg-gray-700 hover:bg-gray-600 px-8 py-3 rounded-lg font-bold">Kembali</a>
            </div>
        </form>
    </div>
@endsection