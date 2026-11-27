document.querySelectorAll('[data-copy-link]').forEach((button) => {
    button.addEventListener('click', async () => {
        const label = button.querySelector('span');

        try {
            await navigator.clipboard.writeText(button.dataset.copyLink);
            label.textContent = 'Copied';
            button.setAttribute('aria-label', 'Short link copied to clipboard');
        } catch {
            label.textContent = 'Copy unavailable';
            button.setAttribute('aria-label', 'Clipboard access is unavailable');
        }
    });
});
