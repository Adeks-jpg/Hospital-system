// Simple welcome alert
console.log("ProvoHeal System Loaded");

// Confirm before logout
function confirmLogout() {
    return confirm("Are you sure you want to logout?");
}

// Highlight active menu
let links = document.querySelectorAll(".sidebar a");

links.forEach(link => {
    if (link.href === window.location.href) {
        link.style.background = "#1abc9c";
    }
});