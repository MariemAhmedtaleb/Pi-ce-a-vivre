<?php
require_once __DIR__ . "/includes/init.php";

exigerAdmin();
$idee = ideeOu404($pdo, parametre("id"));
$id = $idee["id"];
$pieces = pieces($pdo);
$erreurs = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierJeton();
    $idee = lireIdee();
    $erreurs = validerIdee($idee, array_column($pieces, "id"), images());
    if (!$erreurs) {
        modifierIdee($pdo, $id, $idee);
        flash("succes", "Les modifications sont enregistrées.");
        rediriger("admin.php");
    }
}

$titrePage = "Modifier une idée";
$bouton = "Enregistrer";
require "includes/header.php";
?>
<h1>Modifier une idée</h1>
<?php require "includes/formulaire-idee.php"; ?>
<?php require "includes/footer.php"; ?>
