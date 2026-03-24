document.addEventListener("DOMContentLoaded", () => {
  const themeToggle = document.getElementById("themeToggle");
  const body = document.body;

  const savedTheme = localStorage.getItem("siteTheme") || null;

  // pokud server-side nastaví admin tmavý režim, respektuj ho a synchronizuj toggle
  if (body.classList.contains('dark-theme')) {
    if (themeToggle) themeToggle.checked = true;
    localStorage.setItem("siteTheme", "dark");
  } else if (savedTheme === "dark") {
    body.classList.add("dark-theme");
    if (themeToggle) themeToggle.checked = true;
  }

  if (themeToggle) {
    themeToggle.addEventListener("change", () => {
      if (themeToggle.checked) {
        body.classList.add("dark-theme");
        localStorage.setItem("siteTheme", "dark");
      } else {
        body.classList.remove("dark-theme");
        localStorage.setItem("siteTheme", "light");
      }
    });
  }
});
