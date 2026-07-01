// Dark Mode Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    const html = document.documentElement;

    // Load saved theme preference
    const savedTheme = localStorage.getItem('theme') || 'light';
    setTheme(savedTheme);

    // Toggle dark mode on button click
    if(darkModeToggle) {
        darkModeToggle.addEventListener('click', function() {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
            localStorage.setItem('theme', newTheme);
            updateToggleButton(newTheme);
        });
    }

    // Update toggle button appearance
    function updateToggleButton(theme) {
        if(darkModeToggle) {
            if(theme === 'dark') {
                darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
                darkModeToggle.title = 'Switch to Light Mode';
            } else {
                darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
                darkModeToggle.title = 'Switch to Dark Mode';
            }
        }
    }

    // Apply theme
    function setTheme(theme) {
        html.setAttribute('data-theme', theme);
        updateToggleButton(theme);
    }

    // Respect system preference if no saved theme
    if(!localStorage.getItem('theme')) {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if(prefersDark) {
            setTheme('dark');
            localStorage.setItem('theme', 'dark');
        }
    }
});