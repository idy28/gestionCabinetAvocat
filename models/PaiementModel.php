<?php
/**
 * Modèle pour la gestion des paiements
 */

class PaiementModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getPdo();
    }
    
    /**
     * Crée un paiement
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO paiements (
                facture_id, montant, date_paiement, mode_paiement, reference, notes, created_by
            ) VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['facture_id'],
            $data['montant'],
            $data['date_paiement'],
            $data['mode_paiement'],
            $data['reference'] ?? null,
            $data['notes'] ?? null,
            $data['created_by']
        ]);
        
        $paiementId = $this->db->lastInsertId();
        
        // Mettre à jour le statut de la facture
        $this->updateFactureStatut($data['facture_id']);
        
        return $paiementId;
    }
    
    /**
     * Met à jour le statut de la facture selon les paiements
     */
    private function updateFactureStatut($factureId) {
        $factureModel = new FactureModel();
        $facture = $factureModel->getById($factureId);
        
        if (!$facture) {
            return;
        }
        
        $montantPaye = $factureModel->getMontantPaye($factureId);
        $montantTtc = $facture['montant_ttc'];
        
        $nouveauStatut = 'envoyee';
        if ($montantPaye >= $montantTtc) {
            $nouveauStatut = 'payee';
        } elseif ($montantPaye > 0) {
            $nouveauStatut = 'partiel';
        } elseif ($facture['date_echeance'] && strtotime($facture['date_echeance']) < time()) {
            $nouveauStatut = 'impayee';
        }
        
        $factureModel->update($factureId, ['statut' => $nouveauStatut]);
    }
    
    /**
     * Supprime un paiement
     */
    public function delete($id) {
        // Récupérer la facture avant suppression
        $stmt = $this->db->prepare("SELECT facture_id FROM paiements WHERE id = ?");
        $stmt->execute([$id]);
        $paiement = $stmt->fetch();
        
        if ($paiement) {
            $stmt = $this->db->prepare("DELETE FROM paiements WHERE id = ?");
            $result = $stmt->execute([$id]);
            
            // Mettre à jour le statut de la facture
            if ($result) {
                $this->updateFactureStatut($paiement['facture_id']);
            }
            
            return $result;
        }
        
        return false;
    }
}

