@extends('layout.dbadmin')
@section('content')
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Edit Menu</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="{{ route('admin.menuadmin') }}">Menus</a></li>
                <li class="breadcrumb-item active">Edit Menu</li>
            </ol>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-edit me-1"></i>
                    Edit Menu
                </div>
                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif
                    <form method="POST" action="{{ route('admin.updatemenu', $menu->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $menu->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" value="{{ $menu->description }}" required>
                        
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="price" name="price" value="{{ $menu->price }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="{{ $menu->category }}">{{ $menu->category }}</option>
                                <option value="makanan">Makanan</option>
                                <option value="minuman">Minuman</option>
                                <option value="snack">Snack</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control" id="image" name="image" onchange="previewImage()">
                        </div>
                        <div class="mb-3">
                            <label>Preview Image:</label>
                            <img id="imagePreview" src="{{ asset('storage/' . $menu->image) }}" alt="Preview" style="max-width: 200px; margin-top: 10px;">
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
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
            }

            reader.readAsDataURL(file); // Membaca file sebagai Data URL (base64)
        }
    }

    // Tampilkan preview gambar lama secara default
    window.onload = function() {
        const preview = document.getElementById('imagePreview');
        preview.style.display = 'block';
    }
</script>
@endsection
