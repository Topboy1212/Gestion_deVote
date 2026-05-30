<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'electeur') {
    header('Location: ../auth/login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vote enregistré - UPC Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 text-center" style="max-width: 500px;">
    <div class="card shadow p-4">
        <div class="card-body">
            <div class="mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#198754" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </svg>
            </div>
            <h3>Merci pour votre vote !</h3>
            <p class="text-muted mt-2">Votre suffrage a été enregistré de manière totalement anonyme et sécurisée.</p>
            <hr>
            <a href="../auth/logout.php" class="btn btn-danger w-100 py-2 mt-2">Se déconnecter</a>
        </div>
    </div>
</div>
</body>
</html>