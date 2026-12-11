<?php

require_once './Autoloader.php';
Autoloader::register();

$BDD = new GestionBDD('ligue1');
$cnx = $BDD->connect();

$gc = new GestionClubs($cnx);
$clubs = $gc->getListClub();

require './Vue/v_club.php';