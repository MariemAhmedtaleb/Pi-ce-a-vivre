<?php // Le même formulaire sert à ajouter et à modifier (séance 7). Attend $idee, $erreurs, $pieces, $bouton. ?>
<form method="post" class="formulaire" novalidate>
    <?= champJeton() ?>

    <label for="titre">Titre</label>
    <input id="titre" name="titre" value="<?= e($idee["titre"]) ?>">
    <?= erreur($erreurs, "titre") ?>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3"><?= e($idee["description"]) ?></textarea>
    <?= erreur($erreurs, "description") ?>

    <label for="etapes">Étapes (une par ligne)</label>
    <textarea id="etapes" name="etapes" rows="5"><?= e($idee["etapes"]) ?></textarea>
    <?= erreur($erreurs, "etapes") ?>

    <label for="piece_id">Pièce</label>
    <select id="piece_id" name="piece_id">
        <option value="">Choisir…</option>
        <?php foreach ($pieces as $piece): ?>
            <option value="<?= $piece["id"] ?>" <?= $piece["id"] == $idee["piece_id"] ? "selected" : "" ?>><?= e($piece["nom"]) ?></option>
        <?php endforeach; ?>
    </select>
    <?= erreur($erreurs, "piece_id") ?>

    <label for="style">Style</label>
    <select id="style" name="style">
        <option value="">Choisir…</option>
        <?php foreach (STYLES as $style): ?>
            <option <?= $style === $idee["style"] ? "selected" : "" ?>><?= e($style) ?></option>
        <?php endforeach; ?>
    </select>
    <?= erreur($erreurs, "style") ?>

    <label for="budget">Budget (DH)</label>
    <input type="number" id="budget" name="budget" min="1" value="<?= $idee["budget"] ?: "" ?>">
    <?= erreur($erreurs, "budget") ?>

    <label for="niveau">Niveau</label>
    <select id="niveau" name="niveau">
        <option value="">Choisir…</option>
        <?php foreach (NIVEAUX as $numero => $nom): ?>
            <option value="<?= $numero ?>" <?= $numero == $idee["niveau"] ? "selected" : "" ?>><?= $nom ?></option>
        <?php endforeach; ?>
    </select>
    <?= erreur($erreurs, "niveau") ?>

    <label for="image">Image</label>
    <select id="image" name="image">
        <option value="">Choisir…</option>
        <?php foreach (images() as $image): ?>
            <option <?= $image === $idee["image"] ? "selected" : "" ?>><?= e($image) ?></option>
        <?php endforeach; ?>
    </select>
    <?= erreur($erreurs, "image") ?>

    <fieldset>
        <legend>Les trois couleurs de la palette</legend>
        <?php foreach (["couleur1", "couleur2", "couleur3"] as $numero => $c): ?>
            <input type="color" name="<?= $c ?>" aria-label="Couleur <?= $numero + 1 ?>" value="<?= e($idee[$c]) ?>">
        <?php endforeach; ?>
    </fieldset>
    <?= erreur($erreurs, "couleurs") ?>

    <label class="case"><input type="checkbox" name="coup_de_coeur" value="1" <?= $idee["coup_de_coeur"] ? "checked" : "" ?>> Afficher comme coup de cœur</label>

    <p class="actions"><button class="bouton"><?= e($bouton) ?></button> <a href="admin.php">Annuler</a></p>
</form>
