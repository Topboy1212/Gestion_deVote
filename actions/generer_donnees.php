<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

try {
    $facultes = $pdo->query("SELECT id FROM facultes ORDER BY id ASC")->fetchAll(PDO::FETCH_COLUMN);
    $promotions = $pdo->query("SELECT id FROM promotions ORDER BY id ASC")->fetchAll(PDO::FETCH_COLUMN);

    if (count($facultes) < 5 || count($promotions) < 5) {
        die("Erreur : Veuillez d'abord exécuter le script initial database.sql pour charger les facultés et promotions.");
    }

    $password_hash = password_hash('etudiant123', PASSWORD_BCRYPT);
    
    $etudiants = [
        ['matricule' => 'UPC-INF-01', 'fac_id' => $facultes[0], 'promo_id' => $promotions[0]], // Fac 1, L1
        ['matricule' => 'UPC-DRO-02', 'fac_id' => $facultes[1], 'promo_id' => $promotions[1]], // Fac 2, L2
        ['matricule' => 'UPC-ECO-03', 'fac_id' => $facultes[2], 'promo_id' => $promotions[2]], // Fac 3, L3
        ['matricule' => 'UPC-MED-04', 'fac_id' => $facultes[3], 'promo_id' => $promotions[3]], // Fac 4, M1
        ['matricule' => 'UPC-SOC-05', 'fac_id' => $facultes[4], 'promo_id' => $promotions[4]], // Fac 5, M2
    ];

    $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE matricule = ?");
    $stmt_insert = $pdo->prepare("INSERT INTO utilisateurs (matricule, mot_de_passe, role, faculte_id, promotion_id, a_vote) VALUES (?, ?, 'electeur', ?, ?, 0)");

    $comptes_crees = 0;

    foreach ($etudiants as $etudiant) {
        $stmt_check->execute([$etudiant['matricule']]);
        if ($stmt_check->fetchColumn() == 0) {
            $stmt_insert->execute([
                $etudiant['matricule'],
                $password_hash,
                $etudiant['fac_id'],
                $etudiant['promo_id']
            ]);
            $comptes_crees++;
        }
    }

    echo "<div style='font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; border: 1px solid #ced4da; border-radius: 8px;'>";
    echo "<h3 style='color: #198754;'>Génération terminée !</h3>";
    echo "<p>$comptes_crees nouveaux comptes étudiants créés avec succès.</p>";
    echo "<hr style='border: 0; border-top: 1px solid #dee2e6;'>";
    echo "<h5>Comptes utilisables pour vos tests :</h5>";
    echo "<ul>";
    echo "<li><strong>Matricules :</strong> <code>UPC-INF-01</code>, <code>UPC-DRO-02</code>, <code>UPC-ECO-03</code>, <code>UPC-MED-04</code>, <code>UPC-SOC-05</code></li>";
    echo "<li><strong>Mot de passe unique :</strong> <code>etudiant123</code></li>";
    echo "</ul>";
    echo "<p style='font-size: 0.9em; color: #6c757d;'>Chaque compte est associé automatiquement à une faculté différente et un niveau spécifique (de L1 à M2).</p>";
    echo "<br><a href='../admin/dashboard.php' style='display: inline-block; padding: 8px 16px; background-color: #0d6efd; color: white; text-decoration: none; border-radius: 4px;'>Retour au Dashboard</a>";
    echo "</div>";

} catch (PDOException $e) {
    die("Erreur lors de la génération des données de test : " . $e->getMessage());
}