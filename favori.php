<?php
require_once __DIR__ . "/includes/init.php";

exigerConnexion();
exigerPost();

$idee = ideeOu404($pdo, champ("idee_id"));
// L'identifiant du membre vient de la session, jamais du formulaire
if (champ("action") === "retirer") {
    retirerFavori($pdo, monId(), $idee["id"]);
    flash("succes", "Idée retirée de votre carnet.");
} else {
    ajouterFavori($pdo, monId(), $idee["id"]);
    flash("succes", "Idée ajoutée à votre carnet.");
}
rediriger("idee.php?id=" . $idee["id"]);
