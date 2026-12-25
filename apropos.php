<?php
require_once __DIR__ . "/includes/init.php";

// Ce que chaque séance a apporté au site
$seances = [
    ["Du statique au dynamique", "HTML, CSS et JavaScript : thème sombre, compteur de caractères", "css/style.css, js/script.js"],
    ["Fondamentaux de PHP", "Salutation selon l'heure, calcul du budget avec imprévus", "includes/fonctions.php"],
    ["Structures de données", "En-tête et pied de page communs, tableaux, étapes découpées ligne par ligne", "includes/header.php"],
    ["Formulaires", "Validation côté serveur, saisies conservées, filtres dans l'URL", "includes/validation.php"],
    ["Bases de données et SQL", "6 tables, clés étrangères, 5 requêtes d'exemple", "sql/base.sql, sql/requetes.sql"],
    ["PHP et MySQL avec PDO", "Requêtes préparées partout", "includes/db.php, includes/requetes.php"],
    ["Application CRUD", "Ajouter, modifier, supprimer une idée, pagination", "admin.php, idee-ajouter.php"],
    ["Sessions et authentification", "Inscription, connexion, « Mon compte », rôles, jetons CSRF, cookie du thème", "includes/session.php"],
    ["Développement avec l'IA (1)", "Carnet de favoris, journal de bord, instructions du projet", "carnet.php, JOURNAL-IA.md"],
    ["Développement avec l'IA (2)", "Avis avec notes, refactorisation testée avant et après, débogage", "idee.php, tests/, JOURNAL-IA.md"],
    ["Finalisation du projet", "README selon le modèle, export de la base, audit de sécurité", "README.md, sql/base.sql, AUDIT.md"],
];
$titrePage = "À propos";
require "includes/header.php";
?>
<h1>À propos de <?= e(NOM_SITE) ?></h1>
<p class="texte">Pièce à Vivre aide à décorer sa maison une pièce à la fois. Chaque idée donne une palette, un budget et des étapes simples à suivre.</p>
<h2>Ce que chaque séance a apporté</h2>
<ol class="seances">
    <?php foreach ($seances as [$theme, $apport, $fichiers]): ?>
        <li><h3><?= e($theme) ?></h3><p><?= e($apport) ?></p><code><?= e($fichiers) ?></code></li>
    <?php endforeach; ?>
</ol>
<?php require "includes/footer.php"; ?>
