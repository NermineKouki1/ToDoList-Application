# ToDo_List — application MVC en PHP

Application de gestion de tâches réalisée en PHP 8+ selon une architecture MVC. Elle permet d'ajouter, modifier, terminer, rouvrir, filtrer et supprimer des tâches.

## Prérequis

- PHP 8.0 ou supérieur, avec les extensions `PDO`, `pdo_mysql` et `mbstring`
- MySQL 5.7+ ou MariaDB
- Apache et MySQL (par exemple via XAMPP)
- Un navigateur web récent

## Installation

1. Copiez le dossier `todolist` dans le répertoire web de votre serveur (par exemple `C:\xampp\htdocs\todolist`).
2. Démarrez Apache et MySQL depuis le panneau de contrôle XAMPP.
3. Importez le script `database/todolist.sql` depuis phpMyAdmin (`http://localhost/phpmyadmin`) ou avec le client MySQL :

   ```sh
   mysql -u root < database/todolist.sql
   ```

   Le script crée la base `todolist`, la table `tasks` et cinq tâches de démonstration.
4. Ouvrez `http://localhost/todolist/` dans votre navigateur.

## Configuration de la base de données

Les valeurs par défaut de [config/database.php](config/database.php) correspondent à une installation XAMPP locale :

- Hôte : `localhost`
- Base : `todolist`
- Utilisateur : `root`
- Mot de passe : vide

La connexion utilise PDO avec `utf8mb4`, les exceptions PDO et le mode de récupération associatif. Vous pouvez remplacer les valeurs par défaut sans modifier le code en définissant les variables d'environnement `DB_HOST`, `DB_NAME`, `DB_USER` et `DB_PASSWORD` dans la configuration de PHP/Apache.

## Architecture MVC

- `index.php` est le front controller. Il démarre la session et applique une liste blanche stricte de routes et méthodes HTTP.
- `app/controllers/TaskController.php` valide les entrées, vérifie le jeton CSRF, prépare les vues et applique le pattern Post-Redirect-Get.
- `app/models/Task.php` contient uniquement les opérations SQL préparées exécutées avec PDO.
- `app/views/layout.php` fournit la structure HTML commune ; `app/views/task_list.php` affiche le formulaire, les messages flash et les tâches. Les valeurs dynamiques sont échappées avec `htmlspecialchars`.
- `config/database.php` centralise et partage la connexion PDO.
- `public/css/style.css` définit le style responsive ; `public/js/app.js` gère l'état du bouton, la confirmation de suppression et le filtrage côté client.
- `database/todolist.sql` contient le schéma et les données de démonstration.

## Fonctionnalités et sécurité

- CRUD complet : ajout, lecture, modification, changement d'état et suppression
- Validation serveur des titres (non vide après suppression des espaces, maximum 255 caractères)
- Jeton CSRF requis pour chaque action POST
- Liste blanche stricte des actions et vérification de la méthode HTTP
- Échappement HTML des contenus dynamiques pour limiter les risques XSS
- Requêtes préparées pour les opérations de base de données
- Filtrage instantané des tâches en cours et terminées, sans rechargement
- Confirmation avant suppression
