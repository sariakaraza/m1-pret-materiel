<?php

require __DIR__ . '/inc/db.php';

$equipement_id = $_GET['id'] ?? null;

$pdo = connecter();
if (!$equipement_id || !filter_var($equipement_id, FILTER_VALIDATE_INT)) {
    http_response_code(404);
    $erreur = "Identifiant invalide ou inexistant";
} else {
    $stmt = $pdo->prepare("
        SELECT *
        FROM equipements
        WHERE id = ?
    ");

    $stmt->execute([$equipement_id]);
    $equipement = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($equipement) {
    $stmt = $pdo->prepare("
        SELECT *
        FROM prets
        WHERE equipement_id = ?
        ORDER BY date_sortie DESC
    ");

    $stmt->execute([$equipement_id]);
    $historique = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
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
            <a class="nav-link" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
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

  <div>
    <div class="mb-3"> 
        <a class="btn btn-outline-secondary" href="liste.php">← Retour à la liste</a>
    </div>

    <?php if (isset($erreur)): ?>
        <div class="alert alert-danger">
            <?= e($erreur) ?>
        </div>

    <?php else: ?>
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title mb-3">
                <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
                <span class="badge text-bg-success"><?= e($equipement['etat']) ?></span>
            </h5>
            <h6 class="card-subtitle mb-3 text-body-secondary"><?= e($equipement['emplacement']) ?></h6>
            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a class="btn btn-primary" href="formulaire.php?id=<?= $equipement['id'] ?>">
                    Emprunter
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php endif; ?>

    <div class="card-body border-top">
        <h6 class="mb-3">Historique des prêts</h6>
        <ul class="mb-0">
            <?php if (empty($historique)): ?>
                <li class="text-muted">Aucun prêt enregistré.</li>
            <?php else: ?>
                <?php foreach ($historique as $pret): ?>
                    <li>
                        <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?>
                        →
                        <?php if ($pret['date_retour_effective']): ?>
                            <?= e($pret['date_retour_effective']) ?>
                        <?php else: ?>
                            En cours
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
  </div>

  <footer>
      <div class="card text-center text-muted border-0 py-3">
          <p>© 2026 ITUniversity</p>
      </div>
  </footer>
  </div>
</body>
</html>