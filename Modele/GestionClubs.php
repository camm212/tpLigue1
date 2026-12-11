<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Club
 *
 * @author perso
 */


class GestionClubs {
    private PDO $cnx;
    public function __construct(PDO $cnx) {
        $this->cnx = $cnx;
    }

    function getListClub(): array {
        $res = $this->cnx->query("select * from club");
        $tabResultat = [];
        while ($ligne = $res->fetch()) {
            $tabResultat[] = new Club($ligne['id_club'], $ligne['nom_club'], $ligne['ligue_club']);
        }
        return $tabResultat;
    }

    function getClubById(int $idClub) : Club|null {
        $res = $this->cnx->query("select * from club where id_club=$idClub");
        $club = null;
        if ($res->rowCount()>0){ //ce club existe
            $ligne = $res->fetch();
            $club = new Club($ligne['id_club'],$ligne['nom_club'],$ligne['ligue_club']);
        }
        return $club;
    }


}
