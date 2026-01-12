<?php
/**
 * Modèle pour la gestion des dossiers
 */

class DossierModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getPdo();
    }
    
    /**
     * Récupère tous les dossiers
     */
    public function getAll($filters = []) {
        $sql = "
            SELECT d.*, 
                   c.nom as client_nom, c.prenom as client_prenom, c.raison_sociale as client_raison,
                   u.nom as avocat_nom, u.prenom as avocat_prenom
            FROM dossiers d
            LEFT JOIN clients c ON d.client_id = c.id
            LEFT JOIN users u ON d.avocat_id = u.id
            WHERE 1=1
        ";
        $params = [];
        
        if (!empty($filters['statut'])) {
            $sql .= " AND d.statut = ?";
            $params[] = $filters['statut'];
        }
        
        if (!empty($filters['type'])) {
            $sql .= " AND d.type_dossier = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['avocat_id'])) {
            $sql .= " AND d.avocat_id = ?";
            $params[] = $filters['avocat_id'];
        }
        
        if (!empty($filters['client_id'])) {
            $sql .= " AND d.client_id = ?";
            $params[] = $filters['client_id'];
        }
        
        $sql .= " ORDER BY d.date_ouverture DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère un dossier par ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT d.*, 
                   c.nom as client_nom, c.prenom as client_prenom, c.raison_sociale as client_raison,
                   u.nom as avocat_nom, u.prenom as avocat_prenom
            FROM dossiers d
            LEFT JOIN clients c ON d.client_id = c.id
            LEFT JOIN users u ON d.avocat_id = u.id
            WHERE d.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Crée un dossier
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO dossiers (
                numero_dossier, client_id, avocat_id, type_dossier,
                titre, description, statut, date_ouverture, montant_honoraires
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['numero_dossier'],
            $data['client_id'],
            $data['avocat_id'],
            $data['type_dossier'],
            $data['titre'],
            $data['description'] ?? null,
            $data['statut'] ?? 'en_cours',
            $data['date_ouverture'],
            $data['montant_honoraires'] ?? 0.00
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Met à jour un dossier
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        $allowedFields = ['client_id', 'avocat_id', 'type_dossier', 'titre', 'description', 
                         'statut', 'date_ouverture', 'date_cloture', 'montant_honoraires'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        $sql = "UPDATE dossiers SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($values);
    }
    
    /**
     * Supprime un dossier
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM dossiers WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Compte les dossiers par statut
     */
    public function countByStatut() {
        $stmt = $this->db->query("
            SELECT statut, COUNT(*) as total
            FROM dossiers
            GROUP BY statut
        ");
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère les dossiers en cours
     */
    public function getEnCours() {
        $stmt = $this->db->query("
            SELECT COUNT(*) as total
            FROM dossiers
            WHERE statut = 'en_cours'
        ");
        return $stmt->fetch()['total'];
    }
}

