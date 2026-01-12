<?php
/**
 * Modèle pour la gestion des clients
 */

class ClientModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getPdo();
    }
    
    /**
     * Récupère tous les clients
     */
    public function getAll($filters = []) {
        $sql = "
            SELECT c.*, u.nom as created_by_nom, u.prenom as created_by_prenom
            FROM clients c
            LEFT JOIN users u ON c.created_by = u.id
            WHERE 1=1
        ";
        $params = [];
        
        if (!empty($filters['type'])) {
            $sql .= " AND c.type_client = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (c.nom LIKE ? OR c.prenom LIKE ? OR c.raison_sociale LIKE ? OR c.email LIKE ?)";
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }
        
        $sql .= " ORDER BY c.nom, c.raison_sociale";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère un client par ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.nom as created_by_nom, u.prenom as created_by_prenom
            FROM clients c
            LEFT JOIN users u ON c.created_by = u.id
            WHERE c.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Crée un client
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO clients (
                type_client, nom, prenom, raison_sociale, email, telephone,
                adresse, ville, code_postal, pays, numero_siret, notes, created_by
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['type_client'],
            $data['nom'] ?? null,
            $data['prenom'] ?? null,
            $data['raison_sociale'] ?? null,
            $data['email'] ?? null,
            $data['telephone'] ?? null,
            $data['adresse'] ?? null,
            $data['ville'] ?? null,
            $data['code_postal'] ?? null,
            $data['pays'] ?? 'France',
            $data['numero_siret'] ?? null,
            $data['notes'] ?? null,
            $data['created_by']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Met à jour un client
     */
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE clients SET
                type_client = ?,
                nom = ?,
                prenom = ?,
                raison_sociale = ?,
                email = ?,
                telephone = ?,
                adresse = ?,
                ville = ?,
                code_postal = ?,
                pays = ?,
                numero_siret = ?,
                notes = ?
            WHERE id = ?
        ");
        
        return $stmt->execute([
            $data['type_client'],
            $data['nom'] ?? null,
            $data['prenom'] ?? null,
            $data['raison_sociale'] ?? null,
            $data['email'] ?? null,
            $data['telephone'] ?? null,
            $data['adresse'] ?? null,
            $data['ville'] ?? null,
            $data['code_postal'] ?? null,
            $data['pays'] ?? 'France',
            $data['numero_siret'] ?? null,
            $data['notes'] ?? null,
            $id
        ]);
    }
    
    /**
     * Supprime un client
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM clients WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Récupère les dossiers d'un client
     */
    public function getDossiers($clientId) {
        $stmt = $this->db->prepare("
            SELECT d.*, u.nom as avocat_nom, u.prenom as avocat_prenom
            FROM dossiers d
            LEFT JOIN users u ON d.avocat_id = u.id
            WHERE d.client_id = ?
            ORDER BY d.date_ouverture DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Compte le nombre de clients
     */
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM clients");
        return $stmt->fetch()['total'];
    }
}

