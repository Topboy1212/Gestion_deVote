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
    
    $query = "SELECT c.*, f.nom_faculte, p.nom_promotion 
              FROM candidats c 
              JOIN facultes f ON c.faculte_id = f.id 
              LEFT JOIN promotions p ON c.promotion_id = p.id";
    $candidats = $pdo->query($query)->fetchAll();
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Candidats - UPC Vote</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="dashboard.php">Retour Dashboard</a>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h4>Ajouter un Candidat</h4>
                <form action="../actions/gerer_candidat.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-2">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Postnom</label>
                        <input type="text" name="postnom" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Poste visé</label>
                        <select name="poste_vise" class="form-select" required>
                            <option value="Chef de Promotion">Chef de Promotion</option>
                            <option value="Président de Faculté">Président de Faculté</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Faculté</label>
                        <select name="faculte_id" class="form-select" required>
                            <?php foreach ($facultes as $f): ?>
                                <option value="<?= $f['id']; ?>"><?= $f['nom_faculte']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Promotion</label>
                        <select name="promotion_id" class="form-select">
                            <option value="">Aucune (Si Président de Fac)</option>
                            <?php foreach ($promotions as $p): ?>
                                <option value="<?= $p['id']; ?>"><?= $p['nom_promotion']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Enregistrer</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <h4>Liste des Candidats</h4>
            <table class="table table-striped border">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Nom Complet</th>
                        <th>Poste</th>
                        <th>Faculté / Promo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidats as $c): ?>
                    <tr>
                        <td><img src="../public/uploads/candidats/<?= $c['photo']; ?>" width="50" height="50" class="rounded-circle" style="object-fit:cover;"></td>
                        <td><?= htmlspecialchars($c['nom'] . ' ' . $c['postnom'] . ' ' . $c['prenom']); ?></td>
                        <td><?= htmlspecialchars($c['poste_vise']); ?></td>
                        <td><?= htmlspecialchars($c['nom_faculte'] . ' (' . ($c['nom_promotion'] ?? 'Toute la Fac') . ')'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>