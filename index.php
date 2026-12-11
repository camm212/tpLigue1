<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>FFF_SIO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU"
          crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>

    <link href="./CSS/valdation.css" rel="stylesheet" type="text/css"/>
</head>
<body>
<?php
include_once './Router.php';
include './menu.php';

// Créez une instance du routeur
$router = new Router();

// Ajoutez des routes
$router->addRoute('/', 'Controleur/c_acceuil.php');
$router->addRoute('/inscription', 'Controleur/c_inscription.php');
$router->addRoute('/clubs', 'Controleur/c_clubs.php');
$router->addRoute('/checkInscription', 'Controleur/c_traiterInscription.php');
$router->addRoute('/gestionMdp', 'TESTMDP/gestionMotDePasse.php');
$router->addRoute('/connexion', 'Controleur/c_connexion.php');
$router->addRoute('/news', 'Controleur/c_news.php');

// Récupération de l'URL demandée
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

// Traitez la demande
$router->execute($url);
?>
</body>
</html>