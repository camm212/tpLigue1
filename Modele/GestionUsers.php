<?php

class GestionUsers {

    private PDO $cnx;

    public function __construct(PDO $cnx) {
        $this->cnx = $cnx;
        $this->cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Insère un utilisateur.
     * @return string|false l'id du nouvel utilisateur, ou false en cas d'échec (ex : mail déjà utilisé)
     */
    public function insertUser(User $u) {
        try {
            $id_club = $u->getClubFavori()->getId_club();
            $nom = $u->getNom_uti();
            $prenom = $u->getPrenom_uti();
            $sexe = $u->getSexe_uti();
            $pass = $u->getPassword_uti();
            $mail = $u->getMail_uti();

            $stmt = $this->cnx->prepare(
                "insert into utilisateur values(default, :club, :nom, :prenom, :sexe, :pass, now(), '', :mail)"
            );
            $stmt->execute([
                'club'   => $id_club,
                'nom'    => $nom,
                'prenom' => $prenom,
                'sexe'   => $sexe,
                'pass'   => $pass,
                'mail'   => $mail,
            ]);

            return $this->cnx->lastInsertId();
        } catch (PDOException $ex) {
            // print_r($ex);
            return false;
        }
    }

    /**
     * Vérifie le mail et le mot de passe (hashé en base).
     */
    public function checkConnexion(string $mail, string $pass): bool {
        $stmt = $this->cnx->prepare("select * from utilisateur where mail_uti = :mail");
        $stmt->execute(['mail' => $mail]);

        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return password_verify($pass, $row['password_uti']);
        }
        return false;
    }

    /**
     * Met à jour le chemin de la photo de profil.
     */
    public function updatePhotoProfilUser(string $newCheminPhoto, int $idUser): bool {
        try {
            $stmt = $this->cnx->prepare("update utilisateur set image_uti = :photo where id_uti = :id");
            return $stmt->execute([
                'photo' => $newCheminPhoto,
                'id'    => $idUser,
            ]);
        } catch (PDOException $ex) {
            // print_r($ex);
            return false;
        }
    }
    public function getInfosByMail(string $mail) {
        $stmt = $this->cnx->prepare("select * from utilisateur where mail_uti = :mail");
        $stmt->execute(['mail' => $mail]);
        return $stmt->fetch(PDO::FETCH_ASSOC); // tableau, ou false si aucun utilisateur
    }
}