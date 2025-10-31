<!DOCTYPE html>
<html>
<head>
    <title>Buat Post</title>
</head>
<body>
    <h2>Buat Post Baru</h2>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <label>Judul:</label><br>
        <input type="text" name="title" placeholder="Judul"><br><br>

        <label>Konten:</label><br>
        <textarea name="content" placeholder="Isi Konten"></textarea><br><br>

        <label>Pilih Tags:</label><br>
        @foreach($tags as $tag)
            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"> {{ $tag->name }}<br>
        @endforeach

        <br>
        <label>Atau buat tag baru:</label><br>
        <input type="text" name="new_tag" placeholder="Masukkan nama tag baru"><br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="{{ route('posts.index') }}">Kembali</a>
</body>
</html>
