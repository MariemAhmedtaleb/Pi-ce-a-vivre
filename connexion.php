<?php
require_once __DIR__ . "/includes/init.php";

$email = "";
$erreurs = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierJeton();
    $email = mb_strtolower(champ("email"));
    $utilisateur = trouverUtilisateur($pdo, $email);
    if ($utilisateur && password_verify(champ("mot_de_passe"), $utilisateur["mot_de_passe"])) {
        connecter($utilisateur);
        flash("succes", "Bonjour " . $utilisateur["nom"] . ", vous êtes connecté.");
        rediriger(estAdmin() ? "admin.php" : "carnet.php");
    }
    // Même message dans les deux cas : on ne dit pas si l'email existe
    $erreurs["connexion"] = "Email ou mot de passe incorrect.";
}

$titrePage = "Connexion";
require "includes/header.php";
?>
<h1>Connexion</h1>
<form method="post" class="formulaire" novalidate>
    <?= champJeton() ?>
    <?= erreur($erreurs, "connexion") ?>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email">
    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password">
    <p class="actions"><button class="bouton">Se connecter</button> <a href="inscription.php">Créer un compte</a></p>
</form>
<?php require "includes/footer.php"; ?>
