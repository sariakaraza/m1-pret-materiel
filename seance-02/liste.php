<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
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
            <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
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
    <h2>Équipements</h2>
    <div class="table-responsive">
        <?php if(empty($equipements)): ?>
          <p>Aucun équipement</p>
        <?php else: ?>  
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($equipements as $eq): ?>
                <tr>
                  <td><?= e($eq['reference']) ?></td>
                  <td><?= e($eq['designation']) ?></td>
                  <?php if ($eq['etat'] === 'Disponible'): ?>
                    <td class="table-success"><?= e($eq['etat']) ?></td>
                  <?php elseif ($eq['etat'] === 'En panne'): ?>
                    <td class="table-danger"><?= e($eq['etat']) ?></td>
                  <?php else: ?>
                    <td class="table-warning"><?= e($eq['etat']) ?></td>
                  <?php endif; ?>  
                  <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>  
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