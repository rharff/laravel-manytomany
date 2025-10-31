<!DOCTYPE html>
<html>
<head>
    <title>Daftar Post</title>
</head>
<body>
    <h2>Daftar Post</h2>

    <a href="{{ route('posts.create') }}">+ Tambah Post</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Judul</th>
            <th>Konten</th>
            <th>Tags</th>
            <th>Aksi</th>
        </tr>

        @foreach($posts as $post)
        <tr>
            <td>{{ $post->title }}</td>
            <td>{{ $post->content }}</td>
            <td>
                @foreach($post->tags as $tag)
                    <span>{{ $tag->name }}</span>
                @endforeach
            </td>
            <td>
                <a href="{{ route('posts.edit', $post->id) }}">Edit</a> |
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
