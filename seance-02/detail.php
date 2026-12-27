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

$titre = "Équipements";
$pageActive = "liste";

require __DIR__ . '/inc/header.php';
?>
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
                            <form action="retour.php" method="POST" class="d-inline">
                                <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success">
                                    Enregistrer le retour
                                </button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
  </div>

  <?php require __DIR__ . '/inc/footer.php'; ?>