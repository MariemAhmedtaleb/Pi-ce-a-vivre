<?php // Une idée dans une grille. Attend la variable $idee. ?>
<a class="carte" href="idee.php?id=<?= $idee["id"] ?>">
    <img src="images/<?= e($idee["image"]) ?>" alt="" width="400" height="300" loading="lazy">
    <span class="palette">
        <?php foreach (["couleur1", "couleur2", "couleur3"] as $c): ?><i style="background: <?= e($idee[$c]) ?>"></i><?php endforeach; ?>
    </span>
    <?php if ($idee["coup_de_coeur"]): ?><span class="coeur">Coup de cœur</span><?php endif; ?>
    <strong><?= e($idee["titre"]) ?></strong>
    <span class="discret"><?= e($idee["piece"]) ?>, <?= prix($idee["budget"]) ?></span>
</a>
