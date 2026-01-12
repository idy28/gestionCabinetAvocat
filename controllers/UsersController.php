<?php
/**
 * Contrôleur - Users
 */

class UsersController {
    public function handle() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';

        Auth::requireLogin();
        Auth::requireRole('Administrateur');
        
        $userModel = new UserModel();
        $action = get('action', 'list');
        $id = get('id');
        
        // Traitement des actions
        if (isPost()) {
            $csrfToken = post('csrf_token');
            
            if (!Session::verifyCSRFToken($csrfToken)) {
                flash('Erreur de sécurité.', 'danger');
                redirect('/users');
            }
            
            if ($action === 'create') {
                $data = [
                    'email' => post('email'),
                    'password' => post('password'),
                    'nom' => post('nom'),
                    'prenom' => post('prenom'),
                    'telephone' => post('telephone'),
                    'role_id' => post('role_id'),
                    'actif' => 1
                ];
                
                $userId = $userModel->create($data);
                Logger::log('creation', 'users', $userId, 'Création d\'un nouvel utilisateur');
                flash('Utilisateur créé avec succès.', 'success');
                redirect('/users?action=view&id=' . $userId);
            }
            
            if ($action === 'update' && $id) {
                $data = [
                    'email' => post('email'),
                    'nom' => post('nom'),
                    'prenom' => post('prenom'),
                    'telephone' => post('telephone'),
                    'role_id' => post('role_id'),
                    'actif' => post('actif', 0)
                ];
                
                if (post('password')) {
                    $data['password'] = post('password');
                }
                
                if ($userModel->update($id, $data)) {
                    Logger::log('modification', 'users', $id, 'Modification d\'un utilisateur');
                    flash('Utilisateur modifié avec succès.', 'success');
                    redirect('/users?action=view&id=' . $id);
                } else {
                    flash('Erreur lors de la modification.', 'danger');
                }
            }
            
            if ($action === 'delete' && $id) {
                // Ne pas permettre la suppression de soi-même
                if ($id == Auth::userId()) {
                    flash('Vous ne pouvez pas supprimer votre propre compte.', 'danger');
                } else {
                    if ($userModel->delete($id)) {
                        Logger::log('suppression', 'users', $id, 'Suppression d\'un utilisateur');
                        flash('Utilisateur supprimé avec succès.', 'success');
                    } else {
                        flash('Erreur lors de la suppression.', 'danger');
                    }
                }
                redirect('/users');
            }
        }
        
        // Récupération des données
        $users = [];
        $user = null;
        $roles = [];
        
        if ($action === 'list') {
            $users = $userModel->getAll();
        } elseif ($action === 'create' || $action === 'edit') {
            $roles = $userModel->getRoles();
            if ($action === 'edit' && $id) {
                $user = $userModel->getById($id);
                if (!$user) {
                    flash('Utilisateur introuvable.', 'danger');
                    redirect('/users');
                }
            }
        } elseif ($action === 'view' && $id) {
            $user = $userModel->getById($id);
            if (!$user) {
                flash('Utilisateur introuvable.', 'danger');
                redirect('/users');
            }
        }
        
        $pageTitle = 'Gestion des utilisateurs';
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/users/' . $action . '.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
}
