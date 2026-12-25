<?php
// En-tête commun (séance 3). La page doit définir $titrePage avant de l'inclure.
$menu = ["index.php" => "Accueil", "idees.php" => "Idées", "apropos.php" => "À propos", "contact.php" => "Contact"];
if (monId() > 0) {
    $menu["carnet.php"] = "Mon carnet";
    $menu["compte.php"] = "Mon compte";
}
if (estAdmin()) {
    $menu["admin.php"] = "Gestion";
    $menu["messages.php"] = "Messages";
}
$pageActuelle = basename($_SERVER["SCRIPT_NAME"]);
$theme = ($_COOKIE["theme"] ?? "") === "sombre" ? "sombre" : "clair";   // cookie (séance 8)
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>
<!DOCTYPE html>
<html lang="fr" data-theme="<?= $theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage) ?> | <?= e(NOM_SITE) ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;600&display=swap">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
<header class="entete">
    <a class="logo" href="index.php"><?= e(NOM_SITE) ?></a>
    <nav aria-label="Menu principal">
        <?php foreach ($menu as $fichier => $libelle): ?>
            <a href="<?= $fichier ?>" <?= $fichier === $pageActuelle ? 'aria-current="page"' : "" ?>><?= $libelle ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="compte">
        <button type="button" id="bouton-theme" class="lien">Thème</button>
        <?php if (monId() > 0): ?>
            <form method="post" action="deconnexion.php">
                <?= champJeton() ?>
                <button class="lien">Déconnexion</button>
            </form>
        <?php else: ?>
            <a href="connexion.php">Connexion</a>
            <a class="bouton petit" href="inscription.php">S'inscrire</a>
        <?php endif; ?>
    </div>
</header>
<main>
<?php if ($flash): ?>
    <p class="flash <?= e($flash["type"]) ?>" role="status"><?= e($flash["texte"]) ?></p>
<?php endif; ?>
