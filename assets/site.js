'use strict';

const nav = document.querySelector('.primary-nav');
const toggle = document.querySelector('.nav-toggle');
const navLayout = document.querySelector('.nav-inner');
const narrowScreen = window.matchMedia('(max-width: 900px)');

function closeSubmenus(exceptItem = null) {
    nav.querySelectorAll('.nav-item.is-open').forEach(item => {
        if (item === exceptItem) return;
        item.classList.remove('is-open');
        item.querySelector('.submenu-toggle')?.setAttribute('aria-expanded', 'false');
    });
}

function setMenu(open) {
    nav.hidden = narrowScreen.matches && !open;
    toggle.setAttribute('aria-expanded', String(narrowScreen.matches && open));
    toggle.querySelector('.sr-only').textContent = open ? 'Close menu' : 'Open menu';
    if (!open) closeSubmenus();
}

navLayout.classList.add('enhanced');
toggle.hidden = false;
setMenu(false);
narrowScreen.addEventListener('change', () => setMenu(false));
toggle.addEventListener('click', () => setMenu(nav.hidden));

nav.addEventListener('click', event => {
    const subToggle = event.target.closest('.submenu-toggle');
    if (subToggle) {
        event.preventDefault();
        const item = subToggle.closest('.nav-item');
        const willOpen = !item.classList.contains('is-open');
        closeSubmenus(willOpen ? item : null);
        item.classList.toggle('is-open', willOpen);
        subToggle.setAttribute('aria-expanded', String(willOpen));
        return;
    }
    if (event.target.closest('a')) {
        setMenu(false);
        closeSubmenus();
    }
});

document.addEventListener('click', event => {
    if (!event.target.closest('.primary-nav')) {
        closeSubmenus();
    }
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        if (nav.querySelector('.nav-item.is-open')) {
            const openToggle = nav.querySelector('.nav-item.is-open .submenu-toggle');
            closeSubmenus();
            openToggle?.focus();
            return;
        }
        if (toggle.getAttribute('aria-expanded') === 'true') {
            setMenu(false);
            toggle.focus();
        }
    }
});

const filters = document.querySelector('.centre-filters');
if (filters) {
    const centreCards = document.querySelectorAll('[data-centre]');
    filters.hidden = false;
    filters.addEventListener('click', event => {
        const choice = event.target.closest('button[data-filter]');
        if (!choice) return;
        for (const button of filters.querySelectorAll('button')) {
            button.setAttribute('aria-pressed', String(button === choice));
        }
        for (const card of centreCards) {
            card.hidden = choice.dataset.filter !== 'all' && choice.dataset.filter !== card.dataset.centre;
        }
        document.querySelector('#filter-status').textContent = `Showing ${choice.textContent.trim()}.`;
    });
}

document.querySelector('.form-message[tabindex]')?.focus({ preventScroll: true });

const gallery = document.querySelector('[data-gallery]');
if (gallery) {
    const track = gallery.querySelector('.photo-track');
    const controls = gallery.querySelector('.gallery-controls');
    const previous = gallery.querySelector('.gallery-prev');
    const next = gallery.querySelector('.gallery-next');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const updateControls = () => {
        const end = track.scrollWidth - track.clientWidth;
        controls.hidden = end <= 1;
        previous.disabled = track.scrollLeft <= 1;
        next.disabled = track.scrollLeft >= end - 1;
    };
    const move = direction => {
        const [first, second] = track.children;
        const distance = second.offsetLeft - first.offsetLeft;
        track.scrollBy({ left: direction * distance, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
    };
    previous.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    track.addEventListener('scroll', updateControls, { passive: true });
    new ResizeObserver(updateControls).observe(track);
    updateControls();
}

const journeyTabs = document.querySelectorAll('[data-journey-tab]');
if (journeyTabs.length) {
    const panels = document.querySelectorAll('[data-journey-panel]');
    journeyTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.journeyTab;
            journeyTabs.forEach(t => t.setAttribute('aria-selected', String(t === tab)));
            panels.forEach(p => {
                p.hidden = p.dataset.journeyPanel !== target;
            });
        });
    });
}

