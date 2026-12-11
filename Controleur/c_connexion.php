<?php

include_once './Modele/GestionClubs.php';
include_once './Modele/Club.php';
include_once './Modele/GestionBDD.php';
include_once './Modele/GestionUsers.php';
include_once __DIR__ . '/c_captcha.php';

$BDD = new GestionBDD('ligue1');
$cnx = $BDD->connect();
// avant : echo "<br><b>Captcha incorrect.</b><br>";
$erreur = "Captcha incorrect.";

// avant : echo "<br><b>Identifiant ou mot de passe incorrect.</b><br>";
$erreur = "Identifiant ou mot de passe incorrect.";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_POST['verifier'])) { // premier chargement du formulaire

    $questionCaptcha = genererCaptcha();
    include_once './Vue/v_connexion.php';

} else {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!verifierCaptcha($_POST['captcha'] ?? '')) {
        echo "<br><b>Captcha incorrect.</b><br>";
        $questionCaptcha = genererCaptcha();
        include_once './Vue/v_connexion.php';
    } else {
        $gu = new GestionUsers($cnx);
        $infos = $gu->getInfosByMail($login);

        if ($infos && password_verify($password, $infos['password_uti'])) {
            $_SESSION['user'] = [
                'id'     => $infos['id_uti'],
                'nom'    => $infos['nom_uti'],
                'prenom' => $infos['prenom_uti'],
                'mail'   => $infos['mail_uti'],
            ];
            include_once './Vue/v_accueilUtilisateur.php';
        } else {
            echo "<br><b>Identifiant ou mot de passe incorrect.</b><br>";
            $questionCaptcha = genererCaptcha();
            include_once './Vue/v_connexion.php';
        }
    }
}