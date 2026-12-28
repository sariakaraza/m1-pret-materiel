<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = $_GET['q'] ?? '';
$sql = "SELECT * FROM equipements
        WHERE designation LIKE :q
        ORDER BY reference";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'q' => '%' . $q . '%'
]);
$equipements = $stmt->fetchAll();

$titre = "Équipements";
$pageActive = "liste";

require __DIR__ . '/inc/header.php';
?>
<div>
    <h2>Équipements</h2>
    <div class="table-responsive">
        <?php if(empty($equipements)): ?>
          <p>Aucun équipement</p>
        <?php else: ?>  
          <form method="GET" action="liste.php" class="mb-3">
            <div class="input-group">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Rechercher un équipement..."
                    value="<?= e($q) ?>"
                >
                <button type="submit" class="btn btn-primary">
                    Rechercher
                </button>
            </div>
        </form>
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

  <?php require __DIR__ . '/inc/footer.php'; ?>