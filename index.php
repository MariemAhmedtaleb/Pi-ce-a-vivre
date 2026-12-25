<?php
require_once __DIR__ . "/includes/init.php";

$pieces = pieces($pdo);
$tout = ["piece" => 0, "style" => "", "budget" => 0, "mot" => "", "tri" => "recent"];
$idees = chercherIdees($pdo, $tout, 3, 0);

$titrePage = "Accueil";
require "includes/header.php";
?>
<section class="accueil">
    <div>
        <h1><?= salutation((int) date("G")) ?>, par quelle pièce on commence ?</h1>
        <p>Cliquez sur une pièce de la maison pour voir ses idées déco : couleurs, budget et étapes à suivre.</p>
        <a class="bouton" href="idees.php">Voir toutes les idées</a>
    </div>
    <div class="maison">
        <div class="toit"></div>
        <ul>
            <?php foreach ($pieces as $piece): ?>
                <li><a href="idees.php?piece=<?= $piece["id"] ?>">
                    <?php if ($piece["image"]): ?><img src="images/<?= e($piece["image"]) ?>" alt="" width="400" height="300"><?php endif; ?>
                    <span><?= e($piece["nom"]) ?></span>
                </a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<h2>Les dernières idées</h2>
<div class="grille">
    <?php foreach ($idees as $idee) { require "includes/carte.php"; } ?>
</div>
<?php require "includes/footer.php"; ?>
