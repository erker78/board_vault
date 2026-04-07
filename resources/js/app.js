import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const prefetchedUrls = new Set();

const shouldPrefetch = (url) => {
    if (!url) {
        return false;
    }

    const target = new URL(url, window.location.origin);

    if (target.origin !== window.location.origin) {
        return false;
    }

    if (target.pathname === window.location.pathname && target.search === window.location.search) {
        return false;
    }

    return !prefetchedUrls.has(target.href);
};

const addPrefetchLink = (url) => {
    if (!shouldPrefetch(url)) {
        return;
    }

    const target = new URL(url, window.location.origin);
    const link = document.createElement('link');
    link.rel = 'prefetch';
    link.as = 'document';
    link.href = target.href;

    document.head.appendChild(link);
    prefetchedUrls.add(target.href);
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('a[href]').forEach((anchor) => {
        const url = anchor.getAttribute('href');

        anchor.addEventListener('mouseenter', () => addPrefetchLink(url), { passive: true });
        anchor.addEventListener('focus', () => addPrefetchLink(url), { passive: true });
        anchor.addEventListener('touchstart', () => addPrefetchLink(url), { passive: true, once: true });
    });

    [
        '/dashboard',
        '/boards',
        '/inventory-transactions',
        '/materials',
        '/locations',
    ].forEach((path) => addPrefetchLink(path));
});
