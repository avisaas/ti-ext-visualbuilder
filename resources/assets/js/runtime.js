document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-vb-copy]');
    if (!btn) return;
    const code = btn.getAttribute('data-vb-copy') || '';
    if (!code) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(function () {
            const label = btn.querySelector('span');
            if (label) {
                const orig = label.textContent;
                label.textContent = (window.__VB_RUNTIME_I18N && window.__VB_RUNTIME_I18N.copied) || 'Copied!';
                setTimeout(function () { label.textContent = orig; }, 1600);
            }
        });
    }
});
