<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

try {
    $facultes = $pdo->query("SELECT * FROM facultes")->fetchAll();
    $promotions = $pdo->query("SELECT * FROM promotions")->fetchAll();

    $faculte_id = isset($_GET['faculte_id']) ? intval($_GET['faculte_id']) : ($facultes[0]['id'] ?? 0);
    $promotion_id = isset($_GET['promotion_id']) && $_GET['promotion_id'] !== '' ? intval($_GET['promotion_id']) : null;

    if ($promotion_id === null) {
        $sql = "SELECT c.id, c.nom, c.postnom, c.prenom, c.photo, COUNT(v.id) as total_votes
                FROM candidats c
                LEFT JOIN votes v ON c.id = v.candidat_id
                WHERE c.poste_vise = 'Président de Faculté' AND c.faculte_id = ?
                GROUP BY c.id
                ORDER BY total_votes DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$faculte_id]);
    } else {
        $sql = "SELECT c.id, c.nom, c.postnom, c.prenom, c.photo, COUNT(v.id) as total_votes
                FROM candidats c
                LEFT JOIN votes v ON c.id = v.candidat_id
                WHERE c.poste_vise = 'Chef de Promotion' AND c.faculte_id = ? AND c.promotion_id = ?
                GROUP BY c.id
                ORDER BY total_votes DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$faculte_id, $promotion_id]);
    }
    $resultats = $stmt->fetchAll();

    $labels = [];
    $data = [];
    foreach ($resultats as $r) {
        $labels[] = $r['nom'] . ' ' . $r['postnom'];
        $data[] = $r['total_votes'];
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats des Scrutins - UPC Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="dashboard.php">Retour Dashboard</a>
</nav>

<div class="container mt-4">
    <h3 class="mb-4">Visualisation des Résultats</h3>

    <div class="card p-3 shadow-sm mb-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label font-weight-bold">Filtrer par Faculté</label>
                <select name="faculte_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($facultes as $f): ?>
                        <option value="<?= $f['id']; ?>" <?= $f['id'] == $faculte_id ? 'selected' : ''; ?>><?= $f['nom_faculte']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Filtrer par Scrutin / Promotion</label>
                <select name="promotion_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Présidence de la Faculté (Général)</option>
                    <?php foreach ($promotions as $p): ?>
                        <option value="<?= $p['id']; ?>" <?= $p['id'] == $promotion_id ? 'selected' : ''; ?>><?= $p['nom_promotion']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>

    <div class="row">
        <div class="col-md-5">
            <h4>Classement</h4>
            <div class="list-group shadow-sm">
                <?php if (empty($resultats)): ?>
                    <div class="list-group-item text-center text-muted">Aucun candidat ou vote enregistré ici.</div>
                <?php else: ?>
                    <?php foreach ($resultats as $index => $res): ?>
                        <div class="list-group-item d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <h5 class="me-3 mb-0 text-secondary">#<?= $index + 1; ?></h5>
                                <img src="../public/uploads/candidats/<?= $res['photo']; ?>" class="rounded-circle me-3" width="45" height="45" style="object-fit: cover;">
                                <div>
                                    <h6 class="mb-0"><?= htmlspecialchars($res['nom'] . ' ' . $res['postnom'] . ' ' . $res['prenom']); ?></h6>
                                </div>
                            </div>
                            <span class="badge bg-primary rounded-pill fs-6"><?= $res['total_votes']; ?> voix</span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-7">
            <h4>Graphique des Suffrages</h4>
            <div class="card p-3 shadow-sm bg-white">
                <canvas id="chartResultats" style="max-height: 400px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('chartResultats').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels); ?>,
        datasets: [{
            label: 'Nombre de voix',
            data: <?= json_encode($data); ?>,
            backgroundColor: 'rgba(13, 110, 253, 0.2)',
            borderColor: 'rgba(13, 110, 253, 1)',
            borderWidth: 2,
            borderRadius: 5
        }]
    },
    options: {
        indexAxis: 'y',
        scales: {
            x: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});
</script>
</body>
</html>