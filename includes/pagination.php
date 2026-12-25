<?php
// Liens de pages (séance 7). Attend $page et $nbPages, et garde les filtres de l'URL.
$lienPage = fn($numero) => e("?" . http_build_query(["page" => $numero] + $_GET));
?>
<?php if ($nbPages > 1): ?>
    <nav class="pagination" aria-label="Pages">
        <?php if ($page > 1): ?><a href="<?= $lienPage($page - 1) ?>">Précédent</a><?php endif; ?>
        <?php for ($p = 1; $p <= $nbPages; $p++): ?>
            <a href="<?= $lienPage($p) ?>" <?= $p === $page ? 'aria-current="page"' : "" ?>><?= $p ?></a>
        <?php endfor; ?>
        <?php if ($page < $nbPages): ?><a href="<?= $lienPage($page + 1) ?>">Suivant</a><?php endif; ?>
    </nav>
<?php endif; ?>
