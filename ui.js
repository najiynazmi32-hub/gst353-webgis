const menu = document.getElementById('menuBtn');
menu.addEventListener('click', () => {
    const sidebar = document.getElementById('sidebar');
    sidebar.hidden = !sidebar.hidden;
    menu.setAttribute('aria-expanded', String(!sidebar.hidden));
    window.dispatchEvent(new Event('gisResize'));
});