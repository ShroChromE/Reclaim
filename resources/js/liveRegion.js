// Swaps only the table area (the element marked data-live-region) when a tab or a
// pagination link is clicked, so the page doesn't reload and jump back to the top.
// If anything goes wrong it falls back to a normal page load.
const REGION = '[data-live-region]';

async function swapRegion(url, pushHistory = true) {
    const region = document.querySelector(REGION);

    if (!region) {
        window.location.assign(url);
        return;
    }

    region.classList.add('opacity-60', 'pointer-events-none');

    try {
        const response = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });

        if (!response.ok) {
            throw new Error(`Request failed: ${response.status}`);
        }

        const html = await response.text();
        const fresh = new DOMParser()
            .parseFromString(html, 'text/html')
            .querySelector(REGION);

        if (!fresh) {
            throw new Error('Region not found in the response');
        }

        region.innerHTML = fresh.innerHTML;

        if (pushHistory) {
            history.pushState({}, '', url);
        }
    } catch (error) {
        window.location.assign(url);
    } finally {
        region.classList.remove('opacity-60', 'pointer-events-none');
    }
}

document.addEventListener('click', (event) => {
    const link = event.target.closest('a');

    // Only links inside the live region
    if (!link || !link.closest(REGION)) {
        return;
    }

    // Let the browser handle new-tab clicks, downloads and other sites
    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }

    if (link.target === '_blank' || link.hasAttribute('download') || link.origin !== window.location.origin) {
        return;
    }

    // Only links to this same page (tabs, pagination). "Detail", "Edit", etc. go to other pages.
    if (link.pathname !== window.location.pathname) {
        return;
    }

    event.preventDefault();
    swapRegion(link.href);
});

// Back/forward buttons
window.addEventListener('popstate', () => {
    if (document.querySelector(REGION)) {
        swapRegion(window.location.href, false);
    }
});
