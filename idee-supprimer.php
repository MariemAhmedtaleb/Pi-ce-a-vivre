<?php
require_once __DIR__ . "/includes/init.php";

exigerAdmin();
$idee = ideeOu404($pdo, parametre("id"));
// Ouvrir la page ne supprime rien : il faut confirmer avec le bouton (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierJeton();
    supprimerIdee($pdo, $idee["id"]);
    flash("succes", "L'idée est supprimée.");
    rediriger("admin.php");
}

$titrePage = "Supprimer une idée";
require "includes/header.php";
?>
<h1>Supprimer « <?= e($idee["titre"]) ?> » ?</h1>
<p>Ses avis seront supprimés et elle disparaîtra des carnets. Cette action est définitive.</p>
<form method="post">
    <?= champJeton() ?>
    <p class="actions"><button class="bouton rouge">Supprimer l'idée</button> <a href="admin.php">Annuler</a></p>
</form>
<?php require "includes/footer.php"; ?>
