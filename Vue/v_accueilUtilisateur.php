<?php
$u = $_SESSION['user'];
$initiales = strtoupper(substr($u['prenom'], 0, 1) . substr($u['nom'], 0, 1));
?>
<div class="container py-5">

    <!-- Bandeau de bienvenue -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 d-flex align-items-center flex-wrap gap-3">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                 style="width: 72px; height: 72px; font-size: 1.6rem;">
                <?= htmlspecialchars($initiales) ?>
            </div>
            <div class="flex-grow-1">
                <h2 class="h3 mb-1">Bienvenue, <?= htmlspecialchars($u['prenom']) ?> !</h2>
                <p class="text-muted mb-0"><?= htmlspecialchars($u['mail']) ?></p>
            </div>
            <a class="btn btn-outline-danger" href="/deconnexion">Déconnexion</a>
        </div>
    </div>

    <!-- Raccourcis -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="h5 card-title">Liste des clubs</h3>
                    <p class="card-text text-muted">Parcourez tous les clubs de Ligue 1.</p>
                    <a href="/clubs" class="btn btn-primary">Voir les clubs</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="h5 card-title">Mon profil</h3>
                    <p class="card-text text-muted">Consultez et modifiez vos informations.</p>
                    <a href="#" class="btn btn-outline-primary disabled">Bientôt disponible</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="h5 card-title">Mes abonnements</h3>
                    <p class="card-text text-muted">Gérez les clubs dont vous suivez les news.</p>
                    <a