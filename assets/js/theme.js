document.addEventListener("DOMContentLoaded", () => {
  const themeToggle = document.getElementById("themeToggle");
  const sidebarToggle = document.getElementById("sidebarToggle");
  const body = document.body;

  // === Load tema dari localStorage ===
  const savedTheme = localStorage.getItem("theme");
  if (savedTheme === "dark") {
    body.classList.add("dark-mode");
    themeToggle.innerHTML = '<i class="bi bi-sun-fill"></i> Light';
  } else {
    body.classList.remove("dark-mode");
    themeToggle.innerHTML = '<i class="bi bi-moon-fill"></i> Dark';
  }

  // === Toggle Tema (Dark / Light) ===
  themeToggle.addEventListener("click", () => {
    body.classList.toggle("dark-mode");

    const isDark = body.classList.contains("dark-mode");
    themeToggle.innerHTML = isDark
      ? '<i class="bi bi-sun-fill"></i> Light'
      : '<i class="bi bi-moon-fill"></i> Dark';

    localStorage.setItem("theme", isDark ? "dark" : "light");
  });

  // === Toggle Sidebar ===
  sidebarToggle.addEventListener("click", () => {
    body.classList.toggle("collapsed");
  });
});
