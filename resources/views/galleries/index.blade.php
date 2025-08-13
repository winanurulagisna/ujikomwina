<!DOCTYPE html>
<html>
<head>
    <title>Galeri</title>
</head>
<body>
    <h1>Daftar Galeri</h1>

    @foreach ($galleries as $gallery)
        <div>
            <h3>{{ $gallery->title }}</h3>
            <img src="{{ asset('storage/' . $gallery->image) }}" width="150">
            <p>Kategori: {{ $gallery->category->name ?? 'Tidak ada kategori' }}</p>
        </div>
    @endforeach
</body>
</html>
