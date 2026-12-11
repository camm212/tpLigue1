<?php

require './Autoloader.php';
Autoloader::register();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$BDD = new GestionBDD('ligue1');
$cnx = $BDD->connect();

$gu = new GestionUsers($cnx);
$gc = new GestionClubs($cnx);

// ---------------------------------------------------------------
// Récupération des données du formulaire
// (même si le HTML/JS vérifie, ces vérifications peuvent être contournées : F12)
// ---------------------------------------------------------------
$nom        = trim($_REQUEST['nom'] ?? '');
$prenom     = trim($_REQUEST['prenom'] ?? '');
$mail       = trim($_REQUEST['mail'] ?? '');
$pass       = $_REQUEST['pass'] ?? '';
$sexe       = $_REQUEST['sexe'] ?? '';
$clubFavori = (int) ($_REQUEST['favori'] ?? 0);   // 0 si conversion impossible

// ---------------------------------------------------------------
// Vérification : $isFormValid vaut true, ou un tableau champ => message d'erreur
// ---------------------------------------------------------------
$isFormValid = checkFormulaire($nom, $prenom, $mail, $pass, $sexe, $clubFavori, $gc);

if ($isFormValid !== true) {
    redirectEchec($isFormValid);
}

// ---------------------------------------------------------------
// Création de l'utilisateur
// ---------------------------------------------------------------
$club = $gc->getClubById($clubFavori);          // objet Club (vérifié non null par checkFormulaire)
$passHash = password_hash($pass, PASSWORD_DEFAULT);

$u = new User(0, $club, $nom, $prenom, $sexe, $passHash, '', '', $mail, []);
$id_user = $gu->insertUser($u);

if (!$id_user) {
    // Échec de l'insertion : normalement un mail déjà utilisé
    redirectEchec(['mail' => "Ce mail est déjà utilisé."]);
}

// ---------------------------------------------------------------
// Abonnements aux news (facultatif)
// ---------------------------------------------------------------
if (isset($_REQUEST['news']) && is_array($_REQUEST['news']) && count($_REQUEST['news']) > 0) {
    $ga = new GestionAbonnements($cnx);
    foreach ($_REQUEST['news'] as $idNews) {
        $a = new Abonnement($id_user, (int) $idNews);
        $ga->insertAbonnement($a);
    }
} else {
    echo "<br> News non remplies. Vous pourrez modifier cela ultérieurement.";
}

// ---------------------------------------------------------------
// Photo de profil (facultative)
// Un fichier se teste avec $_FILES, pas avec $_REQUEST
// (le <form> doit avoir enctype="multipart/form-data")
// ---------------------------------------------------------------
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {

    $extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($extension, $extensionsAutorisees, true)) {
        redirectEchec(['photo' => "Format de photo non autorisé (jpg, jpeg, png, gif, webp)."]);
    }

    $uploaddir  = './photosProfils/';
    $uploadfile = $uploaddir . $id_user . '.' . $extension;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadfile)) {
        $gu->updatePhotoProfilUser($uploadfile, $id_user);
        redirectSuccess();
    } else {
        redirectEchec(['photo' => "La photo de profil n'a pas pu être téléchargée."]);
    }
} else {
    echo "<br> Photo de profil non choisie. Vous pourrez modifier cela ultérieurement.";
    redirectSuccess();
}


// ===============================================================
// Fonctions
// ===============================================================

function redirectEchec(array $erreurs): void {
    // On garde les données saisies pour pré-remplir le formulaire
    $_SESSION['data'] = $_REQUEST;
    $_SESSION['erreurs'] = $erreurs;

    echo "<br>Une ou plusieurs erreurs se sont produites :<br><b>";
    foreach ($erreurs as $message) {
        echo htmlspecialchars($message) . "<br>";
    }
    echo "</b><br> Cliquez sur le bouton ci-dessous pour revenir au formulaire.";
    echo "<button onclick='retourEnArriere()'>Retour en arrière</button>";
    echo "<script>function retourEnArriere() { window.location.href = '/checkInscription'; }</script>";
    exit();
}

function redirectSuccess(): void {
    unset($_SESSION['data'], $_SESSION['erreurs']);

    echo "<br> Votre compte utilisateur est maintenant créé.";
    echo "<button onclick='retourEnArriere()'>Retour accueil</button>";
    echo "<script>function retourEnArriere() { window.location.href = '/'; }</script>";
    // header("refresh:20; url=/");
    exit();
}

function checkName(string $nom, array &$errors): bool {
    // champ vide, ou pas au moins 6 lettres majuscules
    if ($nom === '') {
        $errors['nom'] = "Le champ nom ne peut pas être vide.";
        return false;
    }
    if (!preg_match("/^[A-Z]{6,}$/", $nom)) {
        $errors['nom'] = "Le champ nom doit contenir 6 lettres au minimum, uniquement des majuscules.";
        return false;
    }
    return true;
}

function checkSurname(string $prenom, array &$errors): bool {
    // champ vide, ou moins de 6 lettres (majuscules ou minuscules)
    if ($prenom === '') {
        $errors['prenom'] = "Le champ prénom ne peut pas être vide.";
        return false;
    }
    if (strlen($prenom) < 6) {
        $errors['prenom'] = "Le champ prénom doit contenir au moins 6 lettres.";
        return false;
    }
    return true;
}

function checkMail(string $mail, array &$errors): bool {
    if ($mail === '') {
        $errors['mail'] = "Le champ mail ne peut pas être vide.";
        return false;
    }
    if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        $errors['mail'] = "L'adresse mail n'est pas valide.";
        return false;
    }
    return true;
}

function checkPass(string $pass, array &$errors): bool {
    if ($pass === '') {
        $errors['pass'] = "Le mot de passe ne peut pas être vide.";
        return false;
    }
    // à adapter selon la règle demandée dans ton TP
    if (strlen($pass) < 6) {
        $errors['pass'] = "Le mot de passe doit contenir au moins 6 caractères.";
        return false;
    }
    return true;
}

function checkSexe(string $sexe, array &$errors): bool {
    if ($sexe === '') {
        $errors['sexe'] = "Veuillez choisir un sexe.";
        return false;
    }
    return true;
}

function checkClub(int $clubFavori, GestionClubs $gc, array &$errors): bool {
    if ($clubFavori <= 0 || $gc->getClubById($clubFavori) === null) {
        $errors['favori'] = "Veuillez choisir un club favori valide.";
        return false;
    }
    return true;
}

/**
 * @return true|array true si le formulaire est valide, sinon le tableau des erreurs
 */
function checkFormulaire($nom, $prenom, $mail, $pass, $sexe, $clubFavori, GestionClubs $gc) {
    $errors = [];

    // on appelle tout (sans court-circuit) pour remonter toutes les erreurs d'un coup
    checkName($nom, $errors);
    checkSurname($prenom, $errors);
    checkMail($mail, $errors);
    checkPass($pass, $errors);
    checkSexe($sexe, $errors);
    checkClub($clubFavori, $gc, $errors);

    return empty($errors) ? true : $errors;
}