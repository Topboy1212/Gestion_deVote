<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

try {
    $total_electeurs = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'electeur'")->fetchColumn();
    $total_votes = $pdo->query("SELECT COUNT(*) FROM votes")->fetchColumn();
    $total_candidats = $pdo->query("SELECT COUNT(*) FROM candidats")->fetchColumn();
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UPC Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="#">UPC Vote - Administration</a>
    <div class="navbar-nav flex-row gap-3">
        <a class="nav-link active" href="candidats.php">Gestion Candidats</a>
        <a class="nav-link text-danger" href="../auth/logout.php">Déconnexion</a>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">Tableau de Bord</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white p-3">
                <h5>Total Électeurs</h5>
                <h3><?= $total_electeurs; ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white p-3">
                <h5>Suffrages Exprimés</h5>
                <h3><?= $total_votes; ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark p-3">
                <h5>Candidats Enregistrés</h5>
                <h3><?= $total_candidats; ?></h3>
            </div>
        </div>
    </div>
</div>
</body>
</html>