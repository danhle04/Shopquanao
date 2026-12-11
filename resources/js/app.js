import './bootstrap';

// Khai báo thư viện SweetAlert2 và gắn vào biến toàn cục 
import Swal from 'sweetalert2';
window.Swal = Swal;

//  Khai báo thư viện marked và gắn vào biến toàn cục
import { marked } from 'marked';
window.marked = marked;

const themeToggle = document.querySelector('[data-theme-toggle]');
const brandLogos = document.querySelectorAll('[data-logo-light][data-logo-dark]');

function applyTheme(theme) {
    const isDark = theme === 'dark';
    document.documentElement.dataset.theme = isDark ? 'dark' : 'light';

    try {
        localStorage.setItem('kinetic-roots-theme', isDark ? 'dark' : 'light');
    } catch (error) {
        // The selected theme still works for this page if storage is unavailable.
    }

    brandLogos.forEach((logo) => {
        logo.src = isDark ? logo.dataset.logoDark : logo.dataset.logoLight;
    });

    if (themeToggle) {
        const icon = themeToggle.querySelector('i');
        icon.className = isDark ? 'ti ti-sun' : 'ti ti-moon';
        themeToggle.setAttribute('aria-label', isDark ? 'Bật chế độ sáng' : 'Bật chế độ tối');
        themeToggle.setAttribute('title', isDark ? 'Bật chế độ sáng' : 'Bật chế độ tối');
        themeToggle.setAttribute('aria-pressed', String(isDark));
    }
}

if (themeToggle) {
    applyTheme(document.documentElement.dataset.theme || 'light');
    themeToggle.addEventListener('click', () => {
        applyTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
    });
}
