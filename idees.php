<?php
require_once __DIR__ . "/includes/init.php";

// Lecture des filtres dans l'URL (séance 4)
$filtres = [
    "piece"  => entier(parametre("piece")),
    "style"  => in_array(parametre("style"), STYLES, true) ? parametre("style") : "",
    "budget" => entier(parametre("budget")),
    "mot"    => mb_substr(parametre("mot"), 0, 50),
    "tri"    => parametre("tri"),
];

// Pagination (séance 7)
$total = compterIdees($pdo, $filtres);
$nbPages = max(1, (int) ceil($total / IDEES_PAR_PAGE));
$page = min(max(1, entier(parametre("page"))), $nbPages);
$idees = chercherIdees($pdo, $filtres, IDEES_PAR_PAGE, ($page - 1) * IDEES_PAR_PAGE);

$titrePage = "Idées";
require "includes/header.php";
?>
<h1>Toutes les idées</h1>
<form class="filtres" method="get">
    <div><label for="mot">Rechercher</label>
        <input type="search" id="mot" name="mot" value="<?= e($filtres["mot"]) ?>" placeholder="vert, miroir…"></div>
    <div><label for="piece">Pièce</label>
        <select id="piece" name="piece">
            <option value="">Toutes</option>
            <?php foreach (pieces($pdo) as $piece): ?>
                <option value="<?= $piece["id"] ?>" <?= $piece["id"] === $filtres["piece"] ? "selected" : "" ?>><?= e($piece["nom"]) ?></option>
            <?php endforeach; ?>
        </select></div>
    <div><label for="style">Style</label>
        <select id="style" name="style">
            <option value="">Tous</option>
            <?php foreach (STYLES as $style): ?>
                <option <?= $style === $filtres["style"] ? "selected" : "" ?>><?= e($style) ?></option>
            <?php endforeach; ?>
        </select></div>
    <div><label for="budget">Budget maximum</label>
        <select id="budget" name="budget">
            <option value="">Sans limite</option>
            <?php foreach ([2000, 4000, 6000] as $budget): ?>
                <option value="<?= $budget ?>" <?= $budget === $filtres["budget"] ? "selected" : "" ?>><?= prix($budget) ?></option>
            <?php endforeach; ?>
        </select></div>
    <div><label for="tri">Trier par</label>
        <select id="tri" name="tri">
            <?php foreach (["recent" => "Plus récentes", "budget" => "Petit budget", "titre" => "Titre"] as $cle => $nom): ?>
                <option value="<?= $cle ?>" <?= $cle === $filtres["tri"] ? "selected" : "" ?>><?= $nom ?></option>
            <?php endforeach; ?>
        </select></div>
    <button class="bouton">Filtrer</button>
</form>

<?php if ($total === 0): ?>
    <p>Aucune idée ne correspond. <a href="idees.php">Effacer les filtres</a></p>
<?php else: ?>
    <?php $debut = ($page - 1) * IDEES_PAR_PAGE; ?>
    <p class="discret">Idées <?= $debut + 1 ?> à <?= $debut + count($idees) ?> sur <?= $total ?></p>
    <div class="grille">
        <?php foreach ($idees as $idee) { require "includes/carte.php"; } ?>
    </div>
<?php endif; ?>
<?php require "includes/pagination.php"; ?>
<?php require "includes/footer.php"; ?>
