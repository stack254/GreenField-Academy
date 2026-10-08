const toggle = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#navigation');
if (toggle && navigation) {
    toggle.hidden = false;
    document.documentElement.classList.add('navigation-enhanced');
    const close = (focus = false) => { toggle.setAttribute('aria-expanded', 'false'); if (focus) toggle.focus(); };
    toggle.addEventListener('click', () => toggle.setAttribute('aria-expanded', String(toggle.getAttribute('aria-expanded') !== 'true')));
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') close(true); });
    document.addEventListener('click', event => { if (!event.target.closest('.header-inner')) close(); });
    navigation.addEventListener('click', event => { if (event.target.closest('a')) close(); });
    window.matchMedia('(max-width: 1100px)').addEventListener('change', () => close());
}
document.querySelector('[data-error-summary]')?.focus();
document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => {
    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
}));
