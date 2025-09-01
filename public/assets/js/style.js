// Navbar Scroll Effect
document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.getElementById('navbar');

        // Tambah/kurangi class scrolled saat scroll
        window.addEventListener('scroll', function() {
            if (!navbar) return;
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });


        // ===== Active link logic =====
        const navLinks = document.querySelectorAll('.nav-link');

        function setActiveByHrefMatch(hrefToMatch) {
            navLinks.forEach(l => l.classList.remove('active'));
            const match = Array.from(navLinks).find(l => (l.getAttribute('href') || '').includes(hrefToMatch));
            if (match) match.classList.add('active');
        }

        // Deteksi halaman: jika bukan homepage, tandai berdasarkan route
        const onHome = window.location.pathname === '/' || window.location.pathname === '';
        if (!onHome) {
            // Jika path mengandung "/artikel" -> aktifkan Artikel
            if (window.location.pathname.startsWith('/artikel')) {
                setActiveByHrefMatch("{{ route('artikel.index') }}");
            } else {
                // fallback: tandai Beranda jika bukan artikel
                setActiveByHrefMatch('{{ url('/') }}');
            }
        } else {
            // Di homepage: aktif dinamis berdasarkan section terlihat
            const sections = document.querySelectorAll('section[id]');
            function handleScrollActive() {
                let current = '';
                const offset = 200;
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    if (window.pageYOffset >= sectionTop - offset) {
                        current = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    const href = link.getAttribute('href') || '';
                    // aktif jika href tepat ke /#current atau #current
                    if (href === `#${current}` || href === `{{ url('/') }}#${current}`) {
                        link.classList.add('active');
                    } else if (!href.includes('#') && (current === '' || window.pageYOffset < 150)) {
                        // Saat di paling atas -> aktifkan Beranda
                        if (href === '{{ url('/') }}') {
                            link.classList.add('active');
                        } else {
                            link.classList.remove('active');
                        }
                    } else {
                        // Non match -> remove
                        if (!(href === `#${current}` || href === `{{ url('/') }}#${current}`)) {
                            link.classList.remove('active');
                        }
                    }
                });
            }

            // Set active awal berdasarkan hash (kalau buka /#about langsung)
            handleScrollActive();
            window.addEventListener('scroll', handleScrollActive);
            window.addEventListener('hashchange', handleScrollActive);
        }

        // ===== Smooth Scrolling hanya untuk link yang targetnya ADA di halaman saat ini =====
        document.querySelectorAll('a.nav-link').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href') || '';
                const url = new URL(href, window.location.origin);

                // Jika link mengarah ke halaman/host lain (mis. /artikel) -> biarkan default
                const samePage = (url.origin === window.location.origin) &&
                                (url.pathname === window.location.pathname);

                // Jika ada hash dan masih di halaman yang sama, dan target section ada -> smooth scroll
                if (samePage && url.hash) {
                    const target = document.querySelector(url.hash);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        history.replaceState(null, '', url.hash); // update hash di URL tanpa reload
                    }
                    // jika target tidak ada, biarkan default (supaya tidak macet)
                }
                // Jika bukan samePage (mis. sedang di /artikel lalu klik /#about), biarkan default:
                // browser akan pindah ke homepage dan scroll otomatis ke #about.
            });
        });

        // Contact Form Submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Simple form validation and submission simulation
            const formData = new FormData(this);

            // Show success message
            alert('Terima kasih! Pesan Anda telah terkirim. Tim kami akan menghubungi Anda segera.');

            // Reset form
            this.reset();
        });

        // Intersection Observer for Animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.pricing-card, .article-card, .testimonial-card, .gallery-item').forEach(el => {
            observer.observe(el);
        });

        // Gallery Image Click Effect
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.addEventListener('click', function() {
                const img = this.querySelector('img');
                // Simple modal simulation
                const modal = document.createElement('div');
                modal.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0,0,0,0.9);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 10000;
                    cursor: pointer;
                `;

                const modalImg = img.cloneNode();
                modalImg.style.cssText = `
                    max-width: 90%;
                    max-height: 90%;
                    object-fit: contain;
                `;

                modal.appendChild(modalImg);
                document.body.appendChild(modal);

                modal.addEventListener('click', function() {
                    document.body.removeChild(modal);
                });
            });
        });

        // Counter Animation
        function animateCounters() {
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const count = parseInt(counter.innerText);
                const increment = target / 100;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(() => animateCounters(), 50);
                } else {
                    counter.innerText = target;
                }
            });
        }

        // Mobile Menu Close on Link Click
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                const navbarCollapse = document.getElementById('navbarNav');
                if (navbarCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getInstance(navbarCollapse).hide();
                }
            });
        });

        // Membership WhatsApp Integration
        document.querySelectorAll('.pricing-card .btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();

                const packageType = this.getAttribute('data-package');
                const phoneNumber = '6281212464048'; // Ganti dengan nomor WhatsApp Nuansa Gym

                let packageDetails = '';
                let packagePrice = '';

                switch(packageType) {
                    case 'Basic':
                        packagePrice = 'Rp 299K/bulan';
                        packageDetails = `
✅ Akses gym 06:00 - 22:00
✅ Semua peralatan dasar
✅ Locker gratis
✅ WiFi gratis
✅ 1 sesi konsultasi`;
                        break;
                    case 'Premium':
                        packagePrice = 'Rp 499K/bulan';
                        packageDetails = `
✅ Akses gym 24 jam
✅ Semua peralatan + area khusus
✅ Locker pribadi
✅ 2 sesi personal training
✅ Kelas grup unlimited
✅ Konsultasi nutrisi`;
                        break;
                    case 'VIP':
                        packagePrice = 'Rp 799K/bulan';
                        packageDetails = `
✅ Akses VIP 24 jam
✅ Area eksklusif + sauna
✅ Locker VIP + handuk
✅ Personal trainer dedicated
✅ Meal plan khusus
✅ Massage therapy`;
                        break;
                }

                const message = `Halo Nuansa Gym! 👋

Saya tertarik dengan paket *${packageType}* (${packagePrice})

Fasilitas yang didapat:${packageDetails}

Mohon informasi lebih lanjut mengenai:
- Proses pendaftaran
- Syarat dan ketentuan
- Jadwal kunjungan

Terima kasih! 🏋️‍♂️`;

                const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
                window.open(whatsappUrl, '_blank');
            });
        });

        // Add CSS for floating animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes floatUp {
                0% {
                    opacity: 1;
                    transform: translateY(0);
                }
                100% {
                    opacity: 0;
                    transform: translateY(-50px);
                }
            }
        `;
        document.head.appendChild(style);

        // Parallax Effect for Hero Section (disabled to prevent overlap)
        // window.addEventListener('scroll', function() {
        //     const scrolled = window.pageYOffset;
        //     const hero = document.querySelector('.hero');
        //     if (hero) {
        //         hero.style.transform = `translateY(${scrolled * 0.5}px)`;
        //     }
        // });

        // Dynamic Year in Footer
        document.addEventListener('DOMContentLoaded', function() {
            const yearElements = document.querySelectorAll('.current-year');
            const currentYear = new Date().getFullYear();
            yearElements.forEach(el => {
                el.textContent = currentYear;
            });
        });
        });
