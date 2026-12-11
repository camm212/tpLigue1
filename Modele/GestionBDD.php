
<?php

class GestionBDD {

    private string $user;
    private string $pass;
    private string $dsn;
    private string $db;

    private ?PDO $cnx = null;

    public function __construct(
        string $db,
        string $user = 'postgres',
        string $pass = 'postgres'
    ) {
        $this->user = $user;
        $this->pass = $pass;
        $this->db = $db;

        $this->dsn = "pgsql:host=localhost;port=5432;dbname=$db";
    }

    public function connect(): PDO {
        try {

            $this->cnx = new PDO(
                $this->dsn,
                $this->user,
                $this->pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            return $this->cnx;

        } catch (PDOException $e) {

            die("Erreur de connexion à la base de données : "
                . $e->getMessage());

        }
    }
}
