<?php
declare(strict_types=1);

/**
 * Coordonne les actions utilisateur, le modèle et les vues des tâches.
 */
final class TaskController
{
    /**
     * Prépare le contrôleur avec le modèle des tâches.
     *
     * @param Task $taskModel Modèle de persistance.
     */
    public function __construct(private Task $taskModel)
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    /**
     * Affiche la liste des tâches.
     */
    public function index(): void
    {
        $this->renderList(null);
    }

    /**
     * Valide puis ajoute une tâche, avant de rediriger vers la liste.
     */
    public function add(): void
    {
        if (!$this->validatePost()) {
            $this->redirectToList();
        }

        $title = $this->validatedTitle();
        if ($title === null) {
            $_SESSION['flash_error'] = 'Le titre est obligatoire et ne doit pas dépasser 255 caractères.';
            $this->redirectToList();
        }

        $this->taskModel->add($title);
        $_SESSION['flash_success'] = 'La tâche a été ajoutée.';
        $this->redirectToList();
    }

    /**
     * Affiche la liste avec le formulaire prérempli pour la tâche choisie.
     */
    public function edit(): void
    {
        $id = $this->positiveId($_GET['id'] ?? null);
        $taskToEdit = $id === null ? null : $this->taskModel->getById($id);

        if ($taskToEdit === null) {
            http_response_code(404);
            $pageTitle = 'Tâche introuvable';
            $content = '<section class="panel"><h2>Tâche introuvable</h2><p>Cette tâche n’existe pas.</p><a class="button button-primary" href="index.php?action=index">Retour à la liste</a></section>';
            require __DIR__ . '/../views/layout.php';
            return;
        }

        $this->renderList($taskToEdit);
    }

    /**
     * Valide puis met à jour le titre d'une tâche, avant redirection.
     */
    public function update(): void
    {
        if (!$this->validatePost()) {
            $this->redirectToList();
        }

        $id = $this->positiveId($_POST['id'] ?? null);
        $title = $this->validatedTitle();
        if ($id === null || $title === null || $this->taskModel->getById($id) === null) {
            $_SESSION['flash_error'] = 'La tâche ou son titre est invalide.';
            $this->redirectToList();
        }

        $this->taskModel->update($id, $title);
        $_SESSION['flash_success'] = 'La tâche a été modifiée.';
        $this->redirectToList();
    }

    /**
     * Inverse l'état d'une tâche après validation CSRF, puis redirige.
     */
    public function toggle(): void
    {
        if (!$this->validatePost()) {
            $this->redirectToList();
        }

        $id = $this->positiveId($_POST['id'] ?? null);
        if ($id === null || $this->taskModel->getById($id) === null) {
            $_SESSION['flash_error'] = 'La tâche demandée est introuvable.';
            $this->redirectToList();
        }

        $this->taskModel->toggleDone($id);
        $_SESSION['flash_success'] = 'L’état de la tâche a été mis à jour.';
        $this->redirectToList();
    }

    /**
     * Supprime une tâche après validation CSRF, puis redirige.
     */
    public function delete(): void
    {
        if (!$this->validatePost()) {
            $this->redirectToList();
        }

        $id = $this->positiveId($_POST['id'] ?? null);
        if ($id === null || $this->taskModel->getById($id) === null) {
            $_SESSION['flash_error'] = 'La tâche demandée est introuvable.';
            $this->redirectToList();
        }

        $this->taskModel->delete($id);
        $_SESSION['flash_success'] = 'La tâche a été supprimée.';
        $this->redirectToList();
    }

    /**
     * Rend la page de liste avec les données et messages flash.
     *
     * @param array<string, mixed>|null $taskToEdit Tâche à modifier, le cas échéant.
     */
    private function renderList(?array $taskToEdit): void
    {
        $tasks = $this->taskModel->getAll();
        $csrfToken = $_SESSION['csrf_token'];
        $flashSuccess = $_SESSION['flash_success'] ?? null;
        $flashError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);
        $pageTitle = 'Mes tâches';

        ob_start();
        require __DIR__ . '/../views/task_list.php';
        $content = (string) ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Vérifie la méthode POST et compare le jeton CSRF envoyé à celui de session.
     */
    private function validatePost(): bool
    {
        $submittedToken = $_POST['csrf_token'] ?? null;
        if (
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
            || !is_string($submittedToken)
            || !hash_equals($_SESSION['csrf_token'], $submittedToken)
        ) {
            $_SESSION['flash_error'] = 'La requête a expiré ou son jeton de sécurité est invalide.';
            return false;
        }

        return true;
    }

    /**
     * Retourne le titre normalisé s'il respecte les règles de validation.
     */
    private function validatedTitle(): ?string
    {
        $rawTitle = $_POST['title'] ?? null;
        if (!is_string($rawTitle)) {
            return null;
        }

        $title = trim($rawTitle);
        if ($title === '' || mb_strlen($title, 'UTF-8') > 255) {
            return null;
        }

        return $title;
    }

    /**
     * Convertit une valeur d'identifiant en entier strictement positif.
     *
     * @param mixed $value Valeur reçue depuis la requête.
     */
    private function positiveId(mixed $value): ?int
    {
        if (!is_string($value) && !is_int($value)) {
            return null;
        }

        $validated = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $validated === false ? null : $validated;
    }

    /**
     * Applique le pattern Post-Redirect-Get vers la liste principale.
     */
    private function redirectToList(): never
    {
        header('Location: index.php?action=index');
        exit;
    }
}
