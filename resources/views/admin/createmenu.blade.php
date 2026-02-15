@extends('layout.dbadmin')
@section('content')

    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Add Menu</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="{{ route('admin.menuadmin') }}">Menus</a></li>
                <li class="breadcrumb-item active">Add Menu</li>
            </ol>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-plus me-1"></i>
                    Add Menu
                </div>
                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif
                    <form method="POST" action="/storemenu" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description"  required>

                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="price" name="price" required>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Pilih Kategori</option>
                                <option value="makanan">Makanan</option>
                                <option value="minuman">Minuman</option>
                                <option value="snack">Snack</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control" id="image" name="image" onchange="previewImage()" required>
                        </div>
                        <div class="mb-3">
                            <label>Preview Image:</label>
                            <img id="imagePreview" src="" alt="Preview" style="display: none; max-width: 200px; margin-top: 10px;">
                        </div>
                        <button type="submit" class="btn btn-primary">Add Menu</button>
                        <a href="{{ route('admin.menuadmin') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </main>

<script>
    function previewImage() {
        const file = document.getElementById('image').files[0]; // Ambil file dari input
        const preview = document.getElementById('imagePreview'); // Elemen <img> untuk preview

        if (file) {
            const reader = new FileReader(); // Membuat FileReader untuk membaca file

            // Ketika file selesai dibaca
            reader.onload = function(event) {
                preview.src = event.target.result; // Mengatur src <img> menjadi file yang dibaca
                preview.style.display = 'block'; // Tampilkan gambar
            }

            reader.readAsDataURL(file); // Membaca file sebagai Data URL (base64)
        } else {
            preview.src = ''; // Kosongkan preview jika tidak ada file
            preview.style.display = 'none'; // Sembunyikan elemen <img>
        }
    }
</script>

@endsection
