<div class="container mt-4">
    <?php if ($article): ?>
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="card-title"><?= htmlspecialchars($article['titre_art']) ?></h2>
                <p class="text-muted">Publié le <?= htmlspecialchars($article['date_art']) ?></p>
                <div class="card-text">
                    <?= $article['contenu_art'] ?>
                </div>
            </div>
        </div>

        <h4>Cet article vous a plu ? Commentez-le</h4>
        <form method="POST" action="/news" class="mb-4">
            <div class="mb-3">
                <label for="auteur" class="form-label">Nom du commentateur</label>
                <input type="text" class="form-control" id="auteur" name="auteur" required>
            </div>
            <div class="mb-3">
                <label for="commentaire" class="form-label">Votre commentaire</label>
                <textarea class="form-control" id="commentaire" name="commentaire" rows="3" required></textarea>
            </div>
            <button type="submit" name="commenter" class="btn btn-primary">Commenter</button>
        </form>

        <h5>Commentaires (<?= count($commentaires) ?>)</h5>
        <?php if (empty($commentaires)): ?>
            <p class="text-muted">Aucun commentaire pour le moment.</p>
        <?php else: ?>
            <?php foreach ($commentaires as $com): ?>
                <div class="border rounded p-3 mb-2">
                    <strong><?= $com['auteur_com'] ?></strong>
                    <small class="text-muted">— <?= htmlspecialchars($com['date_com']) ?></small>
                    <p class="mb-0 mt-1"><?= nl2br($com['contenu_com']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-warning">Article introuvable en base de données.</div>
    <?php endif; ?>
</div>