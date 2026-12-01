<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Une liste de tâches simple et pratique.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | To-Do List MVC</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <a class="brand" href="index.php?action=index">To-Do List MVC</a>
            <span class="header-note">Organisez vos idées, une tâche à la fois.</span>
        </div>
    </header>

    <main class="container main-content">
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container">Kouki Nermine - ISSAT Sousse 2026/2027</div>
    </footer>
    <script src="public/js/app.js" defer></script>
</body>
</html>
