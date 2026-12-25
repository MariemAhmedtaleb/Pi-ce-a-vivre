// 1. Thème clair ou sombre, gardé un an dans un cookie lu par PHP
document.getElementById("bouton-theme").addEventListener("click", () => {
    const page = document.documentElement;
    page.dataset.theme = page.dataset.theme === "sombre" ? "clair" : "sombre";
    document.cookie = "theme=" + page.dataset.theme + "; path=/; max-age=31536000; samesite=lax";
});

// 2. Compteur de caractères du formulaire de contact
const message = document.getElementById("message");
const compteur = document.getElementById("compteur");
if (message && compteur) {
    const compter = () => compteur.textContent = message.value.length + " / 1000";
    message.addEventListener("input", compter);
    compter();
}

// 3. Confirmation avant de supprimer un message
document.querySelectorAll("form[data-confirmer]").forEach((formulaire) => {
    formulaire.addEventListener("submit", (evenement) => {
        if (!confirm(formulaire.dataset.confirmer)) evenement.preventDefault();
    });
});
