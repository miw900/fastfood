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
                            <h3 class="text-center font-weight-light my-3" >Login</h3>
                        </div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputUsername" name="username" type="text" placeholder="Username" value="{{ old('username') }}" />
                                    <label for="inputUsername">Username</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputPassword" name="password" type="password" placeholder="Password" />
                                    <label for="inputPassword">Password</label>
                                </div>
                                <div class="d-grid gap-2 mt-3">
                                    <button type="submit" class="btn btn-primary btn-lg">Login</button>
                                </div>
                            </form>
                            <div class="text-center mt-3">
                                <a href="{{ route('register') }}">Belum punya akun? Daftar di sini</a>
                            </div>
                        </div> <!-- card-body -->
                    </div> <!-- card -->
                </div> <!-- d-flex -->
            </div> <!-- carousel-item -->
        </div> <!-- owl-carousel -->
    </div> <!-- container-fluid -->
</div>
<!-- Carousel End -->
@endsection