@extends('layout.dbadmin')
@section('content')
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Add blog</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="{{ route('admin.blogadmin') }}">blogs</a></li>
                <li class="breadcrumb-item active">Add blog</li>
            </ol>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-plus me-1"></i>
                    Add blog
                </div>
                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif
                    <form method="POST" action="{{ route('admin.storeblog') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" class="form-control" id="slug" name="slug" required>
                        </div> 
                        <div class="mb-3">
                            <label for="body" class="form-label">Body</label>
                            <textarea class="form-control" id="body" name="body" required></textarea>
                        </div>                                               
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control" id="image" name="image" onchange="previewImage()" required>
                        </div>
                        <div class="mb-3">
                            <label>Preview Image:</label>
                            <img id="imagePreview" src="" alt="Preview" style="display: none; max-width: 200px; margin-top: 10px;">
                        </div>
                        <button type="submit" class="btn btn-primary">Add blog</button>
                        <a href="{{ route('admin.blogadmin') }}" class="btn btn-secondary">Cancel</a>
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
