// Progressive enhancement: the GET form remains usable without JavaScript.
const form = document.querySelector('[data-account-filters]');
const results = document.querySelector('[data-account-results]');
const feedback = document.querySelector('[data-filter-feedback]');

if (form && results && feedback) {
    let timer;
    let pending;
    let revision = 0;

    function refresh(delay = 0) {
        clearTimeout(timer);
        pending?.abort();
        const current = ++revision;
        const url = new URL(form.action);
        for (const [key, value] of new FormData(form)) {
            if (value.trim()) url.searchParams.set(key, value.trim());
        }
        results.setAttribute('aria-busy', 'true');
        feedback.textContent = 'Filtering results…';
        timer = setTimeout(async () => {
            pending = new AbortController();
            try {
                const response = await fetch(url, { signal: pending.signal, headers: { Accept: 'text/html' } });
                if (!response.ok || response.redirected) throw new Error('Filter request failed');
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const next = page.querySelector('[data-account-results]');
                if (!next) throw new Error('Missing filter results');
                if (current !== revision) return;
                results.replaceChildren(...next.childNodes);
                history.replaceState(history.state, '', url);
                feedback.textContent = 'Results updated.';
            } catch (error) {
                if (current === revision && error.name !== 'AbortError') {
                    feedback.textContent = 'Could not update results. Use Filter to retry.';
                }
            } finally {
                if (current === revision) results.removeAttribute('aria-busy');
            }
        }, delay);
    }

    form.elements.q.addEventListener('input', () => refresh(250));
    form.elements.role?.addEventListener('change', () => refresh());
    form.elements.status?.addEventListener('change', () => refresh());
    form.elements.transmission?.addEventListener('change', () => refresh());
    form.elements.action?.addEventListener('change', () => refresh());
    // Keep Filter and Clear as ordinary navigation fallbacks.
}
