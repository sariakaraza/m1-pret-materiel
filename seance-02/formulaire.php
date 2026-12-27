<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible'")->fetchAll();

$equipementSelectionne = $_POST['equipement'] ?? $_GET['id'] ?? null;

$erreurs = [];

$nom = $_POST['emprunteur'] ?? '';
$email = $_POST['email'] ?? '';
$equipement = $_POST['equipement'] ?? '';
$date_sortie = $_POST['date_sortie'] ?? '';
$date_retour = $_POST['date_retour'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if($nom === '') {
        $erreurs[] = "Le nom est obligatoire";
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }
    if($date_sortie === '') {
        $erreurs[] = "La date de sortie est obligatoire";
    }
    if($date_retour === '') {
        $erreurs[] = "La date de retour est obligatoire";
    }
    if ($date_sortie !== '' && $date_retour !== '' &&
        $date_retour < $date_sortie) {
            $erreurs[] = "La date de retour ne doit pas être antérieure à la sortie";
        }
    if ($equipement === '') {
        $erreurs[] = "Veuillez choisir un équipement";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
        $stmt->execute([$equipement]);

        if (!$stmt->fetch()) {
            $erreurs[] = "L'équipement n'existe pas ou n'est plus disponible";
        }
    }
    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();
    
            $stmt = $pdo->prepare("
                INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
    
            $stmt->execute([$equipement,$nom,$email,$date_sortie,$date_retour,$_POST['remarques'] ?? '']);
    
            $stmt = $pdo->prepare("
                UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'
            ");
    
            $stmt->execute([$equipement]);
            $pdo->commit();
    
            header('Location: detail.php?id=' . $equipement);
            exit;
    
        } catch (Exception $e) {
            $pdo->rollBack();
            $erreurs[] = "Une erreur est survenue lors de l'enregistrement.";
        }
    }
}


$titre = "Nouveau prêt";
$pageActive = "formulaire";

require __DIR__ . '/inc/header.php';
?>
  <div>
    <h2>Nouveau prêt</h2>
    <?php
        if (!empty($erreurs)) {
        echo '<div class="alert alert-danger">';
        foreach ($erreurs as $erreur) {
            echo e($erreur) . '<br>';
        }
        echo '</div>';
    } ?>
    <form action="formulaire.php" method="POST">

    <div class="mb-3">
        <label for="emprunteur">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($nom) ?>" required>
    </div>

    <div class="mb-3">
        <label for="email">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
    </div>

    <div class="mb-3">
        <label for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement">
            <option value="">-- Choisir un équipement --</option>
            <?php foreach ($equipements as $eq): ?>
                <option 
                    value="<?= $eq['id'] ?>"
                    <?= $equipementSelectionne == $eq['id'] ? 'selected' : '' ?>
                >
                    <?= e($eq['designation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row">
        <div class="col md-6">
            <label for="date_sortie">Date de sortie</label>
            <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
        </div>
        <div class="col md-6">
            <label for="date_retour">Retour prévu</label>
            <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3">
            <?= e($_POST['remarques'] ?? '') ?>
        </textarea>
    </div>

    <div class="d-grid gap-2">
        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </div>
    </form>
  </div>

  <?php require __DIR__ . '/inc/footer.php'; ?>
