document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    // ========== Utility Functions ==========
    const debounce = (func, wait) => {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    };

    const throttle = (func, limit) => {
        let inThrottle;
        return function(...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    };

    // ========== Mobile Menu Toggle ==========
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isExpanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
            mobileMenuBtn.setAttribute('aria-expanded', !isExpanded);
            mobileMenu.classList.toggle('hidden');
            mobileMenu.classList.toggle('active');
            
            const icon = mobileMenuBtn.querySelector('i');
            if (mobileMenu.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
                document.body.style.overflow = 'hidden';
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
                document.body.style.overflow = '';
            }
        });

        // Close menu when clicking on links
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenu.classList.remove('active');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
                mobileMenuBtn.querySelector('i').classList.remove('fa-times');
                mobileMenuBtn.querySelector('i').classList.add('fa-bars');
                document.body.style.overflow = '';
            });
        });

        // Close on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
                mobileMenuBtn.click();
            }
        });
    }

    // ========== Navbar Scroll Effect ==========
    const navbar = document.getElementById('navbar');
    let lastScroll = 0;

    const handleScroll = throttle(() => {
        const currentScroll = window.pageYOffset;
        
        // Add shadow on scroll
        if (currentScroll > 10) {
            navbar.classList.add('shadow-lg');
        } else {
            navbar.classList.remove('shadow-lg');
        }

        // Hide/show on scroll direction
        if (currentScroll > lastScroll && currentScroll > 100) {
            navbar.style.transform = 'translateY(-100%)';
        } else {
            navbar.style.transform = 'translateY(0)';
        }
        
        lastScroll = currentScroll;
    }, 100);

    window.addEventListener('scroll', handleScroll);

    // ========== Intersection Observer for Animations ==========
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                
                // Trigger counter animation if it's a counter
                const counters = entry.target.querySelectorAll('.counter');
                counters.forEach(counter => animateCounter(counter));
                
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-up').forEach(el => {
        observer.observe(el);
    });

    // ========== Counter Animation ==========
    function animateCounter(counter) {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += step;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        
        updateCounter();
    }

    // ========== FAQ Accordion ==========
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const button = item.querySelector('button');
        const answer = item.querySelector('div[id^="faq-"]');
        const icon = button.querySelector('i');

        button.addEventListener('click', () => {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            
            // Close all others
            faqItems.forEach(otherItem => {
                const otherBtn = otherItem.querySelector('button');
                const otherAnswer = otherItem.querySelector('div[id^="faq-"]');
                const otherIcon = otherBtn.querySelector('i');

                if (otherItem !== item) {
                    otherBtn.setAttribute('aria-expanded', 'false');
                    otherAnswer.classList.add('hidden');
                    otherAnswer.hidden = true;
                    otherIcon.style.transform = 'rotate(0deg)';
                }
            });

            // Toggle current
            button.setAttribute('aria-expanded', !isExpanded);
            
            if (!isExpanded) {
                answer.classList.remove('hidden');
                answer.hidden = false;
                icon.style.transform = 'rotate(180deg)';
            } else {
                answer.classList.add('hidden');
                answer.hidden = true;
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });

    // ========== Smooth Scroll ==========
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                const navHeight = navbar.offsetHeight;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - navHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ========== Form Handling with Validation ==========
    const evaluationForm = document.getElementById('evaluation-form');
    
    if (evaluationForm) {
        const inputs = evaluationForm.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('blur', () => validateField(input));
            input.addEventListener('input', () => {
                if (input.classList.contains('error')) {
                    validateField(input);
                }
            });
        });

        function validateField(field) {
            const value = field.value.trim();
            let isValid = true;
            let errorMessage = '';

            field.classList.remove('error', 'success');
            const existingError = field.parentNode.querySelector('.error-message');
            if (existingError) {
                existingError.classList.add('hidden');
            }

            if (field.hasAttribute('required') && !value) {
                isValid = false;
                errorMessage = 'هذا الحقل مطلوب';
            } else if (field.type === 'tel' && value && !/^[0-9\s\-\+]{9,}$/.test(value)) {
                isValid = false;
                errorMessage = 'رقم الهاتف غير صحيح';
            } else if (field.name === 'name' && value.length < 3) {
                isValid = false;
                errorMessage = 'الاسم يجب أن يكون 3 أحرف على الأقل';
            } else if (field.name === 'description' && value.length < 10) {
                isValid = false;
                errorMessage = 'الوصف يجب أن يكون 10 أحرف على الأقل';
            }

            if (!isValid) {
                field.classList.add('error');
                const errorSpan = field.parentNode.querySelector('.error-message');
                if (errorSpan) {
                    errorSpan.textContent = errorMessage;
                    errorSpan.classList.remove('hidden');
                }
            } else if (value) {
                field.classList.add('success');
            }

            return isValid;
        }

        evaluationForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            let isFormValid = true;
            inputs.forEach(input => {
                if (input.hasAttribute('required') || input.value.trim()) {
                    if (!validateField(input)) {
                        isFormValid = false;
                    }
                }
            });

            if (!isFormValid) {
                const firstError = evaluationForm.querySelector('.error');
                if (firstError) {
                    firstError.focus();
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            const submitBtn = evaluationForm.querySelector('button[type="submit"]');
            const submitText = document.getElementById('submit-text');
            const submitSpinner = document.getElementById('submit-spinner');
            
            submitBtn.disabled = true;
            submitText.textContent = 'جاري الإرسال...';
            submitSpinner.classList.remove('hidden');

            const formData = new FormData(evaluationForm);
            const data = Object.fromEntries(formData.entries());
            
            const message = `السلام عليكم أستاذة شريفة،\n\n` +
                           `أنا *${data.name}*، أرغب في استشارة قانونية بخصوص *${data.case_type}*.\n\n` +
                           `📱 رقم الهاتف: ${data.phone || 'غير مذكور'}\n\n` +
                           `📝 تفاصيل القضية:\n${data.description}\n\n` +
                           `أرجو التواصل معي في أقرب وقت ممكن.`;
            
            const whatsappUrl = `https://wa.me/212690075275?text=${encodeURIComponent(message)}`;
            
            setTimeout(() => {
                window.open(whatsappUrl, '_blank');
                
                submitText.innerHTML = '<i class="fas fa-check ml-2"></i> تم الإرسال بنجاح';
                submitSpinner.classList.add('hidden');
                submitBtn.classList.remove('from-gold', 'to-gold-dark');
                submitBtn.classList.add('bg-green-600');
                
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitText.textContent = 'إرسال عبر واتساب للمراجعة';
                    submitBtn.classList.remove('bg-green-600');
                    submitBtn.classList.add('from-gold', 'to-gold-dark');
                    evaluationForm.reset();
                    inputs.forEach(input => input.classList.remove('success'));
                }, 3000);
            }, 1000);
        });
    }

    // ========== Back to Top Button ==========
    const backToTopBtn = document.getElementById('back-to-top');
    
    if (backToTopBtn) {
        const toggleBackToTop = throttle(() => {
            if (window.pageYOffset > 500) {
                backToTopBtn.classList.remove('opacity-0', 'invisible');
                backToTopBtn.classList.add('opacity-100', 'visible');
            } else {
                backToTopBtn.classList.add('opacity-0', 'invisible');
                backToTopBtn.classList.remove('opacity-100', 'visible');
            }
        }, 100);

        window.addEventListener('scroll', toggleBackToTop);

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // ========== Lazy Loading Images ==========
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px 0px'
        });

        document.querySelectorAll('img[loading="lazy"]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // ========== Active Navigation Link ==========
    const sections = document.querySelectorAll('section[id]');
    
    const highlightNav = throttle(() => {
        const scrollY = window.pageYOffset;
        const navHeight = navbar.offsetHeight;

        sections.forEach(section => {
            const sectionHeight = section.offsetHeight;
            const sectionTop = section.offsetTop - navHeight - 100;
            const sectionId = section.getAttribute('id');
            
            if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                document.querySelectorAll('nav a[href^="#"]').forEach(link => {
                    link.classList.remove('text-gold', 'border-gold');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('text-gold', 'border-gold');
                    }
                });
            }
        });
    }, 100);

    window.addEventListener('scroll', highlightNav);

    // ========== Cookie Consent ==========
    const cookieBanner = document.getElementById('cookie-banner');
    const acceptCookiesBtn = document.getElementById('accept-cookies');
    
    if (cookieBanner && acceptCookiesBtn) {
        // Check if user already accepted
        if (!localStorage.getItem('cookiesAccepted')) {
            setTimeout(() => {
                cookieBanner.hidden = false;
                setTimeout(() => {
                    cookieBanner.classList.remove('translate-y-full');
                }, 100);
            }, 2000);
        }

        acceptCookiesBtn.addEventListener('click', () => {
            localStorage.setItem('cookiesAccepted', 'true');
            cookieBanner.classList.add('translate-y-full');
            setTimeout(() => {
                cookieBanner.hidden = true;
            }, 300);
        });
    }

    // ========== Preload Critical Resources ==========
    const preloadLinks = [
        'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Tajawal:wght@300;400;500;700&display=swap',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
    ];

    preloadLinks.forEach(href => {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.as = 'style';
        link.href = href;
        document.head.appendChild(link);
    });
});