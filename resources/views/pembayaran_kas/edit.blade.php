<!DOCTYPE html>
<html>
<head>
    <title>Edit Pembayaran Kas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, select, textarea { width: 300px; padding: 8px; }
        textarea { height: 80px; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 3px; color: white; border: none; cursor: pointer; }
        .btn-primary { background-color: #007bff; }
        .btn-secondary { background-color: #6c757d; }
        .error { color: #dc3545; font-size: 0.9em; margin-top: 5px; }
    </style>
</head>
<body>
    <h1>Edit Pembayaran Kas</h1>

    <div class="form-group">
        <label>Filter Semester Mahasiswa:</label>
        <form action="{{ route('pembayaran_kas.edit', $pembayaranKas->id) }}" method="GET" style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
            <select name="semester" onchange="this.form.submit()" style="padding:8px; width:200px; border-radius:5px; border:1px solid #6c757d; background:#1f2937; color:#fff;">
                <option value="">Semua Semester</option>
                @foreach($semesters as $sem)
                    <option value="{{ $sem }}" {{ $semester == $sem ? 'selected' : '' }}>Semester {{ $sem }}</option>
                @endforeach
            </select>
            @if($semester)
                <a href="{{ route('pembayaran_kas.edit', $pembayaranKas->id) }}" style="padding:8px 12px; background:#6c757d; color:#fff; border-radius:5px; text-decoration:none;">Reset</a>
            @endif
        </form>
    </div>

    <form action="{{ route('pembayaran_kas.update', $pembayaranKas->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Mahasiswa:</label>
            <select name="mahasiswa_id" required>
                <option value="">-- Pilih Mahasiswa --</option>
                @foreach($mahasiswas as $mahasiswa)
                    <option value="{{ $mahasiswa->id }}" {{ old('mahasiswa_id', $pembayaranKas->mahasiswa_id) == $mahasiswa->id ? 'selected' : '' }}>
                        {{ $mahasiswa->nama }} ({{ $mahasiswa->nim }})
                    </option>
                @endforeach
            </select>
            @error('mahasiswa_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label>Bulan:</label>
            <select name="bulan" required>
                <option value="">-- Pilih Bulan --</option>
                @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ old('bulan', $pembayaranKas->bulan) == $i ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                    </option>
                @endfor
            </select>
            @error('bulan')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label>Tahun:</label>
            <input type="number" name="tahun" value="{{ old('tahun', $pembayaranKas->tahun) }}" required min="2000">
            @error('tahun')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label>Nominal:</label>
            <input type="number" name="nominal" value="{{ old('nominal', $pembayaranKas->nominal) }}" required min="0">
            @error('nominal')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label>Tanggal Bayar:</label>
            <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', ($pembayaranKas->tanggal_bayar && method_exists($pembayaranKas->tanggal_bayar, 'format')) ? $pembayaranKas->tanggal_bayar->format('Y-m-d') : '') }}">
            @error('tanggal_bayar')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label>Status:</label>
            <select name="status" required>
                <option value="">-- Pilih Status --</option>
                <option value="lunas" {{ old('status', $pembayaranKas->status) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="belum" {{ old('status', $pembayaranKas->status) == 'belum' ? 'selected' : '' }}>Belum</option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label>Dicatat Oleh:</label>
            <input type="text" name="dicatat_oleh" value="{{ old('dicatat_oleh', $pembayaranKas->dicatat_oleh) }}">
            @error('dicatat_oleh')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label>Catatan:</label>
            <textarea name="catatan">{{ old('catatan', $pembayaranKas->catatan) }}</textarea>
            @error('catatan')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pembayaran_kas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>