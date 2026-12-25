<?php
require_once __DIR__ . "/includes/init.php";

exigerAdmin();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierJeton();
    supprimerMessage($pdo, entier(champ("id")));
    flash("succes", "Message supprimé.");
    rediriger("messages.php");
}
$messages = messages($pdo);

$titrePage = "Messages";
require "includes/header.php";
?>
<h1>Messages reçus</h1>
<?php if (!$messages): ?><p>Aucun message.</p><?php endif; ?>
<?php foreach ($messages as $m): ?>
    <div class="avis">
        <strong><?= e($m["objet"]) ?></strong>
        <span class="discret"><?= e($m["nom"]) ?>, <?= e($m["email"]) ?>, le <?= dateFr($m["date_envoi"]) ?></span>
        <p><?= nl2br(e($m["message"])) ?></p>
        <form method="post" data-confirmer="Supprimer ce message ?">
            <?= champJeton() ?>
            <input type="hidden" name="id" value="<?= $m["id"] ?>">
            <button class="lien danger">Supprimer</button>
        </form>
    </div>
<?php endforeach; ?>
<?php require "includes/footer.php"; ?>
