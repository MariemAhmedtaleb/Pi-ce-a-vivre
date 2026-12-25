<?php
// Session, connexion et protection CSRF (séance 8)
session_set_cookie_params(["httponly" => true, "samesite" => "Lax", "secure" => isset($_SERVER["HTTPS"])]);
ini_set("session.use_strict_mode", "1");
session_start();

/** Prépare un message affiché une seule fois, sur la page suivante. */
function flash($type, $texte)
{
    $_SESSION["flash"] = ["type" => $type, "texte" => $texte];
}

// ----- Utilisateur -----
/** Identifiant de l'utilisateur connecté, ou 0 pour un visiteur. */
function monId()
{
    return $_SESSION["id"] ?? 0;
}

/** Vrai si l'utilisateur connecté est administrateur. */
function estAdmin()
{
    return ($_SESSION["role"] ?? "") === "admin";
}

/** Ouvre la session de l'utilisateur, sans y mettre son mot de passe. */
function connecter($utilisateur)
{
    session_regenerate_id(true);   // nouvel identifiant : contre le vol de session
    $_SESSION["id"] = $utilisateur["id"];
    $_SESSION["nom"] = $utilisateur["nom"];
    $_SESSION["role"] = $utilisateur["role"];
}

/** Renvoie les visiteurs vers la page de connexion. */
function exigerConnexion()
{
    if (monId() === 0) {
        flash("echec", "Connectez-vous pour continuer.");
        rediriger("connexion.php");
    }
}

/** Bloque la page (403) pour toute personne qui n'est pas administrateur. */
function exigerAdmin()
{
    exigerConnexion();
    if (!estAdmin()) {
        arreter(403, "Cette page est réservée aux administrateurs.");
    }
}

// ----- CSRF : un jeton secret prouve que le formulaire vient de notre site -----
/** Renvoie le jeton secret de la session, et le crée si besoin. */
function jeton()
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

/** Champ caché à placer dans chaque formulaire POST. */
function champJeton()
{
    return '<input type="hidden" name="csrf" value="' . jeton() . '">';
}

/** Arrête tout (403) si le jeton reçu n'est pas celui de la session. */
function verifierJeton()
{
    if (!hash_equals(jeton(), champ("csrf"))) {
        arreter(403, "Formulaire expiré. Rechargez la page et réessayez.");
    }
}

/** Pour les pages qui font une action sans formulaire à afficher. */
function exigerPost()
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        arreter(405, "Cette action passe par un formulaire.");
    }
    verifierJeton();
}
