@extends('layout.db')
@section('content')
        <!-- Carousel Start -->
        <div class="carousel">
            <div class="container-fluid">
                <div class="owl-carousel">
                    <div class="carousel-item">
                        <div class="carousel-img">
                            <img src="img/carousel-1.jpg" alt="Image">
                        </div>
                        <div class="carousel-text">
                            <h1>Best <span>Quality</span> Ingredients</h1>
                            <p>
                                Menyajikan bahan berkualitas dengan tingkat SSR
                            </p>
                            <div class="carousel-btn">
                                <a class="btn custom-btn" href="">View Menu</a>                                
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="carousel-img">
                            <img src="img/carousel-2.jpg" alt="Image">
                        </div>
                        <div class="carousel-text">
                            <h1>World’s <span>Best</span> Recipe</h1>
                            <p>
                                Resep Turun temurun dengan diiringi inovasi agar rasanya tetap menjadi terbaik
                            </p>
                            <div class="carousel-btn">
                                <a class="btn custom-btn" href="">View Menu</a>
                                
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="carousel-img">
                            <img src="img/carousel-3.jpg" alt="Image">
                        </div>
                        <div class="carousel-text">
                            <h1>Cheap <span>Price</span></h1>
                            <p>
                                kami berupaya memberikan kualitas terbaik dengan harga terjangkau
                            </p>
                            <div class="carousel-btn">
                                <a class="btn custom-btn" href="">View Menu</a>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel End -->
        
        
        <!-- About Start -->
        <div class="about">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-img">
                            <img src="img/about.jpg" alt="Image">
                            <button type="button" class="btn-play" data-toggle="modal" data-src="https://www.youtube.com/embed/L5GQdVFGMBQ?si=EbJuYxcQojls6Z27"  data-target="#videoModal">
                                <span></span>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content">
                            <div class="section-header">
                                <p>Our History</p>
                                <h2>Cooking Since 1945</h2>
                            </div>
                            <div class="about-text">
                                <p>
                                    Lahir di tengah gejolak kemerdekaan Indonesia tahun 1945, Holy Burger di Kudus memulai kisahnya sebagai warung sederhana. Didirikan oleh Ahmad, warung ini menyajikan burger dan kebab dengan perpaduan unik antara cita rasa lokal dan internasional. Menggunakan daging kerbau khas Kudus dan bumbu rempah pilihan, Ahmad menciptakan rasa yang khas dan sulit dilupakan. Keunikan inilah yang membuat Holy Burger langsung populer di kalangan masyarakat Kudus.
                                </p>
                                <p>
                                    Seiring berjalannya waktu, warung kecil Ahmad berkembang menjadi sebuah legenda kuliner di Kudus. Holy Burger tidak hanya sekadar tempat makan, tetapi juga menjadi bagian dari sejarah dan budaya kota. Generasi demi generasi keluarga Ahmad terus menjaga warisan kuliner ini dengan mempertahankan cita rasa otentik dan menambahkan inovasi pada menu. Sampai saat ini, Holy Burger tetap menjadi pilihan utama bagi pecinta kuliner yang ingin merasakan cita rasa khas Kudus.
                                </p>
                                <a class="btn custom-btn" href="/menu">Order Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->
        
        
        <!-- Video Modal Start-->
        <div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>        
                        <!-- 16:9 aspect ratio -->
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="" id="video"  allowscriptaccess="always" allow="autoplay"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
        <!-- Video Modal End -->
        
        
        <!-- Feature Start -->
        <div class="feature">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="section-header">
                            <p>Why Choose Us</p>
                            <h2>Visi & Misi</h2>
                        </div>
                        <div class="feature-text">
                            <div class="feature-img">
                                <div class="row">
                                    <div class="col-6">
                                        <img src="img/feature-1.jpg" alt="Image">
                                    </div>
                                    <div class="col-6">
                                        <img src="img/feature-2.jpg" alt="Image">
                                    </div>
                                    <div class="col-6">
                                        <img src="img/feature-3.jpg" alt="Image">
                                    </div>
                                    <div class="col-6">
                                        <img src="img/feature-4.jpg" alt="Image">
                                    </div>
                                </div>
                            </div>
                            <h3>
                                Visi
                            </h3>
                            <p>
Menjadi restoran cepat saji terkemuka yang menyajikan makanan berkualitas tinggi dengan rasa yang lezat, sehingga menjadi pilihan utama masyarakat yang mencari pengalaman kuliner yang menyenangkan dan sehat.
                            </p>
                            
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <i class="flaticon-cooking"></i>
                                    <h3>World’s best Recipe</h3>
                                    <p>
                                        Resep Turun temurun dengan diiringi inovasi agar rasanya tetap menjadi terbaik
                                    </p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <i class="flaticon-vegetable"></i>
                                    <h3>Natural ingredients</h3>
                                    <p>
                                        Menggunakan Bahan-bahan natural agar menjadi sehat dan bergizi
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <i class="flaticon-medal"></i>
                                    <h3>Best quality products</h3>
                                    <p>
                                        Menyajikan produk berkualitas dengan tingkat SSR
                                    </p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <i class="flaticon-meat"></i>
                                    <h3>Fresh vegetables & Meet</h3>
                                    <p>
                                        mengupayakan bahan baku agar selalu segar sebelum disajikan
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <i class="flaticon-courier"></i>
                                    <h3>Fastest door delivery</h3>
                                    <p>
                                        mengupayakan pengantaran paling cepat dengan keterlambatan 5 menit
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <i class="flaticon-fruits-and-vegetables"></i>
                                    <h3>cheap price</h3>
                                    <p>
                                        kami berupaya memberikan kualitas terbaik dengan harga terendah
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Feature End -->
        
        
        <!-- Food Start -->
        <div class="food">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="food-item">
                            <i class="flaticon-burger"></i>
                            <h2>Burgers</h2>
                            <p>
                                Patty isi daging juicy di antara roti lembut, disajikan dengan selada segar, tomat ranum, dan saus spesial kami.
                            </p>
                            <a href="/menu">View Menu</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="food-item">
                            <i class="flaticon-snack"></i>
                            <h2>Snacks</h2>
                            <p>
                                Kami memiliki beberapa menu Makanan Ringan yang berguna untuk mengganjal lapar.
                            </p>
                            <a href="/menu">View Menu</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="food-item">
                            <i class="flaticon-cocktail"></i>
                            <h2>Beverages</h2>
                            <p>
                                Minuman segar di cuaca panas, dan minuman hangat di cuaca dingin. pilih sendiri!
                            </p>
                            <a href="/menu">View Menu</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Food End -->
        
@endsection
        