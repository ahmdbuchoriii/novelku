const mobileMenuButton = document.querySelector('#mobile-menu-button');
const mainMenu = document.querySelector('#main-menu');

mobileMenuButton?.addEventListener('click', () => {
    if (!mainMenu) {
        return;
    }

    const isOpen = mainMenu.classList.contains('hidden');
    mainMenu.classList.toggle('hidden');
    mobileMenuButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
});
