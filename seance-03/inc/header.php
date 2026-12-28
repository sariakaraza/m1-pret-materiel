<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title><?= e($titre) ?> | Prêt de matériel</title>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<body>
  <div class="container">
  <div>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
            <a class="nav-link" href="#">Accueil</a>
            </li>
            <li class="nav-item">
            <a class="nav-link <?= $pageActive === 'liste' ? 'active' : '' ?>" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
            <a class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>" href="formulaire.php">Nouveau prêt</a>
            </li>
        </ul>
        <button id="themeBtn" class="btn btn-dark">Mode Sombre</button>
        <script>
            const btn = document.getElementById('themeBtn');

            btn.addEventListener('click', function() {
                const html = document.documentElement;
                const theme = html.getAttribute('data-bs-theme');
                const newTheme = theme === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-bs-theme', newTheme);
                btn.textContent = newTheme === 'dark' ? 'Mode Clair' : 'Mode Sombre';
            });
        </script>
        </div>
    </div>
    </nav>
  </div>

