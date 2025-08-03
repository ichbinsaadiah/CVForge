document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.getElementById('themeSwitch');
  const savedTheme = getCookie("theme") || getSystemPref();

  setTheme(savedTheme);

  toggle.checked = (savedTheme === "dark");

  toggle.addEventListener("change", () => {
    const newTheme = toggle.checked ? "dark" : "light";
    setTheme(newTheme);
  });
});

function setTheme(mode) {
  const body = document.getElementById('body-theme');
  if (!body) return;

  document.cookie = "theme=" + mode + "; path=/; max-age=31536000";

  if (mode === "dark") {
    body.classList.remove("light-mode");
    body.classList.add("dark-mode");
  } else {
    body.classList.remove("dark-mode");
    body.classList.add("light-mode");
  }
}

function getCookie(name) {
  const value = "; " + document.cookie;
  const parts = value.split("; " + name + "=");
  return parts.length === 2 ? parts.pop().split(";").shift() : null;
}

function getSystemPref() {
  return window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
}