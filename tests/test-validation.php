<?php
// Lancer : php tests/test-validation.php (aucune base nécessaire)
require __DIR__ . "/../includes/config.php";
require __DIR__ . "/../includes/fonctions.php";
require __DIR__ . "/../includes/validation.php";

$echecs = 0;
function verifier($description, $ok)
{
    global $echecs;
    echo ($ok ? "OK    " : "ECHEC ") . $description . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

verifier("Salutation à 11 h", salutation(11) === "Bonjour");
verifier("Salutation à 12 h et 17 h", salutation(12) . salutation(17) === "Bon après-midiBon après-midi");
verifier("Salutation à 18 h", salutation(18) === "Bonsoir");
verifier("Budget 1000 + 20 %", budgetAvecImprevus(1000, 20) == 1200);
verifier("4 étoiles", etoiles(4) === "★★★★☆");
verifier("Lignes vides ignorées", lignes("a\n\n b \n") === ["a", "b"]);
verifier("entier('12') = 12", entier("12") === 12);
verifier("entier('-3'), entier('abc') et entier('1 OR 1') = 0", entier("-3") + entier("abc") + entier("1 OR 1") === 0);

$idee = ["titre" => "Salon", "description" => "Une description", "etapes" => "Peindre", "piece_id" => 1, "style" => "Moderne",
         "budget" => 500, "niveau" => 1, "image" => "a.svg", "couleur1" => "#ffffff", "couleur2" => "#000000", "couleur3" => "#ff5a36"];
// $modif + $idee : l'idée correcte, avec une seule valeur changée
$erreurs = fn($modif) => array_keys(validerIdee($modif + $idee, [1, 2], ["a.svg"]));
verifier("Idée correcte acceptée", $erreurs([]) === []);
verifier("Titre trop court refusé", $erreurs(["titre" => "ab"]) === ["titre"]);
verifier("Titre de 100 « é » accepté", $erreurs(["titre" => str_repeat("é", 100)]) === []);
verifier("Pièce inconnue refusée", $erreurs(["piece_id" => 99]) === ["piece_id"]);
verifier("Style hors liste refusé", $erreurs(["style" => "Pirate"]) === ["style"]);
verifier("Budget 0 refusé", $erreurs(["budget" => 0]) === ["budget"]);
verifier("Image hors liste refusée", $erreurs(["image" => "../config.php"]) === ["image"]);
verifier("Couleur invalide refusée", $erreurs(["couleur2" => "red;}"]) === ["couleurs"]);

verifier("Avis correct accepté", validerAvis(5, "Très bien") === []);
verifier("Note 9 refusée", isset(validerAvis(9, "Très bien")["note"]));
verifier("Email trop long refusé", !emailOk("a@" . implode(".", array_fill(0, 4, str_repeat("b", 45))) . ".com"));
verifier("Mot de passe court refusé", isset(validerInscription("Test", "a@b.example", "court", "court")["mot_de_passe"]));
verifier("Contact vide : 4 erreurs", count(validerContact(["nom" => "", "email" => "", "objet" => "", "message" => ""])) === 4);

echo $echecs === 0 ? "Tous les tests passent." : "$echecs test(s) en échec.";
echo PHP_EOL;
exit($echecs === 0 ? 0 : 1);
