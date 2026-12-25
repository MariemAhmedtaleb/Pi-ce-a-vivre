<?php
require_once __DIR__ . "/includes/init.php";

exigerConnexion();
$compte = trouverUtilisateurParId($pdo, monId());
if (!$compte) {   // compte supprimé pendant la session
    $_SESSION = [];
    rediriger("connexion.php");
}

$titrePage = "Mon compte";
require "includes/header.php";
?>
<h1>Mon compte</h1>
<dl class="infos">
    <dt>Nom</dt><dd><?= e($compte["nom"]) ?></dd>
    <dt>Email</dt><dd><?= e($compte["email"]) ?></dd>
    <dt>Rôle</dt><dd><?= $compte["role"] === "admin" ? "Administrateur" : "Membre" ?></dd>
    <dt>Inscription</dt><dd><?= dateFr($compte["date_inscription"]) ?></dd>
</dl>

<p><a class="bouton" href="carnet.php">Voir mon carnet</a></p>
<?php require "includes/footer.php"; ?>