document.querySelectorAll('[data-banner-slider]').forEach(slider => {
    const track = slider.querySelector('.banner-slider-track');
    const slides = slider.querySelectorAll('.banner-slide');
    const dots = slider.querySelectorAll('.banner-dot');
    const prevBtn = slider.querySelector('.banner-slider-prev');
    const nextBtn = slider.querySelector('.banner-slider-next');
    if (!track || slides.length < 2) return;

    const mobileMq = window.matchMedia('(max-width: 740px)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeIndex = 0;
    let timer = null;

    const updateDots = index => {
        activeIndex = index;
        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === index);
            dot.setAttribute('aria-selected', String(i === index));
        });
    };

    const goTo = index => {
        const targetIndex = (index + slides.length) % slides.length;
        const width = track.clientWidth;
        if (width > 0) {
            track.scrollTo({
                left: targetIndex * width,
                behavior: reducedMotion.matches ? 'instant' : 'smooth',
            });
        }
        updateDots(targetIndex);
    };

    const stopAuto = () => {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    };

    const startAuto = () => {
        stopAuto();
        if (!mobileMq.matches || reducedMotion.matches) return;
        timer = setInterval(() => goTo(activeIndex + 1), 4500);
    };

    prevBtn?.addEventListener('click', () => { stopAuto(); goTo(activeIndex - 1); startAuto(); });
    nextBtn?.addEventListener('click', () => { stopAuto(); goTo(activeIndex + 1); startAuto(); });
    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => { stopAuto(); goTo(i); startAuto(); });
    });

    track.addEventListener('scroll', () => {
        const width = track.clientWidth;
        if (width > 0) {
            const idx = Math.round(track.scrollLeft / width);
            if (idx !== activeIndex && idx >= 0 && idx < slides.length) {
                updateDots(idx);
            }
        }
    }, { passive: true });

    slider.addEventListener('touchstart', stopAuto, { passive: true });
    slider.addEventListener('touchend', startAuto, { passive: true });
    mobileMq.addEventListener('change', startAuto);
    startAuto();
});

// Conversion tracking hooks for GA4 / GTM (active when gtag or dataLayer is configured)
function trackConversion(eventName, params) {
    if (typeof window.gtag === 'function') {
        window.gtag('event', eventName, params);
    } else if (Array.isArray(window.dataLayer)) {
        window.dataLayer.push({ event: eventName, ...params });
    }
}

document.addEventListener('click', event => {
    const phoneLink = event.target.closest('a[href^="tel:"]');
    if (phoneLink) {
        const label = phoneLink.textContent.includes('50783') ? 'rohtak' : 'delhi';
        trackConversion('phone_call_click', { centre: label });
        return;
    }
    const waLink = event.target.closest('a[href*="wa.me"], a[href*="whatsapp.com"]');
    if (waLink) {
        trackConversion('whatsapp_click', { location: 'site_link' });
        return;
    }
    const mapLink = event.target.closest('a[rel="external"][href*="maps"]');
    if (mapLink) {
        trackConversion('directions_click', { destination: mapLink.textContent.trim() });
    }
});

// Track only confirmed booking redirect (?booking=received) — never failed submissions or PII
if (new URLSearchParams(window.location.search).get('booking') === 'received' && document.querySelector('.form-message.success')) {
    trackConversion('booking_request_confirmed', { status: 'received' });
}

// Launch WhatsApp enquiry when booking form is submitted with valid details
document.querySelectorAll('form.hero-booking-form, form#consultation-form').forEach(form => {
    form.addEventListener('submit', () => {
        if (!form.checkValidity()) return;
        const centreSelect = form.querySelector('[name="centre"]');
        const opt = centreSelect?.selectedOptions?.[0];
        const waPhone = opt?.dataset?.wa || '';
        const rawMobile = (form.querySelector('[name="mobile"]')?.value || '').replace(/[\s().-]+/g, '');
        const mobileMatch = rawMobile.match(/^(?:\+?91|0)?([6-9][0-9]{9})$/);
        const name = (form.querySelector('[name="name"]')?.value || '').trim();
        if (!waPhone || !mobileMatch || name.length < 2) return;

        const treatmentSelect = form.querySelector('[name="treatment"]');
        const treatmentLabel = treatmentSelect?.tagName === 'SELECT'
            ? (treatmentSelect.selectedOptions?.[0]?.textContent?.trim() || 'Initial consultation')
            : 'Initial consultation';
        const dateVal = form.querySelector('[name="date"]')?.value || '';
        const msg = [
            'Hello Jeevan Pluro Fertility & IVF,',
            'I would like to book a consultation.',
            '',
            `Centre: ${opt.textContent.trim()}`,
            `Treatment: ${treatmentLabel}`,
            `Name: ${name}`,
            `Mobile: +91 ${mobileMatch[1]}`,
            dateVal ? `Preferred Date: ${dateVal}` : '',
        ].filter(Boolean).join('\n');

        window.open(`https://wa.me/${waPhone}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
    });
});
