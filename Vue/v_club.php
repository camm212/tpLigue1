<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Liste des Clubs de Ligue 1</h1>
            <p class="text-muted mb-0">Découvrez les clubs disponibles dans l'application.</p>
        </div>
        <a href="/inscription" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Choisir un club favori
        </a>
    </div>

    <?php if (empty($clubs)): ?>
        <div class="alert alert-info">
            Aucun club n'est enregistré pour le moment.
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($clubs as $club): ?>
                <?php
                $logoPath = 'logosClubs/' . $club->getId_club() . '.png';
                ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <?php if (file_exists($logoPath)): ?>
                                <img src="./<?= htmlspecialchars($logoPath, ENT_QUOTES, 'UTF-8') ?>"
                                     alt="Logo <?= htmlspecialchars($club->getNom_club(), ENT_QUOTES, 'UTF-8') ?>"
                                     class="me-3"
                                     style="width: 48px; height: 48px; object-fit: contain;">
                            <?php else: ?>
                                <i class="bi bi-shield-shaded text-primary fs-1 me-3"></i>
                            <?php endif; ?>

                            <div>
                                <h5 class="card-title mb-1">
                                    <?= htmlspecialchars($club->getNom_club(), ENT_QUOTES, 'UTF-8') ?>
                                </h5>
                                <p class="card-text text-muted mb-0">
                                    <i class="bi bi-award"></i>
                                    <?= htmlspecialchars($club->getLigue_club(), ENT_QUOTES, 'UTF-8') ?>
                                  </p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>