# Gestion Cabinet Avocat

**Gestion Cabinet Avocat** est une application web PHP légère pour gérer les clients, dossiers, audiences, documents, factures et paiements d'un cabinet d'avocats.

---

## 🚀 Présentation

- **Langage** : PHP (plateforme sans framework)
- **Base de données** : MySQL / MariaDB (via PDO)
- **Stack cible** : XAMPP / LAMP sur machine locale ou serveur PHP/Apache

Cette application propose : gestion des utilisateurs et rôles, création et suivi des dossiers, planification des audiences, gestion documentaire et facturation.

---

## 📋 Table des matières

1. [Prérequis](#-prérequis)
2. [Installation](#-installation)
3. [Configuration](#-configuration)
4. [Initialisation de la base](#-initialisation-de-la-base)
5. [Utilisation (routes principales)](#-utilisation-routes-principales)
6. [Sécurité & Bonnes pratiques](#-sécurité--bonnes-pratiques)
7. [Dépannage](#-d%C3%A9pannage)
8. [Contribuer](#-contribuer)
9. [Licence](#-licence)

---

## ✅ Prérequis

- PHP 7.4+ (avec PDO et extensions MySQL activées)
- MySQL / MariaDB
- Apache (XAMPP recommandé pour le local)
- Espace disque pour `uploads/` et `logs/`

---

## 🔧 Installation

1. Copier le projet dans le répertoire web (ex : `C:\xampp\htdocs\gestionCabinetAvocat`).
2. Vérifier/modifier `config/config.php` :
   - `APP_URL` (ex : `http://localhost/gestionCabinetAvocat`)
   - paramètres de session et d'upload si nécessaire
3. Mettre à jour les paramètres de connexion dans `config/database.php` (host, dbname, username, password).
4. S'assurer que les dossiers `uploads/` et `logs/` sont inscriptibles par le serveur web.
5. Démarrer Apache/MySQL (ex: via XAMPP).

---

## 🗄️ Initialisation de la base de données

1. Créer la base et les tables : exécutez `database/schema.sql` dans votre serveur MySQL (via phpMyAdmin ou CLI) :

   ```sql
   SOURCE /chemin/vers/database/schema.sql;
   ```

2. L'application contient des données de démonstration et un utilisateur admin référencé (`admin@cabinet.fr`). Si nécessaire, réinitialisez son mot de passe :

   - Générez un hash bcrypt en CLI :
     ```bash
     php -r "echo password_hash('admin123', PASSWORD_BCRYPT) . PHP_EOL;"
     ```
   - Puis dans la base :
     ```sql
     UPDATE users SET password = '<HASH_GENERE>' WHERE email = 'admin@cabinet.fr';
     ```

> Remarque : le fichier `schema.sql` recommande d'exécuter `setup_admin.php`, qui n'est pas fourni — utilisez la méthode ci-dessus si besoin.

---

## ⚙️ Configuration importante

- `config/config.php` : paramètres généraux (APP_URL, upload, TVA par défaut, logs)
- `config/database.php` : paramètres de connexion PDO
- `uploads/` : emplacement des fichiers joints (documents par dossier)
- `logs/` : fichier de logs (configurable via `LOG_FILE`)

---

## 🧭 Utilisation — routes principales

Le routeur central (`core/Router.php`) mappe des chemins simples aux contrôleurs. Les chemins accessibles habituels :

- `/login` — page de connexion
- `/logout` — déconnexion
- `/` — tableau de bord
- `/clients` — gestion des clients (`?action=list|create|edit|view`)
- `/dossiers` — gestion des dossiers (`?action=list|create|edit|view`)
- `/audiences` — gestion des audiences
- `/documents` — gestion des documents
- `/factures` — gestion des factures
- `/users` — gestion des utilisateurs (restreint au rôle **Administrateur**)
- `/journal` — journaux d'activité

Exemple : accéder à la liste des utilisateurs : `http://localhost/gestionCabinetAvocat/users`

---

## 🔒 Sécurité & Bonnes pratiques

- Modifier les identifiants par défaut et supprimer les comptes de démonstration en production.
- Valider / nettoyer les uploads, limiter les types autorisés (déjà défini dans `config/config.php`).
- Utiliser HTTPS en production.
- Restreindre les permissions des dossiers `uploads/` et `logs/` (écriture nécessaire uniquement au serveur web).
- Envisager d'ajouter CSP, en-têtes de sécurité, protection contre brute force (limite déjà partielle avec `MAX_LOGIN_ATTEMPTS`).

---

## 🛠️ Développement

- Contrôleurs : `controllers/` (pattern `handle()` pour actions CRUD via param `action`)
- Modèles : `models/` (accès DB via `core/Database.php`)
- Vues : `views/` (incluent layouts `layout/header.php` et `layout/footer.php`)
- Helpers : `helpers/functions.php`

Pas de gestionnaire de dépendances (pas de `composer.json` détecté) — projet léger sans dépendances externes.

---

## 🐞 Dépannage

- Erreur de connexion DB : vérifier `config/database.php` et que MySQL fonctionne.
- Pages 404 : vérifier `APP_URL` et la configuration d'Apache ; le routeur utilise l'URI pour déterminer la route.
- Erreurs 500 : activer l'affichage d'erreurs en dev (`display_errors`) ou consulter `logs/app.log`.

---

## 🤝 Contribuer

1. Ouvrez une issue pour discuter de la fonctionnalité.
2. Proposez une branche, faites des PRs claires et documentez les changements.

Suggestions immédiates : ajouter tests automatisés (PHPUnit), CI (GitHub Actions), et un fichier `composer.json` si des dépendances sont nécessaires.

---

## 📄 Licence

Aucune licence n'est fournie avec le dépôt. Si vous souhaitez publier le projet, ajoutez un fichier `LICENSE` (ex : MIT) ou précisez la licence désirée.

---

Si vous voulez, je peux :

- générer une **version anglaise** du README
- ajouter un **exemple de VirtualHost Apache** pour dev
- créer un **script `setup_admin.php`** pour automatiser la génération du mot de passe admin

Souhaitez-vous que je l'ajoute ? ✅
