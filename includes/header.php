<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Vote Électronique - UPC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-brand-upc { font-weight: 700; letter-spacing: 0.5px; }
        .main-wrapper { min-height: calc(100vh - 120px); }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand navbar-brand-upc" href="#">UPC VOTE</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="d-flex align-items-center gap-3">
                <span class="navbar-text text-white opacity-75 d-none d-sm-inline">
                    Connecté : <strong><?= htmlspecialchars($_SESSION['matricule']); ?></strong>
                </span>
                <a href="../auth/logout.php" class="btn btn-sm btn-light text-primary font-weight-bold">Déconnexion</a>
            </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container main-wrapper">