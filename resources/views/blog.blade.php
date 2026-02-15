@extends('layout.db')
@section('content')
    <!-- Page Header Start -->
        <div class="page-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h2>Food Blog</h2>
                    </div>
                    <div class="col-12">
                        <a href="">Home</a>
                        <a href="">Blog</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header End -->
        
        
        <!-- Blog Start -->
        <div class="blog">
            <div class="container">
                <div class="section-header text-center">
                    <p>Food Blog</p>
                    <h2>Latest From Food Blog</h2>
                </div>
                <div class="section-header text-center">
                    <form method="GET" action="{{ route('blog') }}"> 
                        <input type="text" name="search" placeholder="Search blog..." value="{{ request('search') }}"> 
                        <button class="btn custom-btn p-1" type="submit">Search</button> 
                    </form>
                </div>
                
                <div class="row">
                    @foreach ($blogs as $item)
                        <div class="col-md-6">
                            <div class="blog-item">
                                <div class="blog-img">
                                    <img src="{{ asset('storage/'.$item->image) }}" alt="Blog">
                                </div>
                                <div class="blog-content">
                                    <h2 class="blog-title">{{ $item->title }}</h2> <!-- Correct syntax for Blade -->
                                    <div class="blog-meta">
                                        <p><i class="far fa-user"></i>Admin</p>
                                        <p><i class="far fa-calendar-alt"></i>{{ $item->updated_at }}</p>
                                        <p><i class="far fa-comments"></i>10</p>
                                    </div>
                                    <div class="blog-text">
                                        <p>
                                            {{ $item->slug }}
                                        
                                    </div>
                                    <a class="btn custom-btn" href="{{ route('single', ['id' => $item->id]) }}">Read More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="row">
                    <div class="col-12">
                        <ul class="pagination justify-content-center">
                            <li class="page-item {{ $blogs->previousPageUrl() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $blogs->previousPageUrl() }}">Previous</a>
                            </li>
                            @foreach(range(1, $blogs->lastPage()) as $i)
                                <li class="page-item {{ $i == $blogs->currentPage() ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $blogs->url($i) }}">{{ $i }}</a>
                                </li>
                            @endforeach
                            <li class="page-item {{ $blogs->nextPageUrl() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $blogs->nextPageUrl() }}">Next</a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
        
        <!-- Blog End -->
@endsection
        