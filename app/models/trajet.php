<?php
/**
 * Model Trajet
 * Gestion des trajets de covoiturage
 * 
 * @author Fabrice Manho
 */

class Trajet {
    private $conn;
    private $table = 'trajets';
    
    public $id;
    public $agence_depart_id;
    public $agence_arrivee_id;
    public $date_heure_depart;
    public $date_heure_arrivee;
    public $places_total;
    public $places_disponibles;
    public $employe_id;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Récupérer tous les trajets avec les noms des agences
     */
    public function getAll() {
        $query = "SELECT 
                    t.*,
                    ad.nom as agence_depart,
                    aa.nom as agence_arrivee,
                    e.nom as employe_nom,
                    e.prenom as employe_prenom
                  FROM " . $this->table . " t
                  LEFT JOIN agences ad ON t.agence_depart_id = ad.id
                  LEFT JOIN agences aa ON t.agence_arrivee_id = aa.id
                  LEFT JOIN employes e ON t.employe_id = e.id
                  ORDER BY t.date_heure_depart ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Récupérer un trajet par son ID
     */
    public function getById($id) {
        $query = "SELECT 
                    t.*,
                    ad.nom as agence_depart,
                    aa.nom as agence_arrivee,
                    e.nom as employe_nom,
                    e.prenom as employe_prenom,
                    e.telephone as employe_telephone,
                    e.email as employe_email
                  FROM " . $this->table . " t
                  LEFT JOIN agences ad ON t.agence_depart_id = ad.id
                  LEFT JOIN agences aa ON t.agence_arrivee_id = aa.id
                  LEFT JOIN employes e ON t.employe_id = e.id
                  WHERE t.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Créer un nouveau trajet
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  (agence_depart_id, agence_arrivee_id, date_heure_depart, 
                   date_heure_arrivee, places_total, places_disponibles, employe_id)
                  VALUES 
                  (:agence_depart_id, :agence_arrivee_id, :date_heure_depart,
                   :date_heure_arrivee, :places_total, :places_disponibles, :employe_id)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':agence_depart_id', $this->agence_depart_id);
        $stmt->bindParam(':agence_arrivee_id', $this->agence_arrivee_id);
        $stmt->bindParam(':date_heure_depart', $this->date_heure_depart);
        $stmt->bindParam(':date_heure_arrivee', $this->date_heure_arrivee);
        $stmt->bindParam(':places_total', $this->places_total);
        $stmt->bindParam(':places_disponibles', $this->places_disponibles);
        $stmt->bindParam(':employe_id', $this->employe_id);
        
        return $stmt->execute();
    }
    
    /**
     * Modifier un trajet
     */
    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET agence_depart_id = :agence_depart_id,
                      agence_arrivee_id = :agence_arrivee_id,
                      date_heure_depart = :date_heure_depart,
                      date_heure_arrivee = :date_heure_arrivee,
                      places_total = :places_total,
                      places_disponibles = :places_disponibles
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':agence_depart_id', $this->agence_depart_id);
        $stmt->bindParam(':agence_arrivee_id', $this->agence_arrivee_id);
        $stmt->bindParam(':date_heure_depart', $this->date_heure_depart);
        $stmt->bindParam(':date_heure_arrivee', $this->date_heure_arrivee);
        $stmt->bindParam(':places_total', $this->places_total);
        $stmt->bindParam(':places_disponibles', $this->places_disponibles);
        
        return $stmt->execute();
    }
    
    /**
     * Supprimer un trajet
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }
}