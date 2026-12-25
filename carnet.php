<?php
require_once __DIR__ . "/includes/init.php";

exigerConnexion();
$idees = carnet($pdo, monId());
$total = array_sum(array_column($idees, "budget"));

$titrePage = "Mon carnet";
require "includes/header.php";
?>
<h1>Le carnet de <?= e($_SESSION["nom"]) ?></h1>
<?php if (!$idees): ?>
    <p>Votre carnet est vide. Ouvrez une <a href="idees.php">idée</a> et gardez-la.</p>
<?php else: ?>
    <p><?= count($idees) ?> idée<?= count($idees) > 1 ? "s" : "" ?>, pour un budget total de <strong><?= prix($total) ?></strong>.</p>
    <div class="grille">
        <?php foreach ($idees as $idee) { require "includes/carte.php"; } ?>
    </div>
<?php endif; ?>
<?php require "includes/footer.php"; ?>
