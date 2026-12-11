<?php

include_once './Modele/GestionUsers.php';
include_once './Modele/GestionClubs.php'; 
include_once './Modele/GestionBDD.php'; 
include_once './Modele/Club.php';
include_once './Modele/User.php';


$BDD = new GestionBDD('ligue1');
$cnx = $BDD->connect();

if( ! isset($_POST["valider"]))  {  //Premier chargement du formulaire
    $gc = new GestionClubs($cnx);
    $listeDesClubs = $gc->getListClub();

    include_once './Vue/v_inscription.php';
}else{      //le formulaire vient d'être valider
    include_once './Controleur/c_traiterInscription.php';
}
