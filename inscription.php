<?php
require_once __DIR__ . "/includes/init.php";

$nom = $email = "";
$erreurs = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierJeton();
    $nom = champ("nom");
    $email = mb_strtolower(champ("email"));
    $erreurs = validerInscription($nom, $email, champ("mot_de_passe"), champ("confirmation"));
    if (!$erreurs && trouverUtilisateur($pdo, $email)) {
        $erreurs["email"] = "Un compte existe déjà avec cette adresse.";
    }
    if (!$erreurs) {
        ajouterUtilisateur($pdo, $nom, $email, champ("mot_de_passe"));
        connecter(trouverUtilisateur($pdo, $email));
        flash("succes", "Bienvenue $nom, votre carnet est prêt.");
        rediriger("carnet.php");
    }
}

$titrePage = "Inscription";
require "includes/header.php";
?>
<h1>Créer mon carnet</h1>
<form method="post" class="formulaire" novalidate>
    <?= champJeton() ?>
    <label for="nom">Nom</label>
    <input id="nom" name="nom" value="<?= e($nom) ?>" autocomplete="name">
    <?= erreur($erreurs, "nom") ?>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email">
    <?= erreur($erreurs, "email") ?>
    <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="new-password">
    <?= erreur($erreurs, "mot_de_passe") ?>
    <label for="confirmation">Confirmer le mot de passe</label>
    <input type="password" id="confirmation" name="confirmation" autocomplete="new-password">
    <?= erreur($erreurs, "confirmation") ?>
    <p class="actions"><button class="bouton">Créer mon compte</button> <a href="connexion.php">J'ai déjà un compte</a></p>
</form>
<?php require "includes/footer.php"; ?>
