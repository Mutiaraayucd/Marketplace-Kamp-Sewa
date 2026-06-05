@include('landing-page.header')


<body>
    <style>
        .landing-section-heading {
            max-width: 820px;
        }

        .about-showcase {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            min-height: 520px;
        }

        .about-showcase img,
        .destination-card img,
        .store-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-badge {
            position: absolute;
            right: 24px;
            bottom: 24px;
            width: min(78%, 320px);
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 18px 45px rgba(19, 53, 123, .18);
        }

        .about-point,
        .advantage-card,
        .destination-card,
        .store-card {
            border-radius: 8px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, .08);
        }

        .about-point {
            height: 100%;
            background: #fff;
            border: 1px solid rgba(19, 53, 123, .12);
            padding: 18px;
        }

        .advantage-card {
            height: 100%;
            background: #fff;
            border: 1px solid rgba(19, 53, 123, .12);
            padding: 28px;
            transition: .3s;
        }

        .advantage-card:hover {
            transform: translateY(-6px);
            border-color: #13357B;
        }

        .advantage-icon {
            width: 64px;
            height: 64px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(19, 53, 123, .1);
        }

        .destination-card {
            position: relative;
            overflow: hidden;
            height: 320px;
            background: #13357B;
        }

        .destination-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, .05), rgba(0, 0, 0, .72));
        }

        .destination-content {
            position: absolute;
            left: 22px;
            right: 22px;
            bottom: 22px;
            z-index: 2;
        }

        .store-card {
            height: 100%;
            overflow: hidden;
            background: #fff;
            border: 1px solid rgba(19, 53, 123, .1);
        }

        .store-img {
            height: 230px;
            background: #f5f7fb;
        }

        .store-body {
            min-height: 172px;
        }

        @media (max-width: 767.98px) {
            .about-showcase {
                min-height: 420px;
            }

            .about-badge {
                left: 16px;
                right: 16px;
                width: auto;
            }

            .destination-card {
                height: 280px;
            }
        }
    </style>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->

    <!-- Topbar End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid position-relative p-0">

        @include('landing-page.navbar')


        <!-- Carousel Start -->
        <div class="carousel-header">
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="1"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="2"></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <!-- Slide 1 -->
                    <div class="carousel-item active">
                        <img src="{{ asset('template/envato/img/home-1.jpg') }}" class="img-fluid" alt="Image">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px; text-align: left;">
                                <h4 class="text-white text-uppercase fw-bold mb-4"
                                    style="letter-spacing: 3px; margin-left: 10px; font-size: 1.5rem;">KampSewa</h4>
                                <h1 class="display-2 text-capitalize text-white mb-4"
                                    style="margin-left: 10px; font-size: 2.5rem; font-weight: normal;">Solusi Lengkap
                                    untuk Kebutuhan Sewa mu!</h1>
                                <p class="mb-5 fs-5" style="margin-left: 10px; font-size: 1rem; font-weight: normal;">
                                    Unduh aplikasi KampSewa sekarang dan rasakan kemudahan serta kenyamanan dalam
                                    memenuhi segala kebutuhan sewa mu.</p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5"
                                        href="#">Unduh Sekarang!</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="carousel-item">
                        <img src="{{ asset('template/envato/img/home-2.jpg') }}" class="img-fluid" alt="Image">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px; text-align: right;">
                                <h4 class="text-white text-uppercase fw-bold mb-4"
                                    style="letter-spacing: 3px; margin-right: 10px; font-size: 1.5rem;">KampSewa</h4>
                                <h1 class="display-2 text-capitalize text-white mb-4"
                                    style="margin-right: 10px; font-size: 2.5rem; font-weight: normal;">Temukan Beragam
                                    Pilihan Sewa</h1>
                                <p class="mb-5 fs-5" style="margin-right: 10px; font-size: 1rem; font-weight: normal;">
                                    Temukan barang yang Kamu inginkan dengan mudah melalui sistem pencarian canggih dan
                                    kategori yang terorganisir.</p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5"
                                        href="#">Unduh Sekarang!</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="carousel-item">
                        <img src="{{ asset('template/envato/img/home-3.jpg') }}" class="img-fluid" alt="Image">
                        <div class="carousel-caption">
                            <div class="p-3" style="max-width: 900px; text-align: center;">
                                <h4 class="text-white text-uppercase fw-bold mb-4"
                                    style="letter-spacing: 3px; font-size: 1.5rem;">KampSewa</h4>
                                <h1 class="display-2 text-capitalize text-white mb-4"
                                    style="font-size: 2.5rem; font-weight: normal;">Sewa Apa Saja, Kapan Saja, Di Mana
                                    Saja</h1>
                                <p class="mb-5 fs-5" style="font-size: 1rem; font-weight: normal;">Akses KampSewa kapan
                                    pun dan di mana pun Kamu berada, melalui aplikasi mobile yang praktis dan mudah
                                    digunakan.</p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <a class="btn-hover-bg btn btn-primary rounded-pill text-white py-3 px-5"
                                        href="#">Unduh Sekarang!</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon btn bg-primary" aria-hidden="false"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                    <span class="carousel-control-next-icon btn bg-primary" aria-hidden="false"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <!-- Carousel End -->
    </div>

    <!-- Navbar & Hero End -->

    <!-- About Start -->
    <div class="container-fluid about py-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <div class="about-showcase">
                        <img src="{{ asset('template/envato/img/about-kamp.jpg') }}" alt="Perlengkapan camping KampSewa">
                        <div class="about-badge p-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fa fa-star text-primary me-2"></i>
                                <strong>Partner perjalanan outdoor</strong>
                            </div>
                            <p class="mb-0">Sewa perlengkapan camping tanpa harus membeli, menyimpan, dan merawat sendiri.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <h5 class="section-about-title pe-3">Tentang Kami</h5>
                    <h1 class="mb-4">Mulai petualangan lebih mudah bersama <span class="text-primary">KampSewa</span></h1>
                    <p class="mb-4">KampSewa membantu customer menemukan perlengkapan camping dari toko terpercaya dengan proses yang praktis, pilihan lengkap, dan biaya yang lebih ringan.</p>
                    <p class="mb-4">Customer bisa memilih kebutuhan sesuai rencana perjalanan, membandingkan toko, lalu menyiapkan petualangan tanpa harus repot membeli semua perlengkapan dari awal.</p>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="fa fa-check-circle text-primary mb-3"></i>
                                <h6>Pilihan Lengkap</h6>
                                <p class="mb-0 small">Tenda, carrier, matras, alat masak, dan perlengkapan outdoor lain.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="fa fa-shield-alt text-primary mb-3"></i>
                                <h6>Toko Terpercaya</h6>
                                <p class="mb-0 small">Mudah mencari vendor yang sesuai kebutuhan dan lokasi perjalanan.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="fa fa-calendar-check text-primary mb-3"></i>
                                <h6>Sewa Fleksibel</h6>
                                <p class="mb-0 small">Durasi sewa bisa menyesuaikan rencana liburan atau pendakian.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="about-point">
                                <i class="fa fa-route text-primary mb-3"></i>
                                <h6>Praktis untuk Trip</h6>
                                <p class="mb-0 small">Siapkan barang dan destinasi dalam satu pengalaman yang lebih rapi.</p>
                            </div>
                        </div>
                    </div>
                    <a class="btn btn-primary rounded-pill py-3 px-5" href="{{ route('landing-page.halaman_sewabarang') }}">Lihat Perlengkapan</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Services Start -->
    <div class="container-fluid bg-light service py-5">
        <div class="container py-5">
            <div class="mx-auto text-center mb-5 landing-section-heading">
                <h5 class="section-title px-3">Keunggulan Kami</h5>
                <h1 class="mb-3">Kenapa customer memilih KampSewa?</h1>
                <p class="mb-0">Dirancang untuk membuat persiapan camping lebih cepat, hemat, dan nyaman dari awal sampai perjalanan selesai.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="advantage-card">
                        <div class="advantage-icon mb-4">
                            <i class="fa fa-money-bill-wave fa-2x text-primary"></i>
                        </div>
                        <h5>Lebih Hemat</h5>
                        <p class="mb-0">Tidak perlu membeli perlengkapan mahal untuk trip yang hanya dipakai beberapa hari.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="advantage-card">
                        <div class="advantage-icon mb-4">
                            <i class="fa fa-campground fa-2x text-primary"></i>
                        </div>
                        <h5>Barang Lengkap</h5>
                        <p class="mb-0">Temukan perlengkapan camping penting dari berbagai toko dalam satu platform.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="advantage-card">
                        <div class="advantage-icon mb-4">
                            <i class="fa fa-store fa-2x text-primary"></i>
                        </div>
                        <h5>Banyak Pilihan Toko</h5>
                        <p class="mb-0">Customer bisa memilih toko yang lokasinya paling sesuai dengan rencana perjalanan.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="advantage-card">
                        <div class="advantage-icon mb-4">
                            <i class="fa fa-calendar-alt fa-2x text-primary"></i>
                        </div>
                        <h5>Durasi Fleksibel</h5>
                        <p class="mb-0">Sewa harian atau sesuai kebutuhan sehingga lebih mudah menyesuaikan jadwal trip.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="advantage-card">
                        <div class="advantage-icon mb-4">
                            <i class="fa fa-recycle fa-2x text-primary"></i>
                        </div>
                        <h5>Lebih Berkelanjutan</h5>
                        <p class="mb-0">Menyewa membantu mengurangi pembelian barang yang jarang dipakai.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="advantage-card">
                        <div class="advantage-icon mb-4">
                            <i class="fa fa-map-marked-alt fa-2x text-primary"></i>
                        </div>
                        <h5>Siap Jelajah</h5>
                        <p class="mb-0">Lengkapi perlengkapan sambil melihat rekomendasi destinasi yang bisa dikunjungi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->



    <!-- Explore Tour Start -->
    <div class="container-fluid ExploreTour py-5">
        <div class="container py-5">
            <div class="mx-auto text-center mb-5 landing-section-heading">
                <h5 class="section-title px-3">Destinasi Wisata</h5>
                <h1 class="mb-3">Rekomendasi tempat wisata</h1>
                <p class="mb-0">Pilih destinasi untuk trip berikutnya, lalu buka lokasinya langsung di Google Maps.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="destination-card">
                        <img src="{{ asset('template/envato/img/tempat-glamping.jpg') }}" alt="Glamping Songgolangit">
                        <div class="destination-content">
                            <h5 class="text-white text-uppercase mb-2">Glamping Songgolangit</h5>
                            <p class="text-white-50 mb-3">Cocok untuk camping nyaman bersama keluarga atau teman.</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Glamping%20Songgolangit" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-pill px-3">Kunjungi <i class="fa fa-map-marker-alt ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="destination-card">
                        <img src="{{ asset('template/envato/img/tempat-pandawa.jpg') }}" alt="Pantai Pandawa">
                        <div class="destination-content">
                            <h5 class="text-white text-uppercase mb-2">Pantai Pandawa</h5>
                            <p class="text-white-50 mb-3">Destinasi pantai dengan pemandangan tebing dan laut biru.</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Pantai%20Pandawa" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-pill px-3">Kunjungi <i class="fa fa-map-marker-alt ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="destination-card">
                        <img src="{{ asset('template/envato/img/tempat-gunung-gambir.jpg') }}" alt="Gunung Gambir">
                        <div class="destination-content">
                            <h5 class="text-white text-uppercase mb-2">Gunung Gambir</h5>
                            <p class="text-white-50 mb-3">Suasana perkebunan dan dataran tinggi yang tenang.</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Gunung%20Gambir" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-pill px-3">Kunjungi <i class="fa fa-map-marker-alt ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="destination-card">
                        <img src="{{ asset('template/envato/img/tempat-rembangan.jpg') }}" alt="Kawasan Puncak Rembangan">
                        <div class="destination-content">
                            <h5 class="text-white text-uppercase mb-2">Puncak Rembangan</h5>
                            <p class="text-white-50 mb-3">Spot sejuk untuk menikmati kota dari ketinggian.</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Kawasan%20Puncak%20Rembangan" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-pill px-3">Kunjungi <i class="fa fa-map-marker-alt ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="destination-card">
                        <img src="{{ asset('template/envato/img/tempat-manggisan.jpg') }}" alt="Air Terjun Manggisan">
                        <div class="destination-content">
                            <h5 class="text-white text-uppercase mb-2">Air Terjun Manggisan</h5>
                            <p class="text-white-50 mb-3">Pilihan untuk trip alam dengan nuansa segar dan hijau.</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Air%20Terjun%20Manggisan" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-pill px-3">Kunjungi <i class="fa fa-map-marker-alt ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="destination-card">
                        <img src="{{ asset('template/envato/img/tempat-tumpak-sewu.webp') }}" alt="Air Terjun Tumpak Sewu">
                        <div class="destination-content">
                            <h5 class="text-white text-uppercase mb-2">Tumpak Sewu</h5>
                            <p class="text-white-50 mb-3">Air terjun ikonik untuk itinerary petualangan yang berkesan.</p>
                            <a href="https://www.google.com/maps/search/?api=1&query=Air%20Terjun%20Tumpak%20Sewu" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-pill px-3">Kunjungi <i class="fa fa-map-marker-alt ms-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Explore Tour End -->

    <!-- Travel Guide Start -->
    <div class="container-fluid guide py-5 bg-light">
        <div class="container py-5">
            <div class="mx-auto text-center mb-5 landing-section-heading">
                <h5 class="section-title px-3">Terpopuler Minggu Ini</h5>
                <h1 class="mb-3">Rekomendasi Toko</h1>
                <p class="mb-0">Temukan referensi toko outdoor populer untuk kebutuhan perlengkapan perjalananmu.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="store-card">
                        <div class="store-img">
                            <img src="{{ asset('template/envato/img/toko-rei.jpg') }}" alt="Rei Outdoor Gear">
                        </div>
                        <div class="store-body p-4 d-flex flex-column">
                            <h5>Rei Outdoor Gear</h5>
                            <p class="mb-4 text-muted">Peralatan outdoor lengkap untuk camping dan hiking.</p>
                            <a class="btn btn-primary btn-sm rounded-pill mt-auto" href="{{ route('landing-page.halaman_sewabarang') }}">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="store-card">
                        <div class="store-img">
                            <img src="{{ asset('template/envato/img/toko-eiger.jpeg') }}" alt="Eiger Adventure">
                        </div>
                        <div class="store-body p-4 d-flex flex-column">
                            <h5>Eiger Adventure</h5>
                            <p class="mb-4 text-muted">Rekomendasi perlengkapan untuk perjalanan alam terbuka.</p>
                            <a class="btn btn-primary btn-sm rounded-pill mt-auto" href="{{ route('landing-page.halaman_sewabarang') }}">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="store-card">
                        <div class="store-img">
                            <img src="{{ asset('template/envato/img/toko-consina.png') }}" alt="Consina">
                        </div>
                        <div class="store-body p-4 d-flex flex-column">
                            <h5>Consina</h5>
                            <p class="mb-4 text-muted">Pilihan carrier, jaket, tenda, dan kebutuhan trip lainnya.</p>
                            <a class="btn btn-primary btn-sm rounded-pill mt-auto" href="{{ route('landing-page.halaman_sewabarang') }}">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="store-card">
                        <div class="store-img">
                            <img src="{{ asset('template/envato/img/toko-tnf.jpg') }}" alt="The North Face">
                        </div>
                        <div class="store-body p-4 d-flex flex-column">
                            <h5>The North Face</h5>
                            <p class="mb-4 text-muted">Referensi gear premium untuk aktivitas outdoor.</p>
                            <a class="btn btn-primary btn-sm rounded-pill mt-auto" href="{{ route('landing-page.halaman_sewabarang') }}">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="store-card">
                        <div class="store-img">
                            <img src="{{ asset('template/envato/img/toko-deca.jpg') }}" alt="Decathlon.ID">
                        </div>
                        <div class="store-body p-4 d-flex flex-column">
                            <h5>Decathlon.ID</h5>
                            <p class="mb-4 text-muted">Kebutuhan camping praktis untuk pemula sampai rutin trip.</p>
                            <a class="btn btn-primary btn-sm rounded-pill mt-auto" href="{{ route('landing-page.halaman_sewabarang') }}">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="store-card">
                        <div class="store-img">
                            <img src="{{ asset('template/envato/img/toko-deuter.webp') }}" alt="Deuter Store">
                        </div>
                        <div class="store-body p-4 d-flex flex-column">
                            <h5>Deuter Store</h5>
                            <p class="mb-4 text-muted">Pilihan tas dan perlengkapan perjalanan jarak jauh.</p>
                            <a class="btn btn-primary btn-sm rounded-pill mt-auto" href="{{ route('landing-page.halaman_sewabarang') }}">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="store-card">
                        <div class="store-img">
                            <img src="{{ asset('template/envato/img/toko-avtech.jpg') }}" alt="Avtech Store">
                        </div>
                        <div class="store-body p-4 d-flex flex-column">
                            <h5>Avtech Store</h5>
                            <p class="mb-4 text-muted">Gear outdoor untuk perjalanan singkat maupun ekspedisi.</p>
                            <a class="btn btn-primary btn-sm rounded-pill mt-auto" href="{{ route('landing-page.halaman_sewabarang') }}">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="store-card">
                        <div class="store-img">
                            <img src="{{ asset('template/envato/img/toko-jack.jpg') }}" alt="Jack Wolfskin">
                        </div>
                        <div class="store-body p-4 d-flex flex-column">
                            <h5>Jack Wolfskin</h5>
                            <p class="mb-4 text-muted">Referensi perlengkapan outdoor untuk berbagai medan.</p>
                            <a class="btn btn-primary btn-sm rounded-pill mt-auto" href="{{ route('landing-page.halaman_sewabarang') }}">Lihat Produk</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Travel Guide End -->

                <!-- Blog Start -->

                <!-- Blog End -->

                <!-- Testimonial Start -->

                <!-- Testimonial End -->

                <!-- Subscribe Start -->

                <!-- Subscribe End -->

                <!-- Footer Start -->


                @include('landing-page.halamanbawah')


                <!-- JavaScript Libraries -->

                @include('landing-page.footer')
