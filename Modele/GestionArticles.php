<?php

class GestionArticles {
    private PDO $cnx;

    public function __construct(PDO $cnx) {
        $this->cnx = $cnx;
    }

    public function getArticleById(int $id): ?array {
        $stmt = $this->cnx->prepare("SELECT * FROM article WHERE id_art = :id");
        $stmt->execute([':id' => $id]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC);
        return $article ?: null;
    }

    public function getCommentairesByArticle(int $idArticle): array {
        $stmt = $this->cnx->prepare("SELECT * FROM commentaire WHERE id_art = :id ORDER BY date_com DESC");
        $stmt->execute([':id' => $idArticle]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertCommentaire(string $auteur, string $contenu, int $idArticle): bool {
        $stmt = $this->cnx->prepare(
            "INSERT INTO commentaire (auteur_com, contenu_com, id_art) VALUES (:auteur, :contenu, :id_art)"
        );
        return $stmt->execute([
            ':auteur'  => $auteur,
            ':contenu' => $contenu,
            ':id_art'  => $idArticle
        ]);
    }
}