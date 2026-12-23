const menu = document.getElementById('mobile-menu');
const toggle = document.getElementById('mobile-menu-toggle');

if (menu && toggle) {
    toggle.addEventListener('click', () => menu.showModal());
    menu.querySelector('[data-close-menu]').addEventListener('click', () => menu.close());

    menu.addEventListener('click', (event) => {
        const { left, right, top, bottom } = menu.getBoundingClientRect();
        if (event.target === menu &&
            (event.clientX < left || event.clientX > right || event.clientY < top || event.clientY > bottom)) {
            menu.close();
        }
    });
}
