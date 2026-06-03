<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h4>Edit Buku</h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="/books/update/{{ $book->id }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="category_id" class="form-control">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="title" class="form-control"
                           value="{{ $book->title }}">
                </div>

                <div class="mb-3">
                    <label>Penulis</label>
                    <input type="text" name="author" class="form-control"
                           value="{{ $book->author }}">
                </div>

                <div class="mb-3">
                    <label>Penerbit</label>
                    <input type="text" name="publisher" class="form-control"
                           value="{{ $book->publisher }}">
                </div>

                <div class="mb-3">
                    <label>Tahun Terbit</label>
                    <input type="number" name="publication_year" class="form-control"
                           value="{{ $book->publication_year }}">
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control">{{ $book->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Cover Lama</label><br>

                    @if($book->cover_image_path)
                        <img src="{{ asset('storage/' . $book->cover_image_path) }}"
                             width="120">
                    @else
                        <p>Tidak ada cover</p>
                    @endif
                </div>

                <div class="mb-3">
                    <label>Ganti Cover</label>
                    <input type="file" name="cover_image" class="form-control">
                </div>

                <button class="btn btn-warning">Update</button>
                <a href="/books" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>

</div>

</body>
</html>