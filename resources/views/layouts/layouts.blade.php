<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Nuansa Gym - Pusat kebugaran modern dengan fasilitas terlengkap dan pelatih profesional. Bergabunglah dengan komunitas fitness terbaik di kota.">
    <meta name="keywords" content="gym, fitness, kebugaran, olahraga, pelatih, membership, sehat, kuat">
    <meta name="author" content="Nuansa Gym">
    <meta property="og:title" content="Nuansa Gym - Pusat Kebugaran Modern">
    <meta property="og:description" content="Transformasi tubuh Anda bersama Nuansa Gym. Fasilitas lengkap, pelatih berpengalaman, dan komunitas yang mendukung.">
    <meta property="og:type" content="website">
    <title>Nuansa Gym - Pusat Kebugaran Modern & Profesional</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    @stack('styles')

</head>
<body>
    <!-- Navigation -->
    @include('layouts.navbar')

    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="row">
                    <div class="col-lg-4 mb-4">
                        <h5><i class="fas fa-dumbbell me-2"></i>Nuansa Gym</h5>
                        <p>Transformasi tubuh impian Anda bersama kami. Dengan fasilitas modern, pelatih profesional, dan komunitas yang mendukung, wujudkan versi terbaik dari diri Anda.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-2 mb-4">
                        <h5>Menu</h5>
                        <ul class="list-unstyled">
                            <li><a href="#home">Beranda</a></li>
                            <li><a href="#about">Tentang Kami</a></li>
                            <li><a href="#membership">Membership</a></li>
                            <li><a href="#articles">Artikel</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 mb-4">
                        <h5>Layanan</h5>
                        <ul class="list-unstyled">
                            <li><a href="#">Personal Training</a></li>
                            <li><a href="#">Kelas Grup</a></li>
                            <li><a href="#">Konsultasi Nutrisi</a></li>
                            <li><a href="#">Massage Therapy</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <h5>Newsletter</h5>
                        <p>Dapatkan tips fitness dan promo menarik langsung di email Anda.</p>
                        <div class="d-flex">
                            <input type="email" class="form-control me-2" placeholder="Email Anda">
                            <button class="btn btn-primary-custom">Subscribe</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2024 Nuansa Gym. All rights reserved. Designed with <i class="fas fa-heart text-danger"></i> for fitness enthusiasts.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('assets/js/style.js') }}"></script>

    @stack('scripts')
</body>
</html>

