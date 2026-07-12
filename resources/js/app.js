import 'preline';

import Toastify from 'toastify-js';
import 'toastify-js/src/toastify.css';

import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import listPlugin from '@fullcalendar/list';
import interactionPlugin from '@fullcalendar/interaction';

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

window.initPublicCalendar = initPublicCalendar;

document.addEventListener('livewire:init', () => {
    Livewire.on('toast', (event) => {
        const { message, type = 'success' } = event[0] || event;

        const colors = {
            success: { bg: '#059669', text: '#ffffff' },
            error: { bg: '#dc2626', text: '#ffffff' },
            warning: { bg: '#d97706', text: '#ffffff' },
            info: { bg: '#0f766e', text: '#ffffff' },
        };

        const style = colors[type] || colors.success;

        Toastify({
            text: message,
            duration: 4000,
            gravity: 'top',
            position: 'right',
            style: {
                background: style.bg,
                color: style.text,
                borderRadius: '12px',
                padding: '12px 20px',
                boxShadow: '0 10px 15px -3px rgb(0 0 0 / 0.1)',
            },
            close: true,
        }).showToast();
    });
});

window.addEventListener('DOMContentLoaded', () => {
    // Any global admin init
});

// Also re-expose on Livewire navigation if needed
document.addEventListener('livewire:navigated', () => {
    if (typeof window.initPublicCalendar === 'undefined') {
        window.initPublicCalendar = initPublicCalendar;
    }
});
