<?php
/**
 * Configuration de la connexion à la base de données
 * 
 * @author Fabrice Manho
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'touche_pas_au_klaxon';
    private $username = 'root';
    private $password = ''; // Ton mot de passe MySQL ici
    private $conn = null;
    
    public function getConnection() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Erreur de connexion: " . $e->getMessage();
            die();
        }
        
        return $this->conn;
    }
}