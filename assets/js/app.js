document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('menuToggle');
    if (toggle && sidebar) toggle.addEventListener('click', () => sidebar.classList.toggle('show'));
    document.addEventListener('click', event => {
        if (sidebar && sidebar.classList.contains('show') && !sidebar.contains(event.target) && !toggle?.contains(event.target)) sidebar.classList.remove('show');
    });
    document.querySelectorAll('[data-confirm]').forEach(button => {
        button.addEventListener('click', event => {
            if (!confirm(button.dataset.confirm || 'Yakin ingin melanjutkan?')) event.preventDefault();
        });
    });
});
