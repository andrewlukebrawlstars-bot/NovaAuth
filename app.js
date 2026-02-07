const $ = (sel) => document.querySelector(sel);

const toastEl = $("#toast");
let toastTimer = null;

function toast(msg) {
  clearTimeout(toastTimer);
  toastEl.textContent = msg;
  toastEl.classList.add("show");
  toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2400);
}

function setActive(tab) {
  const loginTab = $("#loginTab");
  const registerTab = $("#registerTab");
  const loginForm = $("#loginForm");
  const registerForm = $("#registerForm");

  const loginActive = tab === "login";
  loginTab?.classList.toggle("active", loginActive);
  registerTab?.classList.toggle("active", !loginActive);

  loginTab?.setAttribute("aria-selected", String(loginActive));
  registerTab?.setAttribute("aria-selected", String(!loginActive));

  loginForm?.classList.toggle("active", loginActive);
  registerForm?.classList.toggle("active", !loginActive);
}

// Tabs
$("#loginTab")?.addEventListener("click", () => setActive("login"));
$("#registerTab")?.addEventListener("click", () => setActive("register"));
$("#toRegister")?.addEventListener("click", (e) => { e.preventDefault(); setActive("register"); });
$("#toLogin")?.addEventListener("click", (e) => { e.preventDefault(); setActive("login"); });

// Peek password
document.querySelectorAll("[data-peek]").forEach((btn) => {
  btn.addEventListener("click", () => {
    const id = btn.getAttribute("data-peek");
    const input = document.getElementById(id);
    if (!input) return;
    const isPass = input.type === "password";
    input.type = isPass ? "text" : "password";
    btn.textContent = isPass ? "🙈" : "👁";
  });
});

// Theme toggle
const themeBtn = $("#themeBtn");
const themeIcon = $("#themeIcon");

function applyTheme(theme) {
  document.documentElement.setAttribute("data-theme", theme);
  localStorage.setItem("theme", theme);
  if (themeIcon) themeIcon.textContent = theme === "light" ? "☼" : "☾";
}
const savedTheme = localStorage.getItem("theme");
if (savedTheme === "light" || savedTheme === "dark") applyTheme(savedTheme);

themeBtn?.addEventListener("click", () => {
  const cur = document.documentElement.getAttribute("data-theme") || "dark";
  applyTheme(cur === "dark" ? "light" : "dark");
});

// Optional: flash -> toast
if (window.__FLASH__ && window.__FLASH__.msg) {
  toast(window.__FLASH__.msg);
}

// Small links
$("#helpLink")?.addEventListener("click", (e) => {
  e.preventDefault();
  toast("Rulează cu XAMPP/WAMP/Laragon sau php -S localhost:8000");
});


