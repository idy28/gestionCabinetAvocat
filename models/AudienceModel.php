<?php
/**
 * Modèle pour la gestion des audiences
 */

class AudienceModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getPdo();
    }
    
    /**
     * Récupère toutes les audiences
     */
    public function getAll($filters = []) {
        $sql = "
            SELECT a.*, 
                   d.numero_dossier, d.titre as dossier_titre,
                   c.nom as client_nom, c.prenom as client_prenom, c.raison_sociale as client_raison,
                   u.nom as created_by_nom, u.prenom as created_by_prenom
            FROM audiences a
            LEFT JOIN dossiers d ON a.dossier_id = d.id
            LEFT JOIN clients c ON d.client_id = c.id
            LEFT JOIN users u ON a.created_by = u.id
            WHERE 1=1
        ";
        $params = [];
        
        if (!empty($filters['statut'])) {
            $sql .= " AND a.statut = ?";
            $params[] = $filters['statut'];
        }
        
        if (!empty($filters['dossier_id'])) {
            $sql .= " AND a.dossier_id = ?";
            $params[] = $filters['dossier_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(a.date_audience) >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(a.date_audience) <= ?";
            $params[] = $filters['date_to'];
        }
        
        $sql .= " ORDER BY a.date_audience DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère une audience par ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT a.*, 
                   d.numero_dossier, d.titre as dossier_titre,
                   c.nom as client_nom, c.prenom as client_prenom, c.raison_sociale as client_raison
            FROM audiences a
            LEFT JOIN dossiers d ON a.dossier_id = d.id
            LEFT JOIN clients c ON d.client_id = c.id
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Crée une audience
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO audiences (
                dossier_id, date_audience, lieu, tribunal, juge,
                type_audience, description, statut, created_by
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['dossier_id'],
            $data['date_audience'],
            $data['lieu'],
            $data['tribunal'] ?? null,
            $data['juge'] ?? null,
            $data['type_audience'] ?? null,
            $data['description'] ?? null,
            $data['statut'] ?? 'planifiee',
            $data['created_by']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Met à jour une audience
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        $allowedFields = ['dossier_id', 'date_audience', 'lieu', 'tribunal', 'juge',
                         'type_audience', 'description', 'resultat', 'statut', 'rappel_envoye'];
        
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
        $sql = "UPDATE audiences SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($values);
    }
    
    /**
     * Supprime une audience
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM audiences WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Récupère les audiences à venir
     */
    public function getUpcoming($limit = 10) {
        $stmt = $this->db->prepare("
            SELECT a.*, 
                   d.numero_dossier, d.titre as dossier_titre,
                   c.nom as client_nom, c.prenom as client_prenom, c.raison_sociale as client_raison
            FROM audiences a
            LEFT JOIN dossiers d ON a.dossier_id = d.id
            LEFT JOIN clients c ON d.client_id = c.id
            WHERE a.date_audience >= NOW() 
            AND a.statut = 'planifiee'
            ORDER BY a.date_audience ASC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Compte les audiences à venir
     */
    public function countUpcoming() {
        $stmt = $this->db->query("
            SELECT COUNT(*) as total
            FROM audiences
            WHERE date_audience >= NOW() 
            AND statut = 'planifiee'
        ");
        return $stmt->fetch()['total'];
    }
}

