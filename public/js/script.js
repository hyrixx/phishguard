const root = document.documentElement;
const toggle = document.getElementById('theme-toggle');
const theme_icon = document.getElementById('theme-icon');

document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'dark');

function setLabel() {
    theme_icon.setAttribute('alt', `Switch to ${root.getAttribute('data-bs-theme')} mode`)
    theme_icon.src = root.getAttribute('data-bs-theme') === 'dark' ? window.moon : window.sun;
}

toggle.addEventListener('click', () => {
    const toggle = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', toggle);
    localStorage.setItem('theme', toggle);
    setLabel();
});

setLabel();
