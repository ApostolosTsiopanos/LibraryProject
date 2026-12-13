const userMenu = document.querySelector('.user-menu');

// The menu only appears when the user is logged in
if (userMenu) {
    const button = userMenu.querySelector('.user-menu-button');
    const panel = userMenu.querySelector('.user-menu-panel');

    const setOpen = (open) => {
        panel.hidden = !open;
        button.setAttribute('aria-expanded', open);
    }

    button.addEventListener('click', () => setOpen(panel.hidden));

    document.addEventListener('pointerdown', (event) => {
        if (!userMenu.contains(event.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) {
            setOpen(false);
            button.focus();
        }
    });
}