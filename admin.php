<?php
require_once __DIR__ . "/includes/init.php";

exigerAdmin();
$filtres = ["piece" => 0, "style" => "", "budget" => 0, "mot" => "", "tri" => "titre"];
$nbPages = max(1, (int) ceil(compterIdees($pdo, $filtres) / 10));
$page = min(max(1, entier(parametre("page"))), $nbPages);
$idees = chercherIdees($pdo, $filtres, 10, ($page - 1) * 10);

$titrePage = "Gestion";
require "includes/header.php";
?>
<h1>Gestion des idées</h1>
<p><a class="bouton" href="idee-ajouter.php">Ajouter une idée</a></p>
<div class="tableau"><table>
    <tr><th>Titre</th><th>Pièce</th><th>Style</th><th>Budget</th><th>Actions</th></tr>
    <?php foreach ($idees as $idee): ?>
        <tr>
            <td><a href="idee.php?id=<?= $idee["id"] ?>"><?= e($idee["titre"]) ?></a></td>
            <td><?= e($idee["piece"]) ?></td>
            <td><?= e($idee["style"]) ?></td>
            <td><?= prix($idee["budget"]) ?></td>
            <td><a href="idee-modifier.php?id=<?= $idee["id"] ?>">Modifier</a>
                <a class="danger" href="idee-supprimer.php?id=<?= $idee["id"] ?>">Supprimer</a></td>
        </tr>
    <?php endforeach; ?>
</table></div>
<?php require "includes/pagination.php"; ?>
<?php require "includes/footer.php"; ?>
