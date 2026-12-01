CREATE DATABASE IF NOT EXISTS todolist
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE todolist;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    done TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tasks (title, done) VALUES
    ('Préparer la présentation du projet', 0),
    ('Réviser les bases de données', 0),
    ('Envoyer le compte rendu à l’équipe', 1),
    ('Planifier les tâches de la semaine', 0),
    ('Mettre à jour la documentation', 1);
