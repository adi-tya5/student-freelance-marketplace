// Student Freelance Marketplace - Main JS

// Live search on homepage/gigs (enhanced filter)
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide flash alerts after 5s
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Enhanced form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const required = this.querySelectorAll('[required]');
            let valid = true;
            
            required.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    valid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!valid) {
                e.preventDefault();
                // Vibrate for mobile feedback
                if (navigator.vibrate) navigator.vibrate(100);
            }
        });
    });

    // Input feedback
    document.querySelectorAll('input, textarea, select').forEach(input => {
        input.addEventListener('blur', function() {
            this.classList.remove('is-invalid');
        });
    });

    // Smooth scroll to top
    const scrollTopBtn = document.createElement('button');
    scrollTopBtn.innerHTML = '↑';
    scrollTopBtn.className = 'btn btn-primary rounded-circle position-fixed bottom-0 end-0 m-4 p-3 shadow-lg';
    scrollTopBtn.style.cssText = 'z-index: 1000; font-size: 1.2rem; display: none;';
    document.body.appendChild(scrollTopBtn);
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            scrollTopBtn.style.display = 'block';
        } else {
            scrollTopBtn.style.display = 'none';
        }
    });
    
    scrollTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Gig cards hover enhancement
    document.querySelectorAll('.gig-card, .card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Admin table search (client-side)
    const adminTables = document.querySelectorAll('.admin-search');
    if (adminTables.length) {
        // Future enhancement
        console.log('Admin search ready');
    }

    // Mobile navbar collapse fix
    const navbarToggler = document.querySelector('.navbar-toggler');
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function() {
            setTimeout(() => {
                window.scrollTo(0, 0);
            }, 300);
        });
    }

    // Form auto-resize textarea
    document.querySelectorAll('textarea').forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });

    console.log('StudentFreelance JS loaded successfully!');
});

