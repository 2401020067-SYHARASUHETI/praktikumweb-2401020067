<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Form Buku</title>
</head>
<body>
    <h1>{{ isset($buku) ? 'Ubah Buku' : 'Tambah Buku' }}</h1>

    <form action="{{ isset($buku) ? route('buku.update', $buku) : route('buku.store') }}"
          method="POST">

        @csrf

        @if (isset($buku))
            @method('PUT')
        @endif

        <p>
            Kode
            <input type="text" name="kode"
                   value="{{ old('kode', $buku->kode ?? '') }}">
        </p>
        @error('kode')
            <p>{{ $message }}</p>
        @enderror

        <p>
            Judul
            <input type="text" name="judul"
                   value="{{ old('judul', $buku->judul ?? '') }}">
        </p>
        @error('judul')
            <p>{{ $message }}</p>
        @enderror

        <p>
            Kategori
            <select name="kategori_id">
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $buku->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>
        @error('kategori_id')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Simpan</button>
    </form>

    <p>
        <a href="{{ route('buku.index') }}">Kembali</a>
    </p>
</body>
</html>