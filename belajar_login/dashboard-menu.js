const menuToggle = document.getElementById('menuToggle');
const dashboardMenu = document.getElementById('dashboardMenu');

function closeDashboardMenu() {
  dashboardMenu.hidden = true;
  menuToggle.setAttribute('aria-expanded', 'false');
}

menuToggle.addEventListener('click', () => {
  const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
  dashboardMenu.hidden = isOpen;
  menuToggle.setAttribute('aria-expanded', String(!isOpen));
});

document.addEventListener('click', event => {
  if (!menuToggle.contains(event.target) && !dashboardMenu.contains(event.target)) {
    closeDashboardMenu();
  }
});

document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && !dashboardMenu.hidden) {
    closeDashboardMenu();
    menuToggle.focus();
  }
});

dashboardMenu.querySelectorAll('a').forEach(item => {
  item.addEventListener('click', closeDashboardMenu);
});
