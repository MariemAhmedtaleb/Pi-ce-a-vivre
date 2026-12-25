<?php
// Petites fonctions réutilisées partout (séances 2, 3 et 4)

/** Protège l'affichage contre le XSS. À utiliser sur TOUTE donnée affichée. */
function e($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, "UTF-8");
}

/** Lit un champ de formulaire envoyé en POST. */
function champ($nom)
{
    $valeur = $_POST[$nom] ?? "";
    return is_string($valeur) ? trim($valeur) : "";
}

/** Lit un paramètre de l'URL. */
function parametre($nom)
{
    $valeur = $_GET[$nom] ?? "";
    return is_string($valeur) ? trim($valeur) : "";
}

/** Transforme un texte en entier positif. Renvoie 0 si ce n'est pas un nombre valide. */
function entier($texte)
{
    $nombre = filter_var($texte, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    return $nombre === false ? 0 : $nombre;
}

/** 1500 donne « 1 500 DH ». */
function prix($montant)
{
    return number_format($montant, 0, ",", " ") . " DH";
}

/** Date SQL au format jour/mois/année. */
function dateFr($dateSql)
{
    return date("d/m/Y", strtotime($dateSql));
}

/** Message d'accueil selon l'heure (séance 2). */
function salutation($heure)
{
    return match (true) {
        $heure < 12 => "Bonjour",
        $heure < 18 => "Bon après-midi",
        default     => "Bonsoir",
    };
}

/** Budget augmenté d'un pourcentage pour les imprévus (séance 2). */
function budgetAvecImprevus($budget, $pourcentage)
{
    return $budget + $budget * $pourcentage / 100;
}

/** 4 donne ★★★★☆ */
function etoiles($note)
{
    $note = (int) round($note);
    return str_repeat("★", $note) . str_repeat("☆", 5 - $note);
}

/** Découpe un texte en tableau : une étape par ligne (séance 3). */
function lignes($texte)
{
    $lignes = array_map("trim", explode("\n", $texte));
    return array_values(array_filter($lignes, fn($ligne) => $ligne !== ""));
}

/** Affiche l'erreur d'un champ, s'il y en a une. */
function erreur($erreurs, $champ)
{
    return isset($erreurs[$champ]) ? '<p class="erreur">' . e($erreurs[$champ]) . '</p>' : "";
}

/** Noms des images disponibles : liste blanche du formulaire. */
function images()
{
    return array_map("basename", glob(__DIR__ . "/../images/*.{jpg,webp}", GLOB_BRACE));
}

/** Envoie vers une autre page et arrête le script. */
function rediriger($page)
{
    header("Location: " . $page);
    exit;
}

/** Affiche une page d'erreur (403, 404…) et arrête tout. */
function arreter($code, $message)
{
    http_response_code($code);
    $titrePage = "Erreur $code";
    require __DIR__ . "/header.php";
    echo "<h1>" . e($message) . "</h1><p><a class='bouton' href='index.php'>Retour à l'accueil</a></p>";
    require __DIR__ . "/footer.php";
    exit;
}
