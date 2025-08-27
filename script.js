const toggleBtn = document.getElementById("themeToggle");
const body = document.body;
const navbar = document.getElementById("mainNavbar");

function applyTheme(theme) {
  body.setAttribute("data-theme", theme);

  if (theme === "dark") {
    if (toggleBtn) toggleBtn.textContent = "🌙";
    if (navbar) {
      navbar.classList.remove("navbar-light", "bg-light");
      navbar.classList.add("navbar-dark", "bg-dark");
    }
  } else {
    if (toggleBtn) toggleBtn.textContent = "🌞";
    if (navbar) {
      navbar.classList.remove("navbar-dark", "bg-dark");
      navbar.classList.add("navbar-light", "bg-light");
    }
  }

  localStorage.setItem("theme", theme);
}

if (toggleBtn) {
  toggleBtn.addEventListener("click", () => {
    const currentTheme = body.getAttribute("data-theme");
    const newTheme = currentTheme === "light" ? "dark" : "light";
    applyTheme(newTheme);
  });
}

// Load saved theme on page load
document.addEventListener("DOMContentLoaded", () => {
  const savedTheme = localStorage.getItem("theme") || "light";
  applyTheme(savedTheme);
});
