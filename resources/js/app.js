import './bootstrap';

// Smooth scrolling untuk anchor links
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

// Intersection Observer untuk scroll animations dengan in dan out
const observerOptions = {
    threshold: [0, 0.1, 0.5],
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
            // Elemen masuk viewport - ANIMATE IN
            const delay = index * 0.08;
            entry.target.style.animationDelay = `${delay}s`;
            entry.target.classList.add('animate-in');
            entry.target.classList.remove('animate-out');
        } else {
            // Elemen keluar viewport - ANIMATE OUT
            entry.target.classList.remove('animate-in');
            entry.target.classList.add('animate-out');
        }
    });
}, observerOptions);

// Observe semua elemen dengan data-animate
document.querySelectorAll('[data-animate]').forEach(el => {
    observer.observe(el);
});

// Counter animation untuk numbers
const counterObserver = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const counters = entry.target.querySelectorAll('[data-count]');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-count'));
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current);
                    }
                }, 30);
            });
            counterObserver.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe counter sections
document.querySelectorAll('[data-counter-section]').forEach(section => {
    counterObserver.observe(section);
});

// Navbar scroll effect dengan glassmorphism dinamis - KEEP DARK
let scrollPos = 0;
const navbar = document.querySelector('nav');

window.addEventListener('scroll', () => {
    const currentScrollPos = window.pageYOffset || document.documentElement.scrollTop;
    
    if (currentScrollPos > 50) {
        if (navbar) {
            navbar.classList.add('navbar-scrolled');
            navbar.style.backdropFilter = 'blur(10px)';
            // KEEP DARK - DON'T SET WHITE BACKGROUND
            navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.3)';
        }
    } else {
        if (navbar) {
            navbar.classList.remove('navbar-scrolled');
            navbar.style.backdropFilter = 'blur(5px)';
            navbar.style.boxShadow = '';
        }
    }
    scrollPos = currentScrollPos;
});

// Mobile menu toggle
const mobileMenuBtn = document.querySelector('[data-mobile-menu]');
const mobileMenu = document.querySelector('[data-mobile-nav]');

if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', () => {
        mobileMenuBtn.classList.toggle('active');
        mobileMenu.classList.toggle('hidden');
    });

    // Close menu saat click link
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenuBtn.classList.remove('active');
            mobileMenu.classList.add('hidden');
        });
    });
}

// Parallax effect untuk hero section dengan smooth animation
const heroSection = document.querySelector('[data-parallax]');
if (heroSection) {
    window.addEventListener('scroll', () => {
        const scrollPos = window.pageYOffset;
        const elements = heroSection.querySelectorAll('[data-parallax-item]');
        elements.forEach(el => {
            const speed = parseFloat(el.getAttribute('data-parallax-speed')) || 0.5;
            const yOffset = scrollPos * speed;
            el.style.transform = `translateY(${yOffset}px)`;
            el.style.willChange = 'transform';
        });
    });
}

// Hover effects untuk cards
document.querySelectorAll('[data-card]').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.classList.add('card-active');
    });
    
    card.addEventListener('mouseleave', function() {
        this.classList.remove('card-active');
    });
});

// Active link dalam navbar saat scroll
window.addEventListener('scroll', () => {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('nav a[href^="#"]');
    
    let current = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (pageYOffset >= sectionTop - 200) {
            current = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href').slice(1) === current) {
            link.classList.add('active');
        }
    });
});

// Project filtering functionality
const projectFilters = document.getElementById('project-filters');
if (projectFilters) {
    const filterButtons = projectFilters.querySelectorAll('[data-filter]');
    const projectCards = document.querySelectorAll('.project-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            const filterValue = button.getAttribute('data-filter');
            
            // Update active button state
            filterButtons.forEach(btn => {
                btn.classList.remove('bg-gray-600', 'text-white');
                btn.classList.add('border', 'border-gray-300', 'dark:border-gray-600');
            });
            button.classList.add('bg-gray-600', 'text-white');
            button.classList.remove('border', 'border-gray-300', 'dark:border-gray-600');
            
            // Filter projects with smooth animation
            projectCards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                
                if (filterValue === 'all' || cardCategory === filterValue) {
                    // Show card
                    card.style.display = 'block';
                    card.style.opacity = '1';
                    card.style.pointerEvents = 'auto';
                    setTimeout(() => {
                        card.classList.add('animate-in');
                    }, 10);
                } else {
                    // Hide card
                    card.classList.remove('animate-in');
                    card.style.opacity = '0';
                    card.style.pointerEvents = 'none';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 700);
                }
            });
        });
    });
}

// Elements visible on initial load - trigger animation immediately
document.addEventListener('DOMContentLoaded', () => {
    const revealElements = document.querySelectorAll('[data-animate]');
    
    revealElements.forEach((el) => {
        // Check if element is already in view on load
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            el.classList.add('animate-in');
        }
    });
});
