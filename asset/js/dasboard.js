function showPage(pageId) {
  const pages = document.querySelectorAll(".page-content");
  pages.forEach((page) => page.classList.add("hidden"));
  const navItems = document.querySelectorAll(".nav-item");
  navItems.forEach((item) => item.classList.remove("active"));

  const targetPage = document.getElementById(pageId + "-page");
  if (targetPage) {
    targetPage.classList.remove("hidden");
    targetPage.classList.add("glow");
    setTimeout(() => targetPage.classList.remove("glow"), 1000);
  }

  event.target.classList.add("active");

  const titles = {
    users: "Users Dashboard",
    articles: "Articles Management",
    analyze: "Analytics & Reports",
  };
  document.getElementById("page-title").textContent =
    titles[pageId] || "Dashboard";

  if (targetPage) {
    targetPage.style.animation = "none";
    setTimeout(() => {
      targetPage.style.animation = "fadeInUp 0.6s ease forwards";
    }, 10);
  }
}


// alert showing
setTimeout(() => {
  const alerts = document.querySelectorAll(".alert");
  alerts.forEach((alert) => (alert.style.display = "none"));
}, 3000);
