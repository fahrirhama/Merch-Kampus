<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | Merch Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light py-4">
    <div class="container" style="max-width: 720px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 mb-0">Tambah Produk</h1>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" class="card bg-body-tertiary text-body border-0 shadow-sm">
            @csrf
            <div class="card-body p-4">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Produk</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Kategori</label>
                    <select name="category" id="category" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach (\App\Models\Product::CATEGORIES as $key => $label)
                            <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="price" class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" id="price" value="{{ old('price', 0) }}" min="0" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="stock" class="form-label">Stok</label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" min="0" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1" class="form-check-input" @checked(old('is_featured'))>
                    <label for="is_featured" class="form-check-label">Produk Unggulan (Featured)</label>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</body>
</html>