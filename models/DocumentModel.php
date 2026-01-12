<?php
/**
 * Modèle pour la gestion des documents
 */

class DocumentModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getPdo();
    }
    
    /**
     * Récupère tous les documents d'un dossier
     */
    public function getByDossier($dossierId) {
        $stmt = $this->db->prepare("
            SELECT d.*, u.nom as uploaded_by_nom, u.prenom as uploaded_by_prenom
            FROM documents d
            LEFT JOIN users u ON d.uploaded_by = u.id
            WHERE d.dossier_id = ?
            ORDER BY d.created_at DESC
        ");
        $stmt->execute([$dossierId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère un document par ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT d.*, dos.numero_dossier
            FROM documents d
            LEFT JOIN dossiers dos ON d.dossier_id = dos.id
            WHERE d.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Crée un document
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO documents (
                dossier_id, nom_fichier, nom_original, chemin_fichier,
                type_mime, taille_fichier, description, uploaded_by
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['dossier_id'],
            $data['nom_fichier'],
            $data['nom_original'],
            $data['chemin_fichier'],
            $data['type_mime'],
            $data['taille_fichier'],
            $data['description'] ?? null,
            $data['uploaded_by']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Supprime un document
     */
    public function delete($id) {
        // Récupérer le chemin du fichier avant suppression
        $document = $this->getById($id);
        
        if ($document) {
            $stmt = $this->db->prepare("DELETE FROM documents WHERE id = ?");
            $result = $stmt->execute([$id]);
            
            // Supprimer le fichier physique
            if ($result && file_exists($document['chemin_fichier'])) {
                unlink($document['chemin_fichier']);
            }
            
            return $result;
        }
        
        return false;
    }
    
    /**
     * Compte les documents d'un dossier
     */
    public function countByDossier($dossierId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total
            FROM documents
            WHERE dossier_id = ?
        ");
        $stmt->execute([$dossierId]);
        return $stmt->fetch()['total'];
    }
}

