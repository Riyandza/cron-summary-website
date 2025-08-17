// Sidebar Toggle
const toggleButton = document.querySelector('.toggle-button'); // Add a toggle button element
const sidebar = document.querySelector('.sidebar');
const content = document.querySelector('.content');

toggleButton.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    content.classList.toggle('active');
});

// User Dropdown
const userDropdown = document.getElementById('userDropdown');
userDropdown.addEventListener('click', (event) => {
    event.stopPropagation();
    userDropdown.classList.toggle('active');
});

// Close Dropdown on Outside Click
document.addEventListener('click', (event) => {
    if (!userDropdown.contains(event.target)) {
        userDropdown.classList.remove('active');
    }
});