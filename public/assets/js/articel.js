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

// Loading animation for articles (optional)
function loadArticles() {
  const cards = document.querySelectorAll('.article-card');
  cards.forEach((card, index) => {
    setTimeout(() => {
      card.classList.add('loaded');
    }, index * 100);
  });
}

// Smooth scroll for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});

// Intersection Observer for stats animation
const statsSection = document.querySelector('.stats-section');
if (statsSection) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateNumbers();
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  observer.observe(statsSection);
}

// Initialize
document.addEventListener('DOMContentLoaded', function () {
  loadArticles();
});

// Navbar scroll effect
window.addEventListener('scroll', function () {
  const navbar = document.querySelector('.header');
  if (!navbar) return;
  if (window.scrollY > 100) {
    navbar.style.background = 'rgba(26, 26, 26, 0.95)';
    navbar.style.backdropFilter = 'blur(10px)';
  } else {
    navbar.style.background = 'var(--primary-black)';
    navbar.style.backdropFilter = 'none';
  }
});

// Hover effect for article cards
document.querySelectorAll('.article-card').forEach(card => {
  card.addEventListener('mouseenter', function () {
    this.style.transform = 'translateY(-10px) scale(1.02)';
  });
  card.addEventListener('mouseleave', function () {
    this.style.transform = 'translateY(0) scale(1)';
  });
});
