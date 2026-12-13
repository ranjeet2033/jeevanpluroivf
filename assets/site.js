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
