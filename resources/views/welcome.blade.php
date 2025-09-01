@extends('layouts.layouts')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1>Transformasi <span class="highlight">Tubuh</span> Impian Anda</h1>
                        <p>Bergabunglah dengan Nuansa Gym dan rasakan pengalaman fitness yang tak terlupakan. Dengan peralatan modern, pelatih berpengalaman, dan komunitas yang mendukung.</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="#membership" class="btn btn-primary-custom">Mulai Sekarang</a>
                            <a href="#about" class="btn btn-outline-custom">Pelajari Lebih</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/6d8121a1-26f2-4def-82af-18167bbe3788.png" alt="Modern gym interior with professional equipment including barbells, dumbbells, and weight machines in black and yellow color scheme with dramatic lighting" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="section-title">
                <h2>Tentang Nuansa Gym</h2>
                <p>Lebih dari sekadar tempat fitness, kami adalah komunitas yang mendukung perjalanan transformasi Anda</p>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-text">
                        <h3>Mengapa Memilih Nuansa Gym?</h3>
                        <p>Sejak tahun 2018, Nuansa Gym telah menjadi destinasi utama bagi mereka yang serius dalam mencapai tujuan kebugaran. Kami menggabungkan teknologi modern dengan pendekatan personal untuk memberikan hasil yang optimal.</p>
                        <p>Tim pelatih profesional kami siap membimbing Anda dalam setiap langkah perjalanan fitness, mulai dari pemula hingga atlet berpengalaman.</p>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <i class="fas fa-dumbbell"></i>
                                    <span>Peralatan Premium</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-user-graduate"></i>
                                    <span>Pelatih Bersertifikat</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-clock"></i>
                                    <span>Buka 24 Jam</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <i class="fas fa-heart"></i>
                                    <span>Program Personal</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-users"></i>
                                    <span>Komunitas Aktif</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-wifi"></i>
                                    <span>WiFi Gratis</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <img src="{{ asset('images/lenovo.jpg') }}" alt="Professional fitness trainer helping a client with proper weightlifting form in a modern gym setting" class="img-fluid rounded">
                        </div>
                        <div class="col-6 mb-3">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/056452e9-95e8-4756-a84b-c5838757983a.png" alt="State-of-the-art cardio equipment including treadmills and exercise bikes in a well-lit gym space" class="img-fluid rounded">
                        </div>
                        <div class="col-6">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/be67d9a4-d47d-4f16-8ad2-4fc0b474bfe7.png" alt="Group fitness class with people doing yoga or pilates in a spacious studio with mirrors" class="img-fluid rounded">
                        </div>
                        <div class="col-6">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2bf03819-fb94-4e5b-8877-dad943cc96f9.png" alt="Clean modern locker room and changing area with wooden lockers and bench seating" class="img-fluid rounded">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Membership Section -->
    <section id="membership" class="membership">
        <div class="container">
            <div class="section-title">
                <h2>Paket Membership</h2>
                <p>Pilih paket yang sesuai dengan kebutuhan dan tujuan fitness Anda</p>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="pricing-card">
                        <h4>Basic</h4>
                        <div class="price">Rp 299K <span>/bulan</span></div>
                        <ul>
                            <li>Akses gym 06:00 - 22:00</li>
                            <li>Semua peralatan dasar</li>
                            <li>Locker gratis</li>
                            <li>WiFi gratis</li>
                            <li>1 sesi konsultasi</li>
                        </ul>
                        <a href="#" class="btn btn-outline-custom w-100" data-package="Basic">Pilih Paket</a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="pricing-card">
                        <h4>Premium</h4>
                        <div class="price">Rp 499K <span>/bulan</span></div>
                        <ul>
                            <li>Akses gym 24 jam</li>
                            <li>Semua peralatan + area khusus</li>
                            <li>Locker pribadi</li>
                            <li>2 sesi personal training</li>
                            <li>Kelas grup unlimited</li>
                            <li>Konsultasi nutrisi</li>
                        </ul>
                        <a href="#" class="btn btn-primary-custom w-100" data-package="Premium">Pilih Paket</a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="pricing-card">
                        <h4>VIP</h4>
                        <div class="price">Rp 799K <span>/bulan</span></div>
                        <ul>
                            <li>Akses VIP 24 jam</li>
                            <li>Area eksklusif + sauna</li>
                            <li>Locker VIP + handuk</li>
                            <li>Personal trainer dedicated</li>
                            <li>Meal plan khusus</li>
                            <li>Massage therapy</li>
                        </ul>
                        <a href="#" class="btn btn-outline-custom w-100" data-package="VIP">Pilih Paket</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Articles Section -->
    <section id="articles" class="articles py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2>Artikel & Tips</h2>
                <p>Dapatkan informasi terbaru seputar fitness, nutrisi, dan gaya hidup sehat</p>
            </div>

            <div class="row">
                @foreach($articles->take(3) as $article)
                    <div class="col-lg-4 mb-4">
                        <div class="article-card h-100 shadow-sm">
                            <img src="{{ $article->featured_image ? asset('storage/' . $article->featured_image) : 'https://via.placeholder.com/600x400?text=No+Image' }}"
                                alt="{{ $article->title }}"
                                class="img-fluid rounded-top">

                            <div class="article-card-body p-3">
                                <div class="article-meta small text-muted mb-2">
                                    <i class="fas fa-calendar"></i> {{ $article->created_at->translatedFormat('d F Y') }}
                                </div>
                                <h5 class="mb-2">{{ $article->title }}</h5>
                                <p>{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 100) }}</p>
                                <a href="{{ route('artikel.show', $article->slug) }}" class="read-more text-decoration-none">
                                    Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                                {{-- <a href="{{ route('articles.show', $article->slug) }}" class="read-more text-decoration-none">
                                    Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                                </a> --}}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- welcome.blade.php -->
            <div class="text-center mt-4">
                <a href="{{ route('artikel.index') }}" class="btn btn-primary px-4">
                    Lihat Semua Artikel
                </a>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="gallery">
        <div class="container">
            <div class="section-title">
                <h2>Gallery</h2>
                <p>Lihat fasilitas lengkap dan suasana energik di Nuansa Gym</p>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/f9ae21b6-f11e-4226-b832-26dde48c27fc.png" alt="Modern gym weight training area with barbells, plates, and power racks under professional lighting">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/3ba686f3-22df-4cb9-88fd-c17fc10221ea.png" alt="Cardio section with treadmills, elliptical machines, and exercise bikes facing large windows">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a945a45d-8dcc-4389-bc55-2967a55bf72d.png" alt="Group fitness studio with wooden floors, mirrors, and yoga mats arranged for a class">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/57af77a0-7aa1-42ca-b845-01c1740289f4.png" alt="Functional training area with kettlebells, medicine balls, and suspension trainers">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/08719e0b-9fe2-473c-af9e-4592a074e258.png" alt="Luxury sauna and spa area with wooden benches and ambient lighting for relaxation">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-item">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/5849bc91-f7d5-4a0b-92fd-7afa4a2f04d1.png" alt="Modern juice bar and nutrition area with healthy smoothies and supplements on display">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>Testimoni Member</h2>
                <p>Dengarkan cerita sukses dari member-member Nuansa Gym</p>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <p>"Nuansa Gym benar-benar mengubah hidup saya. Dalam 6 bulan, saya berhasil menurunkan berat badan 15kg dan merasa lebih sehat dan percaya diri. Pelatihnya sangat profesional dan motivatif!"</p>
                        <div class="testimonial-author">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2e574d58-bbb4-4623-8e05-b65bc019fa03.png" alt="Professional headshot of a happy woman in her 30s with athletic build showing confidence and health">
                            <div class="author-info">
                                <h6>Sarah Wijaya</h6>
                                <span>Marketing Manager</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <p>"Fasilitas di Nuansa Gym sangat lengkap dan modern. Yang paling saya suka adalah suasananya yang mendukung dan komunitas yang solid. Setiap hari latihan jadi lebih semangat!"</p>
                        <div class="testimonial-author">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/c417d9b0-c0bb-4302-972a-13980031c0a8.png" alt="Professional headshot of a fit man in his 20s wearing athletic wear with a confident smile">
                            <div class="author-info">
                                <h6>Andi Pratama</h6>
                                <span>Software Developer</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card">
                        <p>"Sebagai ibu rumah tangga, saya awalnya ragu untuk bergabung di gym. Tapi trainer di sini sangat sabar dan membantu saya menyesuaikan program dengan kondisi saya. Hasilnya luar biasa!"</p>
                        <div class="testimonial-author">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/b24b06c0-9a52-4b3c-a6ad-07cfc0fb464a.png" alt="Professional headshot of a cheerful mother in her 40s showing vitality and fitness transformation">
                            <div class="author-info">
                                <h6>Lisa Handayani</h6>
                                <span>Ibu Rumah Tangga</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-title">
                <h2>Kontak Kami</h2>
                <p>Hubungi kami untuk informasi lebih lanjut atau kunjungi langsung gym kami</p>
            </div>
            <div class="row">
                <div class="col-lg-8">
                    <div class="contact-form">
                        <h4 class="mb-4">Kirim Pesan</h4>
                        <form id="contactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="email" class="form-control" name="email" placeholder="Email" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="tel" class="form-control" name="telepon" placeholder="No. Telepon" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <select class="form-control" name="layanan" required>
                                        <option value="">Pilih Layanan</option>
                                        <option value="membership">Informasi Membership</option>
                                        <option value="personal">Personal Training</option>
                                        <option value="group">Kelas Grup</option>
                                        <option value="other">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" name="pesan" rows="5" placeholder="Pesan Anda" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="contact-info">
                        <h4 class="mb-4">Informasi Kontak</h4>

                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h6>Alamat</h6>
                                <p>Jl. Sudirman No. 123<br>Jakarta Selatan 12190</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h6>Telepon</h6>
                                <p>+62 21 1234 5678<br>+62 812 3456 7890</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h6>Email</h6>
                                <p>info@nuansagym.com<br>support@nuansagym.com</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h6>Jam Operasional</h6>
                                <p>24 Jam (Member Premium & VIP)<br>06:00 - 22:00 (Member Basic)</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h6>Follow Us</h6>
                            <div class="social-links">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-youtube"></i></a>
                                <a href="#"><i class="fab fa-tiktok"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <a href="https://wa.me/6285311065944" target="_blank" class="wa-float" aria-label="Chat WhatsApp">
        <div class="wa-content">
            <i class="bi bi-whatsapp"></i>
            <span>Chat WhatsApp</span>
        </div>
    </a>

@endsection
