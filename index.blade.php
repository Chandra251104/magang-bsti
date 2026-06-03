<!DOCTYPE html>
<html>
<head>
    <title>Katalog Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <h2>Katalog Buku</h2>

    <form action="/books" method="GET" class="row mb-3">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari judul / penulis"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="category_id" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <input type="number" name="publication_year" class="form-control"
                   placeholder="Tahun"
                   value="{{ request('publication_year') }}">
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">Cari</button>
            <a href="/books" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <a href="/books/create" class="btn btn-success mb-3">
        Tambah Buku
    </a>

    <div class="row">
        @foreach($books as $book)
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">

                    @if($book->cover_image_path)
                        <img src="{{ asset('storage/' . $book->cover_image_path) }}"
                             class="card-img-top"
                             style="height:220px; object-fit:cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                             style="height:220px;">
                            Tidak Ada Cover
                        </div>
                    @endif

                    <div class="card-body">
                        <h5>{{ $book->title }}</h5>

                        <p class="mb-1">
                            <strong>Penulis:</strong> {{ $book->author }}
                        </p>

                        <p class="mb-1">
                            <strong>Kategori:</strong> {{ $book->category->name }}
                        </p>

                        <p class="mb-1">
                            <strong>Penerbit:</strong> {{ $book->publisher }}
                        </p>

                        <p class="mb-1">
                            <strong>Tahun:</strong> {{ $book->publication_year }}
                        </p>

                        <p>{{ $book->description }}</p>

                        <a href="/books/edit/{{ $book->id }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="/books/delete/{{ $book->id }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus buku ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    {{ $books->links() }}

</div>

</body>
</html>