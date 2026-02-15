<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Holy Burger - Food Website Template</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="Free Website Template" name="keywords">
        <meta content="Free Website Template" name="description">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        


        <!-- Favicon -->
        <link href="img/favicon.ico" rel="icon">

        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400|Nunito:600,700" rel="stylesheet"> 
        
        <!-- CSS Libraries -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

        <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">
        <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

        <!-- Template Stylesheet -->
        <link href="../css/style.css" rel="stylesheet">
    </head>
    <body>
        <!-- Nav Bar Start -->
        <div class="navbar navbar-expand-lg bg-light navbar-light">
            <div class="container-fluid">
                <a href="{{ route('home') }}" class="navbar-brand">Holy <span>Burger</span></a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="navbar-nav ml-auto">
                        <a href="{{ route('home') }}" class="nav-item nav-link {{ (request()->is('home')) ? 'active' : '' }}">Home</a>
                        <a href="{{ route('menu') }}" class="nav-item nav-link {{ (request()->is('menu')) ? 'active' : '' }}">Menu</a>                        
                        <a href="{{ route('blog') }}" class="nav-item nav-link {{ (request()->is('blog')) ? 'active' : '' }}">Blog</a>
                        <a href="{{ route('lokasi') }}" class="nav-item nav-link {{ (request()->is('lokasi')) ? 'active' : '' }}">Lokasi</a>
                        @if (Auth::check())
                        <form class="dropdown-item" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn custom-btn" style="padding: 10%">Logout</button>
                        </form>
                        @else
                            <a href="{{ route('login') }}" class="nav-item nav-link {{ (request()->is('login')) ? 'active' : '' }}">Login</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- Nav Bar End -->

        @yield('content')

        <!-- Footer Start -->
        <div class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="footer-contact">
                                    <h2>Our Address</h2>
                                    <p><i class="fa fa-map-marker-alt"></i>Taman Menara Kudus</p>
                                    <p><i class="fa fa-phone-alt"></i>0895-0569-9732</p>
                                    <p><i class="fa fa-envelope"></i>info@example.com</p>
                                    <div class="footer-social">                                        
                                        <a href="https://www.facebook.com/profile.php?id=100011257592049" target="blank"><i class="fab fa-facebook-f"></i></a>
                                        <a href="https://www.youtube.com/@antilh_1380" target="blank"><i class="fab fa-youtube"></i></a>
                                        <a href="https://www.instagram.com/ant_idh/profilecard/?igsh=M2RxMjh5NGJkem9q" target="blank"><i class="fab fa-instagram"></i></a>
                                        <a href="https://www.linkedin.com/in/ilham-dwi-hartono-15a015333" target="blank"><i class="fab fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="footer-link">
                                    <h2>Our Goal</h2>
                                    <a href="">Rasa</a>
                                    <a href="">Aroma</a>
                                    <a href="">Suasana</a>
                                    <a href="">Kualitas</a>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="footer-newsletter">
                            <h2>Lebih dari sekadar makanan, ini adalah pengalaman</h2>
                            <p>
                                Kami percaya bahwa bahan-bahan berkualitas adalah kunci untuk membuat burger yang lezat. Kami hanya menggunakan daging sapi segar, roti yang dipanggang dengan sempurna, dan topping-topping yang segar dan lezat.
                            </p>
                            <p>
                                Kami berkomitmen untuk menciptakan rasa yang menggugah selera dengan setiap gigitan. Kami menggabungkan berbagai rasa dan tekstur untuk menciptakan pengalaman kuliner yang unik.
                            </p>                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <div class="container">
                    <p>Copyright &copy; <a href="#">Holy Burger</a>, All Right Reserved.</p>
                    <p>Designed By <a href="https://htmlcodex.com">HTML Codex</a></p>
                </div>
            </div>
        </div>
        <!-- Footer End -->

        
        <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

        <!-- JavaScript Libraries -->
        {{-- <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script> --}}
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="../lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>

        <script src="lib/tempusdominus/js/moment.min.js"></script>
        <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
        <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
        
        <!-- Contact Javascript File -->
        <script src="mail/jqBootstrapValidation.min.js"></script>
        <script src="mail/contact.js"></script>
        <script src="{{ asset('lib/jquery/jquery.min.js') }}"></script> 
        <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
        

        <script>
                    $(document).ready(function(){
        $(".owl-carousel").owlCarousel({
            items: 1,
            loop: true,
            margin: 10,
            nav: false,
            autoplay: true,
            animateOut: "fadeOut",
            animateIn: "fadeIn",
            items: 1,
            smartSpeed: 300,
            dots: false,
            loop: true,
        });
        });
        

        </script>
        <!-- Template Javascript -->
        <script src="{{ asset('js/main.js') }}"></script>

        <script src="js/main.js"></script>
        <script src="../js/main.js"></script>
    </body>
</html>