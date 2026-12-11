<?php

/**
 * Description of Club
 *
 * @author perso
 */

class Club {
    //put your code here
   private int $id_club;
   private string $nom_club;
   private string $ligue_club;
   
   public function __construct(int $id_club, string $nom_club, string $ligue_club) {
       $this->id_club = $id_club;
       $this->nom_club = $nom_club;
       $this->ligue_club = $ligue_club;
   }

   public function getId_club(): int {
       return $this->id_club;
   }

   public function getNom_club(): string {
       return $this->nom_club;
   }

   public function getLigue_club(): string {
       return $this->ligue_club;
   }

   public function setId_club(int $id_club): void {
       $this->id_club = $id_club;
   }

   public function setNom_club(string $nom_club): void {
       $this->nom_club = $nom_club;
   }

   public function setLigue_club(string $ligue_club): void {
       $this->ligue_club = $ligue_club;
   }

    public function getAnneeClub(): int
    {
        return $this->annee_club;
    }

    public function setAnneeClub(int $annee_club): void
    {
        $this->annee_club = $annee_club;
    }


   
   
}
