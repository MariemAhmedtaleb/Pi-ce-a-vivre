<?php
require_once __DIR__ . "/includes/init.php";

exigerAdmin();
$pieces = pieces($pdo);
$idee = ["titre" => "", "description" => "", "etapes" => "", "piece_id" => 0, "style" => "", "budget" => 0, "niveau" => 0,
         "image" => "", "couleur1" => "#2e4a7d", "couleur2" => "#f2b632", "couleur3" => "#ff5a36", "coup_de_coeur" => 0];
$erreurs = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierJeton();
    $idee = lireIdee();
    $erreurs = validerIdee($idee, array_column($pieces, "id"), images());
    if (!$erreurs) {
        ajouterIdee($pdo, $idee);
        flash("succes", "L'idée est ajoutée.");
        rediriger("admin.php");
    }
}

$titrePage = $bouton = "Ajouter l'idée";
require "includes/header.php";
?>
<h1>Ajouter une idée</h1>
<?php require "includes/formulaire-idee.php"; ?>
<?php require "includes/footer.php"; ?>
