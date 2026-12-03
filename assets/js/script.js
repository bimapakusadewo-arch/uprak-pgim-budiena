const menuToggle = document.querySelector(".menu-toggle");
const nav = document.querySelector(".nav");

menuToggle?.addEventListener("click", () => {
    const isOpen = nav.classList.toggle("is-open");
    menuToggle.setAttribute("aria-expanded", String(isOpen));
});

nav?.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
        nav.classList.remove("is-open");
        menuToggle?.setAttribute("aria-expanded", "false");
    });
});

const modal = document.getElementById("gameModal");
const frame = document.getElementById("gameFrame");
const modalTitle = document.getElementById("modalTitle");

document.querySelectorAll(".play-button").forEach((button) => {
    button.addEventListener("click", () => {
        const source = button.dataset.gameSrc;
        modalTitle.textContent = button.dataset.gameTitle || "Now playing";
        frame.src = source;
        modal.classList.add("is-open");
        modal.setAttribute("aria-hidden", "false");
        document.body.classList.add("modal-open");
    });
});

function closeGameModal() {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    document.body.classList.remove("modal-open");
    // Menghentikan game saat modal ditutup.
    frame.src = "about:blank";
}

document.querySelectorAll("[data-close-modal]").forEach((element) => {
    element.addEventListener("click", closeGameModal);
});

document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && modal.classList.contains("is-open")) {
        closeGameModal();
    }
});
