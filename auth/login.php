<?php
session_start();
// Si l'utilisateur est déjà connecté, on le redirige directement vers son espace
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../electeur/choix_vote.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Système de Vote UPC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 100px; }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center py-3">
            <h4 class="mb-0">Vote Électronique - UPC</h4>
        </div>
        <div class="card-body p-4">
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger text-center font-small py-2">
                    <?= htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="../actions/verif_login.php" method="POST">
                <div class="mb-3">
                    <label for="matricule" class="form-label">Identifiant ou Matricule</label>
                    <input type="text" name="matricule" id="matricule" class="form-control" placeholder="Ex: admin ou 2026-XXXX" required autocomplete="off">
                </div>
                
                <div class="mb-4">
                    <label for="mot_de_passe" class="form-label">Mot de passe</label>
                    <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-2">Se connecter</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>