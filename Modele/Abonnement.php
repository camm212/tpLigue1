<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Abonnement
 *
 * @author perso
 */
class Abonnement {
    //put your code here
    private int $id_uti;
    private int $id_club;
    
    public function __construct(int $id_uti, int $id_club) {
        $this->id_uti = $id_uti;
        $this->id_club = $id_club;
    }
    
    public function getId_uti(): int {
        return $this->id_uti;
    }

    public function getId_club(): int {
        return $this->id_club;
    }

    public function setId_uti(int $id_uti): void {
        $this->id_uti = $id_uti;
    }

    public function setId_club(int $id_club): void {
        $this->id_club = $id_club;
    }



}
