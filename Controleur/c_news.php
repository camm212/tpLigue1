<?php

require_once './Autoloader.php';
Autoloader::register();

$BDD = new GestionBDD('ligue1');
$cnx = $BDD->connect();
$ga  = new GestionArticles($cnx);

$idArticle = 1; // Un seul article pour commencer comme demandé dans le TP

// Traitement de l'ajout d'un commentaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commenter'])) {
    $auteur  = trim($_POST['auteur'] ?? '');
    $contenu = trim($_POST['commentaire'] ?? '');

    if ($auteur !== '' && $contenu !== '') {
        // Version sécurisée contre les failles XSS (retire htmlspecialchars si tu veux d'abord tester les attaques XSS du TP)
        $auteurSafe  = htmlspecialchars($auteur, ENT_QUOTES, 'UTF-8');
        $contenuSafe = htmlspecialchars($contenu, ENT_QUOTES, 'UTF-8');

        $ga->insertCommentaire($auteurSafe, $contenuSafe, $idArticle);
    }
}

$article      = $ga->getArticleById($idArticle);
$commentaires = $ga->getCommentairesByArticle($idArticle);

require './Vue/v_news.php';