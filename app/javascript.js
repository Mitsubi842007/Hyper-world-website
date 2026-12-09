// Find the menu button and sidebar in the HTML.
const menuButton = document.querySelector("#btn");
const sidebar = document.querySelector(".sidebar");

// Run this code when the menu button is clicked.
menuButton.onclick = function () {
    // Add or remove "active", just like in your old code.
    sidebar.classList.toggle("active");

    // Tell screen readers if the menu is open or closed.
    if (sidebar.classList.contains("active")) {
        menuButton.setAttribute("aria-expanded", "false");
    } else {
        menuButton.setAttribute("aria-expanded", "true");
    }
};

