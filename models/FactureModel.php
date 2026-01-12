<?php
/**
 * Modèle pour la gestion des factures
 */

class FactureModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getPdo();
    }
    
    /**
     * Récupère toutes les factures
     */
    public function getAll($filters = []) {
        $sql = "
            SELECT f.*, 
                   d.numero_dossier, d.titre as dossier_titre,
                   c.nom as client_nom, c.prenom as client_prenom, c.raison_sociale as client_raison,
                   u.nom as created_by_nom, u.prenom as created_by_prenom,
                   COALESCE(SUM(p.montant), 0) as montant_paye
            FROM factures f
            LEFT JOIN dossiers d ON f.dossier_id = d.id
            LEFT JOIN clients c ON f.client_id = c.id
            LEFT JOIN users u ON f.created_by = u.id
            LEFT JOIN paiements p ON f.id = p.facture_id
            WHERE 1=1
        ";
        $params = [];
        
        if (!empty($filters['statut'])) {
            $sql .= " AND f.statut = ?";
            $params[] = $filters['statut'];
        }
        
        if (!empty($filters['client_id'])) {
            $sql .= " AND f.client_id = ?";
            $params[] = $filters['client_id'];
        }
        
        if (!empty($filters['dossier_id'])) {
            $sql .= " AND f.dossier_id = ?";
            $params[] = $filters['dossier_id'];
        }
        
        $sql .= " GROUP BY f.id ORDER BY f.date_facture DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère une facture par ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT f.*, 
                   d.numero_dossier, d.titre as dossier_titre,
                   c.nom as client_nom, c.prenom as client_prenom, c.raison_sociale as client_raison,
                   c.adresse as client_adresse, c.ville as client_ville, c.code_postal as client_code_postal,
                   u.nom as created_by_nom, u.prenom as created_by_prenom
            FROM factures f
            LEFT JOIN dossiers d ON f.dossier_id = d.id
            LEFT JOIN clients c ON f.client_id = c.id
            LEFT JOIN users u ON f.created_by = u.id
            WHERE f.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Crée une facture
     */
    public function create($data) {
        $montantTva = ($data['montant_ht'] * $data['taux_tva']) / 100;
        $montantTtc = $data['montant_ht'] + $montantTva;
        
        $stmt = $this->db->prepare("
            INSERT INTO factures (
                numero_facture, dossier_id, client_id, date_facture, date_echeance,
                montant_ht, taux_tva, montant_tva, montant_ttc, statut, notes, created_by
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['numero_facture'],
            $data['dossier_id'],
            $data['client_id'],
            $data['date_facture'],
            $data['date_echeance'] ?? null,
            $data['montant_ht'],
            $data['taux_tva'] ?? TAUX_TVA_DEFAULT,
            $montantTva,
            $montantTtc,
            $data['statut'] ?? 'brouillon',
            $data['notes'] ?? null,
            $data['created_by']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Met à jour une facture
     */
    public function update($id, $data) {
        // Recalculer la TVA si le montant HT change
        if (isset($data['montant_ht'])) {
            $tauxTva = $data['taux_tva'] ?? TAUX_TVA_DEFAULT;
            $data['montant_tva'] = ($data['montant_ht'] * $tauxTva) / 100;
            $data['montant_ttc'] = $data['montant_ht'] + $data['montant_tva'];
        }
        
        $fields = [];
        $values = [];
        
        $allowedFields = ['dossier_id', 'client_id', 'date_facture', 'date_echeance',
                         'montant_ht', 'taux_tva', 'montant_tva', 'montant_ttc', 'statut', 'notes'];
        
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
        $sql = "UPDATE factures SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($values);
    }
    
    /**
     * Supprime une facture
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM factures WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Récupère les paiements d'une facture
     */
    public function getPaiements($factureId) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.nom as created_by_nom, u.prenom as created_by_prenom
            FROM paiements p
            LEFT JOIN users u ON p.created_by = u.id
            WHERE p.facture_id = ?
            ORDER BY p.date_paiement DESC
        ");
        $stmt->execute([$factureId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Calcule le montant payé d'une facture
     */
    public function getMontantPaye($factureId) {
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(montant), 0) as total
            FROM paiements
            WHERE facture_id = ?
        ");
        $stmt->execute([$factureId]);
        return $stmt->fetch()['total'];
    }
    
    /**
     * Compte les factures impayées
     */
    public function countImpayees() {
        $stmt = $this->db->query("
            SELECT COUNT(*) as total
            FROM factures
            WHERE statut IN ('envoyee', 'partiel', 'impayee')
        ");
        return $stmt->fetch()['total'];
    }
    
    /**
     * Récupère le revenu mensuel
     */
    public function getRevenuMensuel($month = null, $year = null) {
        if ($month === null) {
            $month = date('m');
        }
        if ($year === null) {
            $year = date('Y');
        }
        
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(montant_ttc), 0) as total
            FROM factures
            WHERE statut = 'payee'
            AND MONTH(date_facture) = ?
            AND YEAR(date_facture) = ?
        ");
        $stmt->execute([$month, $year]);
        return $stmt->fetch()['total'];
    }
}

