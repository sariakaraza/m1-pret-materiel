<?php

require __DIR__ . '/inc/db.php';

$pdo = connecter();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Méthode non autorisée.");
}

$pret_id = $_POST['pret_id'] ?? null;

if (!filter_var($pret_id, FILTER_VALIDATE_INT)) {
    http_response_code(400);
    exit("Identifiant de prêt invalide.");
}

try {

    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT id, equipement_id
        FROM prets
        WHERE id = ? AND date_retour_effective IS NULL
    ");

    $stmt->execute([$pret_id]);
    $pret = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pret) {
        throw new Exception("Prêt inexistant ou déjà retourné.");
    }

    $stmt = $pdo->prepare("
        UPDATE prets
        SET date_retour_effective = ?
        WHERE id = ?
    ");

    $stmt->execute([date('Y-m-d'), $pret_id]);

    $stmt = $pdo->prepare("
        UPDATE equipements
        SET etat = 'Disponible'
        WHERE id = ?
    ");

    $stmt->execute([$pret['equipement_id']]);

    $pdo->commit();

    header('Location: detail.php?id=' . $pret['equipement_id']);
    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(400);
    exit("Erreur : " . $e->getMessage());
}