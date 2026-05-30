<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'electeur') {
    header('Location: ../auth/login.php');
    exit();
}

if ($_SESSION['a_vote'] == 1) {
    header('Location: confirmation.php');
    exit();
}

$type = $_GET['type'] ?? '';
if ($type !== 'chef' && $type !== 'president') {
    header('Location: choix_vote.php');
    exit();
}

try {
    if ($type === 'chef') {
        $poste = 'Chef de Promotion';
        $stmt = $pdo->prepare("SELECT * FROM candidats WHERE poste_vise = ? AND faculte_id = ? AND promotion_id = ?");
        $stmt->execute([$poste, $_SESSION['faculte_id'], $_SESSION['promotion_id']]);
    } else {
        $poste = 'Président de Faculté';
        $stmt = $pdo->prepare("SELECT * FROM candidats WHERE poste_vise = ? AND faculte_id = ? AND promotion_id IS NULL");
        $stmt->execute([$poste, $_SESSION['faculte_id']]);
    }
    $candidats = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin de vote - UPC Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Scrutin : <?= htmlspecialchars($poste); ?></h4>
        <a href="choix_vote.php" class="btn btn-sm btn-outline-secondary">Retour</a>
    </div>

    <?php if (empty($candidats)): ?>
        <div class="alert alert-warning text-center">Aucun candidat n'est enregistré pour ce scrutin.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($candidats as $c): ?>
                <div class="col-md-4">
                    <div class="card h-100 text-center shadow-sm">
                        <div class="card-body">
                            <img src="../public/uploads/candidats/<?= $c['photo']; ?>" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #0d6efd;">
                            <h5 class="card-title mb-1"><?= htmlspecialchars($c['nom'] . ' ' . $c['postnom']); ?></h5>
                            <p class="card-text text-muted small"><?= htmlspecialchars($c['prenom']); ?></p>
                            
                            <form action="../actions/soumettre_vote.php" method="POST" onsubmit="return confirm('Confirmez-vous votre vote pour ce candidat ? Cette action est irréversible.');">
                                <input type="hidden" name="candidat_id" value="<?= $c['id']; ?>">
                                <input type="hidden" name="type_scrutin" value="<?= $type; ?>">
                                <button type="submit" class="btn btn-primary w-100 mt-2">Voter pour ce candidat</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>