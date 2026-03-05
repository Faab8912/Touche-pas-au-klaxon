<?php
/**
 * Controller Authentification
 * Gestion du login et logout
 * 
 * @author Fabrice Manho
 */

require_once __DIR__ . '/../../config/database.php';

class AuthController {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    /**
     * Gérer la connexion
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Validation
            if (empty($email) || empty($password)) {
                $_SESSION['error'] = "Tous les champs sont requis";
                header('Location: /login');
                exit;
            }
            
            // Rechercher l'utilisateur
            $query = "SELECT * FROM employes WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            $user = $stmt->fetch();
            
            // Vérifier le mot de passe
            if ($user && password_verify($password, $user['mot_de_passe'])) {
                // Connexion réussie
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
                $_SESSION['success'] = "Bienvenue " . $user['prenom'] . " " . $user['nom'];
                header('Location: /');
                exit;
            } else {
                // Échec de connexion
                $_SESSION['error'] = "Email ou mot de passe incorrect";
                header('Location: /login');
                exit;
            }
        }
    }
    
    /**
     * Déconnexion
     */
    public function logout() {
        session_destroy();
        header('Location: /');
        exit;
    }
}