<?php
declare(strict_types=1);

$isEditing = $taskToEdit !== null;
$formAction = $isEditing ? 'update' : 'add';
$formTitle = $isEditing ? 'Modifier une tâche' : 'Ajouter une tâche';
$submitLabel = $isEditing ? 'Enregistrer les modifications' : 'Ajouter la tâche';
$taskCount = count($tasks);
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">Votre espace de travail</p>
        <h1>Mes tâches</h1>
    </div>
    <p class="task-count"><?= htmlspecialchars((string) $taskCount, ENT_QUOTES, 'UTF-8') ?> tâche<?= $taskCount === 1 ? '' : 's' ?></p>
</section>

<?php if (is_string($flashSuccess)): ?>
    <div class="flash flash-success" role="status"><?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if (is_string($flashError)): ?>
    <div class="flash flash-error" role="alert"><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="panel task-form-panel">
    <h2><?= htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8') ?></h2>
    <form class="task-form" method="POST" action="index.php?action=<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" data-task-form>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($isEditing): ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $taskToEdit['id'], ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <label class="sr-only" for="task-title">Titre de la tâche</label>
        <input
            id="task-title"
            type="text"
            name="title"
            maxlength="255"
            placeholder="Ex. Préparer la réunion de projet"
            value="<?= htmlspecialchars($isEditing ? (string) $taskToEdit['title'] : '', ENT_QUOTES, 'UTF-8') ?>"
            required
            data-title-input
        >
        <button class="button button-primary" type="submit" data-submit-button><?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?></button>
        <?php if ($isEditing): ?>
            <a class="button button-quiet" href="index.php?action=index">Annuler</a>
        <?php endif; ?>
    </form>
</section>

<section class="task-section" aria-labelledby="task-list-heading">
    <div class="list-heading">
        <h2 id="task-list-heading">Liste des tâches</h2>
        <div class="filters" role="group" aria-label="Filtrer les tâches">
            <button type="button" class="filter-button is-active" data-filter="all" aria-pressed="true">Toutes</button>
            <button type="button" class="filter-button" data-filter="active" aria-pressed="false">En cours</button>
            <button type="button" class="filter-button" data-filter="done" aria-pressed="false">Terminées</button>
        </div>
    </div>

    <?php if ($tasks === []): ?>
        <div class="empty-state">
            <span class="empty-icon" aria-hidden="true">✓</span>
            <h3>Aucune tâche pour le moment</h3>
            <p>Ajoutez votre première tâche avec le formulaire ci-dessus.</p>
        </div>
    <?php else: ?>
        <div class="task-list" data-task-list>
            <?php foreach ($tasks as $task): ?>
                <?php $isDone = (int) $task['done'] === 1; ?>
                <article class="task-card<?= $isDone ? ' task-done' : '' ?>" data-task-item data-done="<?= $isDone ? '1' : '0' ?>">
                    <div class="task-details">
                        <h3><?= htmlspecialchars((string) $task['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <time datetime="<?= htmlspecialchars((string) $task['created_at'], ENT_QUOTES, 'UTF-8') ?>">
                            Créée le <?= htmlspecialchars((string) $task['created_at'], ENT_QUOTES, 'UTF-8') ?>
                        </time>
                    </div>
                    <div class="task-actions">
                        <a class="button button-small button-quiet" href="index.php?action=edit&amp;id=<?= htmlspecialchars((string) $task['id'], ENT_QUOTES, 'UTF-8') ?>">Modifier</a>
                        <form method="POST" action="index.php?action=toggle">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $task['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <button class="button button-small button-secondary" type="submit"><?= $isDone ? 'Rouvrir' : 'Terminer' ?></button>
                        </form>
                        <form method="POST" action="index.php?action=delete" data-delete-form>
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $task['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <button class="button button-small button-danger" type="submit">Supprimer</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="filter-empty" data-filter-empty hidden>Aucune tâche ne correspond à ce filtre.</p>
    <?php endif; ?>
</section>
