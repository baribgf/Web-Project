document.querySelectorAll('.fade-up').forEach((el, idx) => {
    el.style.animationDelay = `${idx * 70}ms`;
});
