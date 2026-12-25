<?php
require_once __DIR__ . "/includes/init.php";

$m = ["nom" => "", "email" => "", "objet" => "", "message" => ""];
$erreurs = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierJeton();
    $m = ["nom" => champ("nom"), "email" => champ("email"), "objet" => champ("objet"), "message" => champ("message")];
    $erreurs = validerContact($m);
    if (!$erreurs) {
        ajouterMessage($pdo, $m);
        flash("succes", "Merci, votre message est envoyé.");
        rediriger("contact.php");   // évite un double envoi si on recharge la page
    }
}

$titrePage = "Contact";
require "includes/header.php";
?>
<h1>Une question, une hésitation ?</h1>
<form method="post" class="formulaire" novalidate>
    <?= champJeton() ?>
    <label for="nom">Nom</label>
    <input id="nom" name="nom" value="<?= e($m["nom"]) ?>" autocomplete="name">
    <?= erreur($erreurs, "nom") ?>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($m["email"]) ?>" autocomplete="email">
    <?= erreur($erreurs, "email") ?>
    <label for="objet">Objet</label>
    <select id="objet" name="objet">
        <option value="">Choisir…</option>
        <?php foreach (OBJETS as $objet): ?><option <?= $objet === $m["objet"] ? "selected" : "" ?>><?= e($objet) ?></option><?php endforeach; ?>
    </select>
    <?= erreur($erreurs, "objet") ?>
    <label for="message">Message <span id="compteur" class="discret"></span></label>
    <textarea id="message" name="message" rows="6" maxlength="1000"><?= e($m["message"]) ?></textarea>
    <?= erreur($erreurs, "message") ?>
    <p class="actions"><button class="bouton">Envoyer</button></p>
</form>
<?php require "includes/footer.php"; ?>
