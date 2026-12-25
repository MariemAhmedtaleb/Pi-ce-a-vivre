<?php
// Vérification des formulaires côté serveur (séance 4).
// Chaque fonction renvoie un tableau d'erreurs. Tableau vide = tout est correct.

/** Vrai si le texte a entre $min et $max caractères. mb_strlen compte « é » pour 1. */
function longueurOk($texte, $min, $max)
{
    return mb_strlen($texte) >= $min && mb_strlen($texte) <= $max;
}

/** Vrai si l'email est bien écrit et tient dans la colonne (150 caractères). */
function emailOk($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && mb_strlen($email) <= 150;
}

/** Vérifie une idée, pour l'ajout comme pour la modification. */
function validerIdee($i, $idsPieces, $images)
{
    $erreurs = [];
    if (!longueurOk($i["titre"], 3, 100)) {
        $erreurs["titre"] = "Le titre doit contenir entre 3 et 100 caractères.";
    }
    if (!longueurOk($i["description"], 10, 1000)) {
        $erreurs["description"] = "La description doit contenir entre 10 et 1000 caractères.";
    }
    if (!longueurOk($i["etapes"], 5, 2000)) {
        $erreurs["etapes"] = "Écrivez au moins une étape (2000 caractères au maximum).";
    }
    if (!in_array($i["piece_id"], $idsPieces, true)) {
        $erreurs["piece_id"] = "Choisissez une pièce de la liste.";
    }
    if (!in_array($i["style"], STYLES, true)) {
        $erreurs["style"] = "Choisissez un style de la liste.";
    }
    if ($i["budget"] < 1 || $i["budget"] > 100000) {
        $erreurs["budget"] = "Le budget doit être un nombre entier entre 1 et 100 000.";
    }
    if (!isset(NIVEAUX[$i["niveau"]])) {
        $erreurs["niveau"] = "Choisissez un niveau de la liste.";
    }
    if (!in_array($i["image"], $images, true)) {
        $erreurs["image"] = "Choisissez une image de la liste.";
    }
    foreach (["couleur1", "couleur2", "couleur3"] as $couleur) {
        if (!preg_match('/^#[0-9a-f]{6}$/i', $i[$couleur])) {
            $erreurs["couleurs"] = "Choisissez trois couleurs valides.";
        }
    }
    return $erreurs;
}

/** Vérifie le formulaire de contact. */
function validerContact($m)
{
    $erreurs = [];
    if (!longueurOk($m["nom"], 2, 50)) {
        $erreurs["nom"] = "Le nom doit contenir entre 2 et 50 caractères.";
    }
    if (!emailOk($m["email"])) {
        $erreurs["email"] = "L'adresse email n'est pas valide.";
    }
    if (!in_array($m["objet"], OBJETS, true)) {
        $erreurs["objet"] = "Choisissez un objet de la liste.";
    }
    if (!longueurOk($m["message"], 10, 1000)) {
        $erreurs["message"] = "Le message doit contenir entre 10 et 1000 caractères.";
    }
    return $erreurs;
}

/** Vérifie le formulaire d'inscription. */
function validerInscription($nom, $email, $motDePasse, $confirmation)
{
    $erreurs = [];
    if (!longueurOk($nom, 2, 50)) {
        $erreurs["nom"] = "Le nom doit contenir entre 2 et 50 caractères.";
    }
    if (!emailOk($email)) {
        $erreurs["email"] = "L'adresse email n'est pas valide.";
    }
    // strlen compte les octets : password_hash ignore ce qui dépasse 72 octets
    if (mb_strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
        $erreurs["mot_de_passe"] = "Le mot de passe doit contenir entre 8 et 72 caractères.";
    }
    if ($motDePasse !== $confirmation) {
        $erreurs["confirmation"] = "Les deux mots de passe sont différents.";
    }
    return $erreurs;
}

/** Vérifie la note (1 à 5) et le commentaire d'un avis. */
function validerAvis($note, $commentaire)
{
    $erreurs = [];
    if ($note < 1 || $note > 5) {
        $erreurs["note"] = "La note doit être comprise entre 1 et 5.";
    }
    if (!longueurOk($commentaire, 3, 500)) {
        $erreurs["commentaire"] = "Le commentaire doit contenir entre 3 et 500 caractères.";
    }
    return $erreurs;
}

/** Récupère les valeurs du formulaire d'idée. */
function lireIdee()
{
    return [
        "titre" => champ("titre"), "description" => champ("description"), "etapes" => champ("etapes"),
        "piece_id" => entier(champ("piece_id")), "style" => champ("style"), "budget" => entier(champ("budget")),
        "niveau" => entier(champ("niveau")), "image" => champ("image"),
        "couleur1" => champ("couleur1"), "couleur2" => champ("couleur2"), "couleur3" => champ("couleur3"),
        "coup_de_coeur" => isset($_POST["coup_de_coeur"]) ? 1 : 0,   // une case non cochée n'est pas envoyée
    ];
}
