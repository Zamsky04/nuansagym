// Animate numbers in stats section
        function animateNumbers() {
            const stats = document.querySelectorAll('.stat-number');

            stats.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-count'));
                const increment = target / 50;
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    stat.textContent = Math.floor(current);

                    if (current >= target) {
                        stat.textContent = target.toLocaleString();
                        clearInterval(timer);
                    }
                }, 30);
            });
        }

        // Loading animation for articles
        function loadArticles() {
            const articles = document.querySelectorAll('.loading');

            articles.forEach((article, index) => {
                setTimeout(() => {
                    article.classList.add('loaded');
                }, index * 100);
            });
        }

        // Filter articles
        function filterArticles(category) {
            const articles = document.querySelectorAll('.article-item');
            const buttons = document.querySelectorAll('.filter-btn');

            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // Filter articles
            articles.forEach(article => {
                if (category === 'all' || article.getAttribute('data-category') === category) {
                    article.style.display = 'block';
                    setTimeout(() => {
                        article.style.opacity = '1';
                        article.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    article.style.opacity = '0';
                    article.style.transform = 'translateY(30px)';
                    setTimeout(() => {
                        article.style.display = 'none';
                    }, 300);
                }
            });
        }

        // Search articles
        function searchArticles() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const articles = document.querySelectorAll('.article-item');

            articles.forEach(article => {
                const title = article.querySelector('.article-title').textContent.toLowerCase();
                const excerpt = article.querySelector('.article-excerpt').textContent.toLowerCase();

                if (title.includes(searchTerm) || excerpt.includes(searchTerm) || searchTerm === '') {
                    article.style.display = 'block';
                    article.style.opacity = '1';
                    article.style.transform = 'translateY(0)';
                } else {
                    article.style.opacity = '0';
                    article.style.transform = 'translateY(30px)';
                    setTimeout(() => {
                        article.style.display = 'none';
                    }, 300);
                }
            });
        }

        // Search on Enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchArticles();
            }
        });

        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Intersection Observer for stats animation
        const statsSection = document.querySelector('.stats-section');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateNumbers();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        observer.observe(statsSection);

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadArticles();
        });

        // Add scroll effect to navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.header');
            if (window.scrollY > 100) {
                navbar.style.background = 'rgba(26, 26, 26, 0.95)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'var(--primary-black)';
                navbar.style.backdropFilter = 'none';
            }
        });

        // Add hover effect to article cards
        document.querySelectorAll('.article-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
