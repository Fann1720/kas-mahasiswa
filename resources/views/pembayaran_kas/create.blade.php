@extends('layouts.app')

@section('title', 'Tambah Pembayaran Kas')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Tambah Pembayaran Kas</h1>

        <form action="{{ route('pembayaran_kas.store') }}" method="POST" class="bg-gray-800 p-6 rounded-xl">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Mahasiswa:</label>
                <select name="mahasiswa_id" required class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach($mahasiswas as $mahasiswa)
                        <option value="{{ $mahasiswa->id }}" {{ old('mahasiswa_id') == $mahasiswa->id ? 'selected' : '' }}>
                            {{ $mahasiswa->nama }} ({{ $mahasiswa->nim }})
                        </option>
                    @endforeach
                </select>
                @error('mahasiswa_id')
                    <p class="text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Bulan:</label>
                <select name="bulan" required class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    <option value="">-- Pilih Bulan --</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ old('bulan') == $i ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                    @endfor
                </select>
                @error('bulan')
                    <p class="text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Tahun:</label>
                <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" required min="2000" class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                @error('tahun')
                    <p class="text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Nominal:</label>
                <input type="number" name="nominal" value="{{ old('nominal') }}" required min="0" class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                @error('nominal')
                    <p class="text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Tanggal Bayar:</label>
                <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar') }}" class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                @error('tanggal_bayar')
                    <p class="text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Status:</label>
                <select name="status" required class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    <option value="">-- Pilih Status --</option>
                    <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="belum" {{ old('status') == 'belum' ? 'selected' : '' }}>Belum</option>
                </select>
                @error('status')
                    <p class="text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Dicatat Oleh:</label>
                <input type="text" name="dicatat_oleh" value="{{ old('dicatat_oleh') }}" class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                @error('dicatat_oleh')
                    <p class="text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-6">
                <label class="block text-gray-300 mb-2">Catatan:</label>
                <textarea name="catatan" class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white" rows="3">{{ old('catatan') }}</textarea>
                @error('catatan')
                    <p class="text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-green-500 hover:bg-green-600 px-6 py-3 rounded-lg font-bold">Simpan</button>
                <a href="{{ route('pembayaran_kas.index') }}" class="bg-gray-600 hover:bg-gray-500 px-6 py-3 rounded-lg font-bold">Kembali</a>
            </div>
        </form>
    </div>
@endsection