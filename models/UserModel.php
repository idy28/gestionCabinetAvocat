<?php
/**
 * Modèle pour la gestion des utilisateurs
 */

class UserModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getPdo();
    }
    
    /**
     * Authentifie un utilisateur
     */
    public function authenticate($email, $password) {
        $stmt = $this->db->prepare("
            SELECT u.*, r.nom as role_nom
            FROM users u
            INNER JOIN roles r ON u.role_id = r.id
            WHERE u.email = ? AND u.actif = 1
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    /**
     * Récupère tous les utilisateurs
     */
    public function getAll() {
        $stmt = $this->db->query("
            SELECT u.*, r.nom as role_nom
            FROM users u
            INNER JOIN roles r ON u.role_id = r.id
            ORDER BY u.nom, u.prenom
        ");
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère un utilisateur par ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT u.*, r.nom as role_nom
            FROM users u
            INNER JOIN roles r ON u.role_id = r.id
            WHERE u.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Crée un utilisateur
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO users (email, password, nom, prenom, telephone, role_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $stmt->execute([
            $data['email'],
            $hashedPassword,
            $data['nom'],
            $data['prenom'],
            $data['telephone'] ?? null,
            $data['role_id']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Met à jour un utilisateur
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        if (isset($data['email'])) {
            $fields[] = "email = ?";
            $values[] = $data['email'];
        }
        if (isset($data['nom'])) {
            $fields[] = "nom = ?";
            $values[] = $data['nom'];
        }
        if (isset($data['prenom'])) {
            $fields[] = "prenom = ?";
            $values[] = $data['prenom'];
        }
        if (isset($data['telephone'])) {
            $fields[] = "telephone = ?";
            $values[] = $data['telephone'];
        }
        if (isset($data['role_id'])) {
            $fields[] = "role_id = ?";
            $values[] = $data['role_id'];
        }
        if (isset($data['password']) && !empty($data['password'])) {
            $fields[] = "password = ?";
            $values[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        if (isset($data['actif'])) {
            $fields[] = "actif = ?";
            $values[] = $data['actif'];
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($values);
    }
    
    /**
     * Supprime un utilisateur
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Récupère tous les rôles
     */
    public function getRoles() {
        $stmt = $this->db->query("SELECT * FROM roles ORDER BY nom");
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère les avocats
     */
    public function getAvocats() {
        $stmt = $this->db->prepare("
            SELECT u.*
            FROM users u
            INNER JOIN roles r ON u.role_id = r.id
            WHERE r.nom = 'Avocat' AND u.actif = 1
            ORDER BY u.nom, u.prenom
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

