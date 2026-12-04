(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

    /* ------------------------------------------------------------------ */
    /* Header: hide on scroll down, show on scroll up                      */
    /* ------------------------------------------------------------------ */
    const header = $('#site-header');
    if (header) {
        header.style.transition = 'transform 300ms ease';
        let lastScrollY = window.scrollY;
        let lastDirection = null;
        let lastToggleY = window.scrollY;
        let visible = true;
        const HIDE_THRESHOLD = 60;
        const SHOW_THRESHOLD = 60;

        const onScroll = () => {
            const current = window.scrollY;
            if (current <= 0) {
                visible = true;
                lastDirection = null;
                lastToggleY = 0;
                lastScrollY = 0;
                header.style.transform = '';
                return;
            }
            const direction = current > lastScrollY ? 'down' : 'up';
            if (direction !== lastDirection) {
                lastToggleY = current;
                lastDirection = direction;
            }
            if (direction === 'down' && visible && current - lastToggleY > HIDE_THRESHOLD) {
                visible = false;
                header.style.transform = 'translateY(-100%)';
            } else if (direction === 'up' && !visible && lastToggleY - current > SHOW_THRESHOLD) {
                visible = true;
                header.style.transform = '';
            }
            lastScrollY = current;
        };
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* ------------------------------------------------------------------ */
    /* Dropdowns and mobile navigation                                     */
    /* ------------------------------------------------------------------ */
    const closeDropdowns = (except) => {
        $$('.nav-dropdown').forEach((dropdown) => {
            if (dropdown !== except) dropdown.classList.add('hidden');
        });
    };

    $$('.nav-dropdown-toggle').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.stopPropagation();
            const dropdown = document.getElementById(button.dataset.dropdown);
            if (!dropdown) return;
            const wasHidden = dropdown.classList.contains('hidden');
            closeDropdowns(dropdown);
            dropdown.classList.toggle('hidden', !wasHidden);
        });
    });

    const userButton = $('#user-menu-button');
    const userMenu = $('#user-menu');
    if (userButton && userMenu) {
        userButton.addEventListener('click', (event) => {
            event.stopPropagation();
            const wasHidden = userMenu.classList.contains('hidden');
            closeDropdowns(userMenu);
            userMenu.classList.toggle('hidden', !wasHidden);
        });
    }

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.nav-dropdown') && !event.target.closest('.nav-dropdown-toggle') && !event.target.closest('#user-menu-button')) {
            closeDropdowns(null);
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeDropdowns(null);
    });

    const mobileMenu = $('#mobile-menu');
    const mobileButton = $('#mobile-menu-button');
    if (mobileMenu && mobileButton) {
        mobileButton.addEventListener('click', () => mobileMenu.classList.remove('hidden'));
        $$('[data-close-mobile-menu]', mobileMenu).forEach((element) => {
            element.addEventListener('click', () => mobileMenu.classList.add('hidden'));
        });
    }

    $$('[data-dismiss-flash]').forEach((button) => {
        button.addEventListener('click', () => {
            const container = $('#flash-messages');
            if (container) container.remove();
        });
    });

    /* ------------------------------------------------------------------ */
    /* Dialogs                                                             */
    /* ------------------------------------------------------------------ */
    $$('[data-open-dialog]').forEach((button) => {
        button.addEventListener('click', () => {
            const dialog = document.getElementById(button.dataset.openDialog);
            if (dialog && typeof dialog.showModal === 'function') dialog.showModal();
        });
    });
    $$('[data-close-dialog]').forEach((button) => {
        button.addEventListener('click', () => {
            const dialog = button.closest('dialog');
            if (dialog) dialog.close();
        });
    });
    $$('dialog[data-auto-open]').forEach((dialog) => {
        if (typeof dialog.showModal === 'function') dialog.showModal();
    });

    /* ------------------------------------------------------------------ */
    /* Password visibility toggles                                         */
    /* ------------------------------------------------------------------ */
    $$('.field-password-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const input = button.parentElement.querySelector('input');
            if (!input) return;
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            button.textContent = showing ? 'Show' : 'Hide';
            button.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
        });
    });

    /* ------------------------------------------------------------------ */
    /* Greeting modal and its image slider                                 */
    /* ------------------------------------------------------------------ */
    const greeting = $('#greeting-modal');
    if (greeting && typeof greeting.showModal === 'function' && !sessionStorage.getItem('greeting_shown')) {
        greeting.showModal();
        sessionStorage.setItem('greeting_shown', '1');
    }

    const landingSlides = $$('[data-landing-slide]');
    if (landingSlides.length > 0) {
        const landingDots = $$('[data-landing-dot]');
        let landingIndex = 0;
        const showLanding = (index) => {
            landingIndex = (index + landingSlides.length) % landingSlides.length;
            landingSlides.forEach((slide, i) => slide.classList.toggle('hidden', i !== landingIndex));
            landingDots.forEach((dot, i) => {
                dot.classList.toggle('bg-red-600', i === landingIndex);
                dot.classList.toggle('bg-gray-300', i !== landingIndex);
            });
        };
        $('.landing-prev')?.addEventListener('click', () => showLanding(landingIndex - 1));
        $('.landing-next')?.addEventListener('click', () => showLanding(landingIndex + 1));
        landingDots.forEach((dot) => dot.addEventListener('click', () => showLanding(Number(dot.dataset.landingDot))));
        window.setInterval(() => showLanding(landingIndex + 1), 3000);
    }

    /* ------------------------------------------------------------------ */
    /* Main image slider                                                   */
    /* ------------------------------------------------------------------ */
    const mainSlides = $$('[data-main-slide]');
    const mainSliderText = $('#main-slider-text');
    if (mainSlides.length > 0) {
        const textValues = mainSlides.map((slide) => slide.dataset.text || '');
        let current = 0;
        let animating = false;

        const setText = (index) => {
            if (!mainSliderText) return;
            mainSliderText.style.opacity = '0';
            mainSliderText.style.transform = 'translateY(64px)';
            window.setTimeout(() => {
                mainSliderText.textContent = textValues[index] || '';
                mainSliderText.style.opacity = '1';
                mainSliderText.style.transform = 'translateY(0)';
            }, 150);
        };
        mainSliderText.style.transition = 'opacity 600ms cubic-bezier(0.25, 0.46, 0.45, 0.94), transform 600ms cubic-bezier(0.25, 0.46, 0.45, 0.94)';

        const goTo = (index, direction = 'next') => {
            if (animating) return;
            animating = true;
            const nextIndex = (index + mainSlides.length) % mainSlides.length;
            const incoming = mainSlides[nextIndex];
            incoming.classList.remove('hidden');
            incoming.style.transition = 'none';
            incoming.style.transform = `translateX(${direction === 'next' ? '100%' : '-100%'})`;
            window.requestAnimationFrame(() => {
                incoming.style.transition = 'transform 600ms cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                incoming.style.transform = 'translateX(0)';
            });
            window.setTimeout(() => {
                mainSlides.forEach((slide, i) => {
                    slide.classList.add('hidden');
                    slide.style.transition = 'none';
                    slide.style.transform = '';
                    slide.classList.toggle('hidden', i !== nextIndex);
                });
                current = nextIndex;
                setText(current);
                animating = false;
            }, 700);
        };

        $('.main-slider-next')?.addEventListener('click', () => { window.clearInterval(mainTimer); goTo(current + 1, 'next'); });
        $('.main-slider-prev')?.addEventListener('click', () => { window.clearInterval(mainTimer); goTo(current - 1, 'prev'); });
        const mainTimer = window.setInterval(() => goTo(current + 1, 'next'), 5000);
    }

    /* ------------------------------------------------------------------ */
    /* Product slider                                                      */
    /* ------------------------------------------------------------------ */
    const productViewport = $('.product-slider-viewport');
    const productTrack = $('.product-slider-track');
    if (productViewport && productTrack) {
        const slides = $$('.product-slide', productTrack);
        const perCopy = slides.length / 3;
        let index = perCopy;
        let animating = false;

        const visibleCount = () => window.innerWidth < 640 ? 1 : window.innerWidth < 1024 ? 2 : 4;

        const layout = () => {
            const slot = productViewport.clientWidth / visibleCount();
            slides.forEach((slide) => { slide.style.flex = `0 0 ${slot}px`; });
            productTrack.style.transition = 'none';
            productTrack.style.transform = `translateX(${-index * slot}px)`;
        };

        const slide = (direction) => {
            if (animating || perCopy === 0) return;
            const slot = productViewport.clientWidth / visibleCount();
            if (!slot) return;
            animating = true;
            index += direction === 'next' ? 1 : -1;
            productTrack.style.transition = 'transform 600ms cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            productTrack.style.transform = `translateX(${-index * slot}px)`;
        };

        productTrack.addEventListener('transitionend', (event) => {
            if (event.target !== productTrack || event.propertyName !== 'transform') return;
            if (index >= perCopy * 2) index -= perCopy;
            if (index < perCopy) index += perCopy;
            layout();
            animating = false;
        });

        $('.product-slider-next')?.addEventListener('click', () => slide('next'));
        $('.product-slider-prev')?.addEventListener('click', () => slide('prev'));
        window.addEventListener('resize', layout);
        layout();
        window.setInterval(() => slide('next'), 3500);
    }

    /* ------------------------------------------------------------------ */
    /* Testimonials                                                        */
    /* ------------------------------------------------------------------ */
    const testimonialCards = $$('[data-testimonial]');
    if (testimonialCards.length > 0) {
        const dots = $$('[data-testimonial-dot]');
        let index = 0;
        let timer;

        const show = (nextIndex) => {
            index = (nextIndex + testimonialCards.length) % testimonialCards.length;
            const wrapper = testimonialCards[0].parentElement;
            wrapper.style.opacity = '0';
            window.setTimeout(() => {
                testimonialCards.forEach((card, i) => card.classList.toggle('hidden', i !== index));
                dots.forEach((dot, i) => {
                    dot.classList.toggle('bg-red-400', i === index);
                    dot.classList.toggle('bg-gray-400/40', i !== index);
                });
                wrapper.style.opacity = '1';
            }, 500);
        };
        const restart = () => {
            window.clearTimeout(timer);
            timer = window.setTimeout(() => show(index + 1), 4000);
        };
        dots.forEach((dot) => dot.addEventListener('click', () => { show(Number(dot.dataset.testimonialDot)); restart(); }));
        restart();
    }

    /* ------------------------------------------------------------------ */
    /* Typewriter text with highlighted phrases                            */
    /* ------------------------------------------------------------------ */
    const typewriter = $('[data-typewriter]');
    if (typewriter) {
        const text = typewriter.dataset.text || '';
        const highlightConfig = [
            ['Polypackaging Industries (Pvt) Ltd', 'text-(--secondary) font-semibold'],
            ['ISO 22000:2005', 'text-red-600 font-semibold'],
            ['social responsibility', 'text-red-600 font-semibold'],
        ];
        const ranges = [];
        highlightConfig.forEach(([phrase, className]) => {
            let start = 0;
            while (true) {
                const found = text.indexOf(phrase, start);
                if (found === -1) break;
                ranges.push({ start: found, end: found + phrase.length, className });
                start = found + phrase.length;
            }
        });

        const render = (count) => {
            typewriter.textContent = '';
            let i = 0;
            while (i < count) {
                const range = ranges.find((item) => item.start === i);
                if (range && range.end <= count) {
                    const span = document.createElement('span');
                    span.className = range.className;
                    span.textContent = text.slice(range.start, range.end);
                    typewriter.appendChild(span);
                    i = range.end;
                } else {
                    const next = ranges.find((item) => item.start > i);
                    const end = next ? Math.min(next.start, count) : count;
                    if (end > i) typewriter.appendChild(document.createTextNode(text.slice(i, end)));
                    i = end;
                }
            }
        };

        const speed = Number(typewriter.dataset.speed || 18);
        let count = 0;
        const interval = window.setInterval(() => {
            count += 1;
            render(count);
            if (count >= text.length) window.clearInterval(interval);
        }, speed);
    }

    /* ------------------------------------------------------------------ */
    /* Reveal on scroll                                                    */
    /* ------------------------------------------------------------------ */
    // Articles in editable content don't carry the attribute themselves.
    $$('main article:not([data-reveal])').forEach((element) => element.setAttribute('data-reveal', ''));

    const revealElements = $$('[data-reveal]');
    if (revealElements.length > 0) {
        const showReveal = (element) => element.classList.add('in-view');

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        showReveal(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

            revealElements.forEach((element) => {
                const rect = element.getBoundingClientRect();
                const isOnScreen = rect.top < window.innerHeight && rect.bottom > 0;
                if (isOnScreen) {
                    showReveal(element);
                } else {
                    element.classList.remove('in-view');
                }
                observer.observe(element);
            });
        } else {
            revealElements.forEach(showReveal);
        }
    }

    /* ------------------------------------------------------------------ */
    /* Branch map (Leaflet loaded only on branch detail pages)             */
    /* ------------------------------------------------------------------ */
    const mapElement = $('#branch-map');
    if (mapElement) {
        const latitude = Number(mapElement.dataset.latitude);
        const longitude = Number(mapElement.dataset.longitude);
        const initMap = () => {
            if (!window.L) return;
            const map = window.L.map(mapElement).setView([latitude, longitude], 15);
            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);
            window.L.marker([latitude, longitude], {
                icon: window.L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41],
                }),
            }).addTo(map).bindPopup('Branch Location');
        };
        if (!document.getElementById('leaflet-css')) {
            const link = document.createElement('link');
            link.id = 'leaflet-css';
            link.rel = 'stylesheet';
            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(link);
        }
        if (window.L) {
            initMap();
        } else {
            const script = document.createElement('script');
            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            script.onload = initMap;
            document.body.appendChild(script);
        }
    }

    /* ------------------------------------------------------------------ */
    /* Two-factor challenge toggle                                         */
    /* ------------------------------------------------------------------ */
    const recoveryToggle = $('#toggle-recovery');
    if (recoveryToggle) {
        recoveryToggle.addEventListener('click', () => {
            const showRecovery = recoveryToggle.dataset.showRecovery !== 'true';
            const codeSection = $('#code-section');
            const recoverySection = $('#recovery-section');
            codeSection?.classList.toggle('hidden', showRecovery);
            recoverySection?.classList.toggle('hidden', !showRecovery);
            const codeInput = codeSection?.querySelector('input');
            const recoveryInput = recoverySection?.querySelector('input');
            if (codeInput) codeInput.disabled = showRecovery;
            if (recoveryInput) recoveryInput.disabled = !showRecovery;
            recoveryToggle.dataset.showRecovery = String(showRecovery);
            recoveryToggle.textContent = showRecovery ? 'login using an authentication code' : 'login using a recovery code';
            const title = $('#layout-title');
            const description = $('#layout-description');
            if (title) title.textContent = showRecovery ? 'Recovery code' : 'Authentication code';
            if (description) {
                description.textContent = showRecovery
                    ? 'Please confirm access to your account by entering one of your emergency recovery codes.'
                    : 'Enter the authentication code provided by your authenticator application.';
            }
        });
    }

    /* ------------------------------------------------------------------ */
    /* Appearance settings                                                 */
    /* ------------------------------------------------------------------ */
    const appearanceForm = $('#appearance-form');
    if (appearanceForm) {
        const input = $('#appearance-input');
        const tabs = $$('.appearance-tab');
        const applyAppearance = (value) => {
            const dark = value === 'dark' || (value === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
            tabs.forEach((tab) => tab.classList.toggle('bg-white', tab.dataset.appearance === value));
            if (input) input.value = value;
            localStorage.setItem('appearance', value);
            appearanceForm.submit();
        };
        tabs.forEach((tab) => tab.addEventListener('click', () => applyAppearance(tab.dataset.appearance)));
    }

    /* ------------------------------------------------------------------ */
    /* Admin panel: repeaters and delete confirmation                      */
    /* ------------------------------------------------------------------ */
    $$('[data-repeater-add]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = $(button.dataset.repeaterAdd);
            const template = $(button.dataset.template);
            if (!target || !template) return;

            const index = 'new' + Date.now() + Math.floor(Math.random() * 1000);
            target.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', index));
        });
    });

    document.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-repeater-remove]');
        if (!removeButton) return;
        const row = removeButton.closest('.repeater-row');
        if (row) row.remove();
    });

    $$('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm || 'Are you sure?')) {
                event.preventDefault();
            }
        });
    });
})();
