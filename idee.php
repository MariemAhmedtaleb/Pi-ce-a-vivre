<?php
require_once __DIR__ . "/includes/init.php";

$idee = ideeOu404($pdo, parametre("id"));

$note = 5;
$commentaire = "";
$erreurs = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {   // envoi d'un avis
    exigerConnexion();
    verifierJeton();
    $note = entier(champ("note"));
    $commentaire = champ("commentaire");
    $erreurs = validerAvis($note, $commentaire);
    if (!$erreurs) {
        enregistrerAvis($pdo, $idee["id"], monId(), $note, $commentaire);
        flash("succes", "Merci, votre avis est enregistré.");
        rediriger("idee.php?id=" . $idee["id"]);
    }
}

$avis = avis($pdo, $idee["id"]);
$notes = array_column($avis, "note");
$imprevus = in_array(entier(parametre("imprevus")), [10, 20], true) ? entier(parametre("imprevus")) : 0;
$favori = estFavori($pdo, monId(), $idee["id"]);

$titrePage = $idee["titre"];
require "includes/header.php";
?>
<article class="fiche">
    <img src="images/<?= e($idee["image"]) ?>" alt="Photo : <?= e($idee["titre"]) ?>" width="400" height="300">
    <div>
        <h1><?= e($idee["titre"]) ?></h1>
        <p><?= nl2br(e($idee["description"])) ?></p>
        <dl class="infos">
            <dt>Pièce</dt><dd><a href="idees.php?piece=<?= $idee["piece_id"] ?>"><?= e($idee["piece"]) ?></a></dd>
            <dt>Style</dt><dd><?= e($idee["style"]) ?></dd>
            <dt>Niveau</dt><dd><?= NIVEAUX[$idee["niveau"]] ?></dd>
            <dt>Note</dt><dd><?= $notes ? etoiles(array_sum($notes) / count($notes)) . " (" . count($notes) . " avis)" : "Pas encore d'avis" ?></dd>
        </dl>
        <?php if (monId() > 0): ?>
            <form method="post" action="favori.php">
                <?= champJeton() ?>
                <input type="hidden" name="idee_id" value="<?= $idee["id"] ?>">
                <input type="hidden" name="action" value="<?= $favori ? "retirer" : "ajouter" ?>">
                <button class="bouton"><?= $favori ? "Retirer de mon carnet" : "Garder dans mon carnet" ?></button>
            </form>
        <?php else: ?>
            <p><a href="connexion.php">Connectez-vous</a> pour garder cette idée dans votre carnet.</p>
        <?php endif; ?>
    </div>
</article>

<ul class="nuancier">
    <?php foreach (["couleur1", "couleur2", "couleur3"] as $c): ?>
        <li><i style="background: <?= e($idee[$c]) ?>"></i><?= e($idee[$c]) ?></li>
    <?php endforeach; ?>
</ul>

<div class="colonnes">
    <section>
        <h2>Les étapes</h2>
        <ol class="etapes">
            <?php foreach (lignes($idee["etapes"]) as $etape): ?><li><?= e($etape) ?></li><?php endforeach; ?>
        </ol>
    </section>
    <section class="budget">
        <h2>Le budget</h2>
        <p class="montant"><?= prix(budgetAvecImprevus($idee["budget"], $imprevus)) ?></p>
        <form method="get">
            <input type="hidden" name="id" value="<?= $idee["id"] ?>">
            <label for="imprevus">Prévoir une marge pour les imprévus</label>
            <select id="imprevus" name="imprevus">
                <?php foreach ([0, 10, 20] as $taux): ?><option value="<?= $taux ?>" <?= $taux === $imprevus ? "selected" : "" ?>><?= $taux ?> %</option><?php endforeach; ?>
            </select>
            <button class="bouton secondaire">Calculer</button>
        </form>
    </section>
</div>

<section id="avis">
    <h2>Les avis</h2>
    <?php foreach ($avis as $a): ?>
        <div class="avis">
            <strong><?= e($a["nom"]) ?></strong> <span class="etoiles"><?= etoiles($a["note"]) ?></span>
            <span class="discret"><?= dateFr($a["date_avis"]) ?></span>
            <p><?= nl2br(e($a["commentaire"])) ?></p>
            <?php if (estAdmin() || $a["utilisateur_id"] === monId()): ?>
                <form method="post" action="avis-supprimer.php">
                    <?= champJeton() ?>
                    <input type="hidden" name="avis_id" value="<?= $a["id"] ?>">
                    <input type="hidden" name="idee_id" value="<?= $idee["id"] ?>">
                    <button class="lien danger">Supprimer cet avis</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <?php if (monId() > 0): ?>
        <form method="post" action="idee.php?id=<?= $idee["id"] ?>#avis" class="formulaire" novalidate>
            <?= champJeton() ?>
            <label for="note">Votre note</label>
            <select id="note" name="note">
                <?php for ($n = 5; $n >= 1; $n--): ?><option value="<?= $n ?>" <?= $n === $note ? "selected" : "" ?>><?= etoiles($n) ?></option><?php endfor; ?>
            </select>
            <?= erreur($erreurs, "note") ?>
            <label for="commentaire">Votre commentaire</label>
            <textarea id="commentaire" name="commentaire" rows="3" maxlength="500"><?= e($commentaire) ?></textarea>
            <?= erreur($erreurs, "commentaire") ?>
            <p class="actions"><button class="bouton">Publier mon avis</button></p>
        </form>
    <?php else: ?>
        <p><a href="connexion.php">Connectez-vous</a> pour donner votre avis.</p>
    <?php endif; ?>
</section>
<?php require "includes/footer.php"; ?>
