<?php
/**
 * Script TEMPORAIRE pour générer un hash BCRYPT d'un mot de passe
 * À supprimer après utilisation pour des raisons de sécurité !
 */

$hash = null;
$password = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['password'])) {
    $password = $_POST['password'];
    $hash = password_hash($password, PASSWORD_BCRYPT);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Générateur de Hash BCRYPT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0;
        }
        code {
            background-color: #f4f4f4;
            padding: 10px;
            border-radius: 5px;
            word-break: break-all;
            display: block;
            margin-top: 10px;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .success {
            background-color: #d4edda;
            border-left: 4px solid #28a745;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">🔐 Générateur de Hash BCRYPT</h4>
                </div>
                <div class="card-body p-4">
                    
                    <div class="warning">
                        <strong>⚠️ Important:</strong> Ce fichier est temporaire et doit être <strong>supprimé après utilisation</strong> pour des raisons de sécurité !
                    </div>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="password" class="form-label">Entrez le mot de passe à hasher</label>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                class="form-control" 
                                placeholder="Ex: Admin@2024" 
                                required
                            >
                            <small class="text-muted">Minimum 6 caractères recommandés</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            🔒 Générer le Hash
                        </button>
                    </form>

                    <?php if ($hash): ?>
                        <div class="success">
                            <strong>✅ Hash généré avec succès !</strong>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Votre Hash BCRYPT:</strong></label>
                            <code><?php echo htmlspecialchars($hash); ?></code>
                            <button 
                                type="button" 
                                class="btn btn-sm btn-outline-primary mt-2"
                                onclick="navigator.clipboard.writeText('<?php echo $hash; ?>'); alert('Hash copié au presse-papiers!');"
                            >
                                📋 Copier le hash
                            </button>
                        </div>

                        <hr>

                        <div class="alert alert-info">
                            <strong>📝 Étapes suivantes:</strong>
                            <ol class="mb-0 mt-2">
                                <li>Accédez à <strong>phpMyAdmin</strong> (http://localhost/phpmyadmin)</li>
                                <li>Connectez-vous: <code>root</code> / <code>root</code></li>
                                <li>Allez à la base <strong>upc_vote</strong></li>
                                <li>Ouvrez la table <strong>utilisateurs</strong></li>
                                <li>Trouvez l'utilisateur admin et éditez le champ <strong>mot_de_passe</strong></li>
                                <li>Collez le hash ci-dessus et sauvegardez</li>
                            </ol>
                        </div>

                    <?php endif; ?>

                    <div class="alert alert-danger mt-4">
                        <strong>🗑️ N'oubliez pas:</strong> Supprimez ce fichier (generate_hash.php) dès que vous avez terminé ! C'est un risque de sécurité de le laisser accessible.
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
