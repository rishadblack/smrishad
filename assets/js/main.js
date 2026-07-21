document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const header = document.querySelector('.site-header');
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    const navLinks = [...document.querySelectorAll('.nav-link')];
    const themeToggle = document.querySelector('.theme-toggle');
    const backToTop = document.querySelector('.back-to-top');
    const currentYear = document.getElementById('current-year');
    const sections = [...document.querySelectorAll('main section[id]')];
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (currentYear) {
        currentYear.textContent = new Date().getFullYear();
    }

    const updateExperienceYears = () => {
        const careerStart = new Date(2014, 5, 15);
        const millisecondsPerYear = 1000 * 60 * 60 * 24 * 365.2425;
        const years = (Date.now() - careerStart.getTime()) / millisecondsPerYear;
        const roundedYears = Math.max(0, Math.floor(years * 10) / 10).toFixed(1);

        document.querySelectorAll('[data-experience-years]').forEach((element) => {
            element.textContent = `${roundedYears}+`;
        });
    };

    updateExperienceYears();

    const updateHeader = () => {
        const scrolled = window.scrollY > 18;
        header.classList.toggle('scrolled', scrolled);
        backToTop.classList.toggle('visible', window.scrollY > 560);
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    const closeMenu = () => {
        navMenu.classList.remove('open');
        header.classList.remove('menu-open');
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Open navigation');
    };

    navToggle.addEventListener('click', () => {
        const isOpen = navMenu.classList.toggle('open');
        header.classList.toggle('menu-open', isOpen);
        navToggle.setAttribute('aria-expanded', String(isOpen));
        navToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
    });

    navLinks.forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('click', (event) => {
        if (!navMenu.classList.contains('open')) return;
        if (!navMenu.contains(event.target) && !navToggle.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navMenu.classList.contains('open')) {
            closeMenu();
            navToggle.focus();
        }
    });

    const setTheme = (theme) => {
        root.dataset.theme = theme;
        localStorage.setItem('theme', theme);
        themeToggle.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
        const themeColor = theme === 'dark' ? '#070b14' : '#f6f8fc';
        document.querySelector('meta[name="theme-color"]')?.setAttribute('content', themeColor);
    };

    setTheme(root.dataset.theme || 'dark');
    themeToggle.addEventListener('click', () => {
        setTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
    });

    const setActiveLink = (id) => {
        navLinks.forEach((link) => {
            const isActive = link.getAttribute('href') === `#${id}`;
            link.classList.toggle('active', isActive);
            if (isActive) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    if ('IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    setActiveLink(entry.target.id);
                }
            });
        }, {
            rootMargin: '-30% 0px -58% 0px',
            threshold: 0
        });

        sections.forEach((section) => sectionObserver.observe(section));
    }

    const revealElements = [...document.querySelectorAll('.reveal')];
    if (reduceMotion || !('IntersectionObserver' in window)) {
        revealElements.forEach((element) => element.classList.add('is-visible'));
    } else {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: '0px 0px -10% 0px',
            threshold: 0.12
        });

        revealElements.forEach((element) => revealObserver.observe(element));
    }

    const skillTabs = [...document.querySelectorAll('.skill-tab')];
    const skillChips = [...document.querySelectorAll('.skill-chip')];

    skillTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const filter = tab.dataset.filter;

            skillTabs.forEach((item) => {
                const selected = item === tab;
                item.classList.toggle('active', selected);
                item.setAttribute('aria-selected', String(selected));
            });

            skillChips.forEach((chip) => {
                const visible = filter === 'all' || chip.dataset.category === filter;
                chip.classList.toggle('is-hidden', !visible);
            });
        });
    });

    backToTop.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: reduceMotion ? 'auto' : 'smooth'
        });
    });

    const contactForm = document.getElementById('contact-form');
    const formStatus = document.getElementById('form-status');

    if (contactForm && formStatus) {
        const fields = [...contactForm.querySelectorAll('input, textarea')];

        const setStatus = (message, type = '') => {
            formStatus.textContent = message;
            formStatus.className = `form-status ${type}`.trim();
        };

        const validateEmail = (email) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        fields.forEach((field) => {
            field.addEventListener('input', () => {
                field.classList.remove('field-error');
                setStatus('');
            });
        });

        contactForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const formData = new FormData(contactForm);
            const name = String(formData.get('name') || '').trim();
            const email = String(formData.get('email') || '').trim();
            const subject = String(formData.get('subject') || '').trim();
            const message = String(formData.get('message') || '').trim();
            let valid = true;

            fields.forEach((field) => {
                const value = String(formData.get(field.name) || '').trim();
                const invalid = !value || (field.type === 'email' && !validateEmail(value));
                field.classList.toggle('field-error', invalid);
                if (invalid) valid = false;
            });

            if (!valid) {
                setStatus('Please complete all fields with a valid email address.', 'error');
                return;
            }

            const body = [
                `Name: ${name}`,
                `Email: ${email}`,
                '',
                message
            ].join('\n');

            const mailto = `mailto:rishad.black@gmail.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
            setStatus('Opening your email app…', 'success');
            window.location.href = mailto;
        });
    }
});
