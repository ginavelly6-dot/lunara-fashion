const menuSearch = document.querySelector('#menuSearch');
const navItems = [...document.querySelectorAll('[data-nav-item]')];
const notificationToggle = document.querySelector('#notificationToggle');
const notificationPopover = document.querySelector('#notificationPopover');
const sidebar = document.querySelector('#sidebar');
const sidebarScrim = document.querySelector('#sidebarScrim');

const today = new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
}).format(new Date());

const todayDate = document.querySelector('#todayDate');
const dateChip = document.querySelector('#dateChip');
const currentYear = document.querySelector('#currentYear');

if (todayDate) todayDate.textContent = today;
if (dateChip) dateChip.textContent = today;
if (currentYear) currentYear.textContent = new Date().getFullYear();

menuSearch.addEventListener('input', () => {
    const query = menuSearch.value.trim().toLocaleLowerCase('id-ID');

    navItems.forEach((item) => {
        item.hidden = !item.textContent.toLocaleLowerCase('id-ID').includes(query);
    });
});

notificationToggle.addEventListener('click', () => {
    const isOpen = !notificationPopover.hidden;
    notificationPopover.hidden = isOpen;
    notificationToggle.setAttribute('aria-expanded', String(!isOpen));
});

function closeSidebar() {
    document.body.classList.remove('sidebar-open');
}

document.querySelector('#menuToggle').addEventListener('click', () => {
    document.body.classList.add('sidebar-open');
});

sidebarScrim.addEventListener('click', closeSidebar);
sidebar.addEventListener('click', (event) => {
    if (event.target.closest('a')) closeSidebar();
});

document.addEventListener('keydown', (event) => {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        menuSearch.focus();
    }

    if (event.key === 'Escape') {
        notificationPopover.hidden = true;
        notificationToggle.setAttribute('aria-expanded', 'false');
        closeSidebar();
    }
});
