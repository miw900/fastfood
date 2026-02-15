{{-- <!DOCTYPE html>
<html>
<head>
    <title>Registrasi Pengunjung</title>
</head>
<body>
    <h2>Registrasi Pengunjung</h2>
    

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="username" required><br>        

        <label>Password:</label><br>
        <input type="password" name="password" required><br>

        <label>Konfirmasi Password:</label><br>
        <input type="password" name="password_confirmation" required><br>

        <button type="submit">Register</button>
    </form>
</body>
</html> --}}

@extends('layout.db')

@section('content')
<!-- Carousel Start -->
<div class="carousel">
    <div class="container-fluid">
        <div class="owl-carousel">
            <div class="carousel-item" style="background-image: url('img/carousel-1.jpg'); background-size: cover; background-position: center; height: 100vh;">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="card shadow-lg border-0 rounded-lg p-4" style="width: 400px; background: rgba(255, 255, 255, 0.8);">
                        <div class="card-header">
                            <h3 class="text-center font-weight-light my-3" >Registrasi Pengunjung</h3>
                        </div>
                        <div class="card-body">
                        @if (session('success'))
                            <p style="color: green;">{{ session('success') }}</p>
                        @endif

                        @if ($errors->any())
                            <div>
                                @foreach ($errors->all() as $error)
                                    <p style="color: red;">{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif
                            <form method="POST" action="{{ route('register') }}">
                                @csrf
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputUsername" name="username" type="text" placeholder="Username" value="{{ old('username') }}" />
                                    <label for="inputUsername">Username</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputPassword" name="password" type="password" placeholder="Password" />
                                    <label for="inputPassword">Password</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputPassword" name="password_confirmation" type="password" placeholder="Password" />
                                    <label for="inputPassword">Konfiramsi Password</label>
                                </div>
                                <div class="d-grid gap-2 mt-3">
                                    <button type="submit" class="btn btn-primary btn-lg">Register</button>
                                </div>
                            </form>                            
                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div> <!-- d-flex -->
            </div> <!-- carousel-item -->
        </div> <!-- owl-carousel -->
    </div> <!-- container-fluid -->
</div>
<!-- Carousel End -->
@endsection