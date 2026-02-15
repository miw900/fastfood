  @extends('layout.db')      
  @section('content')
      <!-- Page Header Start -->
        <div class="page-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h2>Blog Detail</h2>
                    </div>
                    <div class="col-12">
                        <a href="">Home</a>
                        <a href="">Detail</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- Single Post Start-->
        <div class="single">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="single-content">
                            <img src="{{ asset('storage/'.$data->image) }}" />
                            <h2>{{ $data->title }}</h2>
                            <p>{{ $data->slug }}</p>
                            <p>
                                {{ $data->body }}
                            </p>
                        </div>                       
                    </div>

                    <div class="col-lg-4">
                        <div class="sidebar">                            

                            <div class="sidebar-widget">
                                <h2 class="widget-title">Recent Post</h2>
                                <div class="recent-post">
                                    @foreach ($lates as $late)
                                    <div class="post-item">
                                        <div class="post-img">
                                            <img src="{{ asset('storage/'.$late->image) }}" width="100" height="80" />
                                        </div>
                                        <div class="post-text">
                                            <a href="/single/{{ $late->id }}">{{ $late->title }}</a>
                                            <div class="post-meta">
                                                <p>By<a href="">Admin</a></p>
                                                <p>In<a href="">Web Design</a></p>
                                            </div>                                            
                                        </div>
                                    </div>                                        
                                    @endforeach                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Single Post End-->   

  @endsection
        