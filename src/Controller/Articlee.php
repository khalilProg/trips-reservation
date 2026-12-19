<?php
include_once(__DIR__ . '/../../config/database.php'); // Inclusion de la connexion à la base de données
include_once(__DIR__ . '/../Model/article.php'); // Inclusion du modèle Article
include_once(__DIR__ . '/../Model/themem.php'); // Inclusion du modèle Theme

class ArticlesController {
    private $db;

    public function __construct() {
        try {
            // Utiliser la classe config pour la connexion
            $this->db = config::getConnexion();
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // Liste des Articles
    public function listArticless() {
        $query = "SELECT a.*, t.titre AS theme_titre 
                  FROM articles a
                  LEFT JOIN theme t ON a.id = t.id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ajouter un Article
    public function addArticles($Articles) {
        $query = "INSERT INTO articles (Titre_article, Description_article, Image_article, bibliographie, date_crt, archivage, id)
                  VALUES (:titre, :description, :image, :bibliographie, NOW(), :archivage, :id)";
        $stmt = $this->db->prepare($query);

        $stmt->bindValue(':titre', $Articles->getTitreArticles());
        $stmt->bindValue(':description', $Articles->getDescriptionArticles());
        $stmt->bindValue(':image', $Articles->getImageArticles());
        $stmt->bindValue(':bibliographie', $Articles->getBibliographie());
        $stmt->bindValue(':archivage', $Articles->getArchivage(), PDO::PARAM_INT);
        $stmt->bindValue(':id', $Articles->getIdTheme());

        return $stmt->execute();
    }

    // Modifier un Article
    public function updateArticles($Articles) {
        $query = "UPDATE articles
                  SET Titre_article = :titre, Description_article = :description,
                      Image_article = :image, bibliographie = :bibliographie,
                      date_maj = NOW(), archivage = :archivage, 
                      id = :id 
                  WHERE Id_article = :article_id";
        $stmt = $this->db->prepare($query);

        $stmt->bindValue(':article_id', $Articles->getIdArticles());
        $stmt->bindValue(':titre', $Articles->getTitreArticles());
        $stmt->bindValue(':description', $Articles->getDescriptionArticles());
        $stmt->bindValue(':image', $Articles->getImageArticles());
        $stmt->bindValue(':bibliographie', $Articles->getBibliographie());
        $stmt->bindValue(':archivage', $Articles->getArchivage(), PDO::PARAM_INT);
        $stmt->bindValue(':id', $Articles->getIdTheme());

        return $stmt->execute();
    }

    // Supprimer un Article
    public function deleteArticles($Id_Articles) {
        $query = "DELETE FROM articles WHERE Id_article = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $Id_Articles);
        return $stmt->execute();
    }

    // Obtenir un Article par ID
    public function getArticleById($id) {
        $sql = "SELECT * FROM articles WHERE Id_article = :id";
        try {
            $query = $this->db->prepare($sql);
            $query->bindValue(':id', $id, PDO::PARAM_INT);
            $query->execute();
            return $query->fetch();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // Obtenir des Articles par thème
    public function getArticlessByTheme($id)
    {
        $sql = "SELECT * FROM articles WHERE id = :id        AND archivage = 1";
;
        $db = config::getConnexion();
        $query = $db->prepare($sql);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        try {
            $query->execute();
            return $query->fetchAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}
?>
