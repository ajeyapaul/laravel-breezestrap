import './bootstrap';

import 'bootstrap/dist/css/bootstrap.min.css';
import { Tooltip } from 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const loader = document.getElementById('page-loader');

    // Initialize Bootstrap tooltips
    document
        .querySelectorAll('[data-bs-toggle="tooltip"]')
        .forEach(el => new Tooltip(el));

    // Show loader on navigation (same tab)
    document.addEventListener('click', event => {
        const link = event.target.closest('a');

        if (
            link &&
            !link.hasAttribute('target') &&
            !link.hasAttribute('download') &&
            link.href &&
            link.href.startsWith(window.location.origin) // Only for internal links
        ) {
            loader?.classList.remove('hidden');
        }
    });

    // Show loader on form submit
    document.addEventListener('submit', event => {
        if (event.target.tagName === 'FORM') {
            loader?.classList.remove('hidden');
        }
    });
});

// Hide loader when page fully loaded
window.addEventListener('load', () => {
    const loader = document.getElementById('page-loader');
    if (loader) {
        loader.classList.add('hidden');
    }
});