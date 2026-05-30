<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $postnom = trim($_POST['postnom']);
    $prenom = trim($_POST['prenom']);
    $poste_vise = $_POST['poste_vise'];
    $faculte_id = intval($_POST['faculte_id']);
    $promotion_id = !empty($_POST['promotion_id']) ? intval($_POST['promotion_id']) : null;

    $filename = 'default.png';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        
        if (in_array(strtolower($ext), $allowed)) {
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $target = '../public/uploads/candidats/' . $filename;
            
            if (!is_dir('../public/uploads/candidats/')) {
                mkdir('../public/uploads/candidats/', 0777, true);
            }
            move_uploaded_file($_FILES['photo']['tmp_name'], $target);
        }
    }

    try {
        $sql = "INSERT INTO candidats (nom, postnom, prenom, photo, poste_vise, faculte_id, promotion_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $postnom, $prenom, $filename, $poste_vise, $faculte_id, $promotion_id]);
        
        header('Location: ../admin/candidats.php?success=1');
        exit();
    } catch (PDOException $e) {
        die("Erreur d'insertion : " . $e->getMessage());
    }
}