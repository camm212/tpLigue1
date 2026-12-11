<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of GestionAbonnements
 *
 * @author perso
 */
class GestionAbonnements {

    //put your code here
    private PDO $cnx;

    public function __construct(PDO $cnx) {
        $this->cnx = $cnx;
    }

    public function insertAbonnement(Abonnement $a) {
        try {
            $statement = "insert into s_abonner values(".$a->getId_uti()  . "," .  $a->getId_club() . ")";

            $this->cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->cnx->exec($statement);
            $lastRow = $this->cnx->lastInsertId();
            return $lastRow;
        } catch (PDOException $ex) {
            print_r($ex);
            return false;
        }
    }

}
