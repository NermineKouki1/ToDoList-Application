<?php
declare(strict_types=1);

/**
 * Gère les opérations de persistance des tâches.
 */
final class Task
{
    /**
     * Initialise le modèle avec sa connexion PDO.
     *
     * @param PDO $connection Connexion à la base todolist.
     */
    public function __construct(private PDO $connection)
    {
    }

    /**
     * Retourne toutes les tâches, des plus récentes aux plus anciennes.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $statement = $this->connection->query(
            'SELECT id, title, done, created_at FROM tasks ORDER BY created_at DESC, id DESC'
        );

        return $statement->fetchAll();
    }

    /**
     * Retourne une tâche à partir de son identifiant.
     *
     * @param int $id Identifiant de la tâche.
     * @return array<string, mixed>|null La tâche trouvée, ou null.
     */
    public function getById(int $id): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT id, title, done, created_at FROM tasks WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $task = $statement->fetch();

        return $task === false ? null : $task;
    }

    /**
     * Ajoute une tâche non terminée.
     *
     * @param string $title Titre de la tâche.
     */
    public function add(string $title): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO tasks (title, done) VALUES (:title, 0)'
        );
        $statement->execute(['title' => $title]);
    }

    /**
     * Met à jour le titre d'une tâche existante.
     *
     * @param int $id Identifiant de la tâche.
     * @param string $title Nouveau titre.
     */
    public function update(int $id, string $title): void
    {
        $statement = $this->connection->prepare(
            'UPDATE tasks SET title = :title WHERE id = :id'
        );
        $statement->execute(['title' => $title, 'id' => $id]);
    }

    /**
     * Inverse l'état terminé d'une tâche.
     *
     * @param int $id Identifiant de la tâche.
     */
    public function toggleDone(int $id): void
    {
        $statement = $this->connection->prepare(
            'UPDATE tasks SET done = NOT done WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    /**
     * Supprime une tâche.
     *
     * @param int $id Identifiant de la tâche.
     */
    public function delete(int $id): void
    {
        $statement = $this->connection->prepare('DELETE FROM tasks WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
