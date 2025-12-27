document.addEventListener("DOMContentLoaded", () => {
  const btn = document.getElementById("userBtn");
  const panel = document.getElementById("userPanel");
  const closeBtn = document.getElementById("closePanel");

  if (!btn || !panel) return;

  const open = () => panel.classList.remove("hidden");
  const close = () => panel.classList.add("hidden");

  btn.addEventListener("click", (e) => {
    e.stopPropagation();
    panel.classList.toggle("hidden");
  });

  closeBtn?.addEventListener("click", (e) => {
    e.stopPropagation();
    close();
  });

  document.addEventListener("click", () => close());

  panel.addEventListener("click", (e) => e.stopPropagation());

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") close();
  });
});
