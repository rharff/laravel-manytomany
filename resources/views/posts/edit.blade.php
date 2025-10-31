<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>
    <h2>Edit Post</h2>

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Judul:</label><br>
        <input type="text" name="title" value="{{ $post->title }}"><br><br>

        <label>Konten:</label><br>
        <textarea name="content">{{ $post->content }}</textarea><br><br>

        <label>Pilih Tags:</label><br>
        @foreach($tags as $tag)
            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                {{ $post->tags->contains($tag->id) ? 'checked' : '' }}>
            {{ $tag->name }}<br>
        @endforeach

        <br>
        <label>Atau buat tag baru:</label><br>
        <input type="text" name="new_tag" placeholder="Masukkan nama tag baru"><br><br>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="{{ route('posts.index') }}">Kembali</a>
</body>
</html>
