document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
        });
    });

    // Dynamic border-radius effect
    const cards = document.querySelectorAll('.value-card, .product-card, .process-step, .testimonial-card');
    
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const distX = (x - centerX) / centerX;
            const distY = (y - centerY) / centerY;
            
            // Calcular border-radius dinámico (entre 8px y 16px)
            const baseBorderRadius = 12;
            const maxVariation = 4;
            const radiusTL = baseBorderRadius + (distX * maxVariation) + (distY * maxVariation);
            const radiusTR = baseBorderRadius - (distX * maxVariation) + (distY * maxVariation);
            const radiusBR = baseBorderRadius - (distX * maxVariation) - (distY * maxVariation);
            const radiusBL = baseBorderRadius + (distX * maxVariation) - (distY * maxVariation);
            
            card.style.borderRadius = `${Math.max(8, radiusTL)}px ${Math.max(8, radiusTR)}px ${Math.max(8, radiusBR)}px ${Math.max(8, radiusBL)}px`;
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.borderRadius = '12px';
        });
    });

    const navbar = document.querySelector('.site-nav');
    const footerContent = document.querySelector('.footer-content');

    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });
    }

    if (footerContent) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    footerContent.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        observer.observe(footerContent);
    }
});
