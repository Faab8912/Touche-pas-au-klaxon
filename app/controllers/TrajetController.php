<?php
/**
 * Controller Trajet
 * Gestion des actions sur les trajets
 * 
 * @author Fabrice Manho
 */

require_once __DIR__ . '/../models/Trajet.php';
require_once __DIR__ . '/../../config/database.php';

class TrajetController {
    private $db;
    private $trajet;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->trajet = new Trajet($this->db);
    }
    
    /**
     * Afficher la liste de tous les trajets
     */
    public function index() {
        $trajets = $this->trajet->getAll();
        require_once __DIR__ . '/../views/trajets/index.php';
    }
    
    /**
     * Afficher le détail d'un trajet
     */
    public function show($id) {
        $trajet = $this->trajet->getById($id);
        
        if (!$trajet) {
            $_SESSION['error'] = "Trajet introuvable";
            header('Location: /');
            exit;
        }
        
        require_once __DIR__ . '/../views/trajets/show.php';
    }
    
    /**
     * Afficher le formulaire de création
     */
    public function create() {
        // Vérifier que l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Vous devez être connecté";
            header('Location: /login');
            exit;
        }
        
        // Récupérer les agences pour le formulaire
        $stmt = $this->db->query("SELECT * FROM agences ORDER BY nom");
        $agences = $stmt->fetchAll();
        
        require_once __DIR__ . '/../views/trajets/create.php';
    }
    
    /**
     * Enregistrer un nouveau trajet
     */
    public function store() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Vous devez être connecté";
            header('Location: /login');
            exit;
        }
        
        $this->trajet->agence_depart_id = $_POST['agence_depart_id'];
        $this->trajet->agence_arrivee_id = $_POST['agence_arrivee_id'];
        $this->trajet->date_heure_depart = $_POST['date_heure_depart'];
        $this->trajet->date_heure_arrivee = $_POST['date_heure_arrivee'];
        $this->trajet->places_total = $_POST['places_total'];
        $this->trajet->places_disponibles = $_POST['places_total'];
        $this->trajet->employe_id = $_SESSION['user_id'];
        
        if ($this->trajet->create()) {
            $_SESSION['success'] = "Trajet créé avec succès";
            header('Location: /');
        } else {
            $_SESSION['error'] = "Erreur lors de la création du trajet";
            header('Location: /trajets/create');
        }
        exit;
    }
    
    /**
     * Afficher le formulaire d'édition
     */
    public function edit($id) {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Vous devez être connecté";
            header('Location: /login');
            exit;
        }
        
        $trajet = $this->trajet->getById($id);
        
        if (!$trajet) {
            $_SESSION['error'] = "Trajet introuvable";
            header('Location: /');
            exit;
        }
        
        // Vérifier que c'est bien l'auteur ou un admin
        if ($trajet['employe_id'] != $_SESSION['user_id'] && $_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Vous n'avez pas l'autorisation";
            header('Location: /');
            exit;
        }
        
        // Récupérer les agences
        $stmt = $this->db->query("SELECT * FROM agences ORDER BY nom");
        $agences = $stmt->fetchAll();
        
        require_once __DIR__ . '/../views/trajets/edit.php';
    }
    
    /**
     * Mettre à jour un trajet
     */
    public function update($id) {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Vous devez être connecté";
            header('Location: /login');
            exit;
        }
        
        $this->trajet->id = $id;
        $this->trajet->agence_depart_id = $_POST['agence_depart_id'];
        $this->trajet->agence_arrivee_id = $_POST['agence_arrivee_id'];
        $this->trajet->date_heure_depart = $_POST['date_heure_depart'];
        $this->trajet->date_heure_arrivee = $_POST['date_heure_arrivee'];
        $this->trajet->places_total = $_POST['places_total'];
        $this->trajet->places_disponibles = $_POST['places_disponibles'];
        
        if ($this->trajet->update()) {
            $_SESSION['success'] = "Trajet modifié avec succès";
            header('Location: /trajets/' . $id);
        } else {
            $_SESSION['error'] = "Erreur lors de la modification";
            header('Location: /trajets/edit/' . $id);
        }
        exit;
    }
    
    /**
     * Supprimer un trajet
     */
    public function destroy($id) {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Vous devez être connecté";
            header('Location: /login');
            exit;
        }
        
        $trajet = $this->trajet->getById($id);
        
        if (!$trajet) {
            $_SESSION['error'] = "Trajet introuvable";
            header('Location: /');
            exit;
        }
        
        // Vérifier autorisation
        if ($trajet['employe_id'] != $_SESSION['user_id'] && $_SESSION['role'] != 'admin') {
            $_SESSION['error'] = "Vous n'avez pas l'autorisation";
            header('Location: /');
            exit;
        }
        
        $this->trajet->id = $id;
        
        if ($this->trajet->delete()) {
            $_SESSION['success'] = "Trajet supprimé avec succès";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression";
        }
        
        header('Location: /');
        exit;
    }
}