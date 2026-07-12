import 'preline';

import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import listPlugin from '@fullcalendar/list';
import interactionPlugin from '@fullcalendar/interaction';

const HOVER_OPEN_DELAY = 60;
const HOVER_CLOSE_DELAY = 180;

/**
 * Initialize a FullCalendar instance with the public emerald theme.
 *
 * @param {string} elementId
 * @param {Array} events
 * @returns {Calendar|null}
 */
export function initPublicCalendar(elementId, events = []) {
    const element = document.getElementById(elementId);

    if (!element) {
        return null;
    }

    const calendar = new Calendar(element, {
        plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listMonth',
        },
        locale: 'id',
        height: 'auto',
        events,
        eventColor: '#10b981',
        eventTextColor: '#ffffff',
        dayMaxEvents: true,
        navLinks: true,
        nowIndicator: true,
    });

    calendar.render();

    return calendar;
}

/**
 * Keep navbar dropdowns open when moving the cursor from trigger to menu.
 */
function initNavbarHoverDropdowns() {
    document.querySelectorAll('[data-public-navbar-dropdown]').forEach((dropdown) => {
        if (dropdown.dataset.dropdownInitialized === 'true') {
            return;
        }

        const menu = dropdown.querySelector('[data-public-navbar-dropdown-menu]');
        const toggle = dropdown.querySelector('[data-public-navbar-dropdown-toggle]');

        if (!menu || !toggle) {
            return;
        }

        let openTimeout = null;
        let closeTimeout = null;

        const openDropdown = () => {
            clearTimeout(closeTimeout);
            closeTimeout = null;
            dropdown.dataset.dropdownOpen = 'true';
            menu.classList.remove('invisible', 'opacity-0');
            menu.classList.add('visible', 'opacity-100');
            toggle.setAttribute('aria-expanded', 'true');
        };

        const closeDropdown = () => {
            clearTimeout(openTimeout);
            openTimeout = null;
            dropdown.dataset.dropdownOpen = 'false';
            menu.classList.remove('visible', 'opacity-100');
            menu.classList.add('invisible', 'opacity-0');
            toggle.setAttribute('aria-expanded', 'false');
        };

        const scheduleOpen = () => {
            clearTimeout(closeTimeout);
            closeTimeout = null;
            openTimeout = setTimeout(openDropdown, HOVER_OPEN_DELAY);
        };

        const scheduleClose = () => {
            clearTimeout(openTimeout);
            openTimeout = null;
            closeTimeout = setTimeout(closeDropdown, HOVER_CLOSE_DELAY);
        };

        dropdown.addEventListener('mouseenter', scheduleOpen);
        dropdown.addEventListener('mouseleave', scheduleClose);
        menu.addEventListener('mouseenter', () => {
            clearTimeout(closeTimeout);
            closeTimeout = null;
        });
        menu.addEventListener('mouseleave', scheduleClose);

        dropdown.dataset.dropdownInitialized = 'true';
    });
}

/**
 * Initialize Preline carousels on the page.
 */
function initCarousels() {
    if (typeof window.HSCarousel !== 'undefined') {
        window.HSCarousel.autoInit();
    }
}

/**
 * Initialize gallery lightbox overlays via Preline HSOverlay.
 */
function initGalleryLightbox() {
    document.querySelectorAll('[data-public-gallery-lightbox]').forEach((trigger) => {
        if (trigger.dataset.lightboxInitialized === 'true') {
            return;
        }

        trigger.addEventListener('click', (event) => {
            const targetSelector = trigger.getAttribute('data-hs-overlay');

            if (!targetSelector) {
                return;
            }

            event.preventDefault();

            if (typeof window.HSOverlay !== 'undefined') {
                window.HSOverlay.open(targetSelector);
            }
        });

        trigger.dataset.lightboxInitialized = 'true';
    });
}

/**
 * Re-initialize all public interactive components.
 */
function initPublicComponents() {
    initNavbarHoverDropdowns();
    initCarousels();
    initGalleryLightbox();

    if (window.HSStaticMethods?.autoInit) {
        window.HSStaticMethods.autoInit(['carousel', 'overlay', 'select']);
    }

    reinitAdvancedSelects();
}

/**
 * Force re-initialization of Preline Advanced Selects (data-hs-select).
 * Useful after Livewire updates that change select options or values.
 */
function reinitAdvancedSelects() {
    if (typeof window.HSSelect === 'undefined' && typeof window.HSStaticMethods === 'undefined') return;

    // Destroy old instances if method exists, then auto init again
    document.querySelectorAll('[data-hs-select]').forEach((el) => {
        try {
            const instance = window.HSSelect?.getInstance?.(el);
            if (instance && typeof instance.destroy === 'function') {
                instance.destroy();
            }
        } catch (e) {}
    });

    if (window.HSStaticMethods?.autoInit) {
        window.HSStaticMethods.autoInit(['select']);
    }
}

document.addEventListener('DOMContentLoaded', initPublicComponents);

document.addEventListener('livewire:navigated', () => {
    if (window.HSStaticMethods?.autoInit) {
        window.HSStaticMethods.autoInit();
    }

    initPublicComponents();
    reinitAdvancedSelects();
});

// Also re-init advanced selects after Livewire morph updates (value/options change)
document.addEventListener('livewire:updated', () => {
    reinitAdvancedSelects();
});

window.initPublicCalendar = initPublicCalendar;