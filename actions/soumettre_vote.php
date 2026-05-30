<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'electeur') {
    header('Location: ../auth/login.php');
    exit();
}

if ($_SESSION['a_vote'] == 1) {
    header('Location: ../electeur/confirmation.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $candidat_id = intval($_POST['candidat_id']);
    $type_scrutin = $_POST['type_scrutin'];

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT a_vote FROM utilisateurs WHERE id = ? FOR UPDATE");
        $stmt->execute([$_SESSION['user_id']]);
        $deja_vote = $stmt->fetchColumn();

        if ($deja_vote == 1) {
            $pdo->rollBack();
            $_SESSION['a_vote'] = 1;
            header('Location: ../electeur/confirmation.php');
            exit();
        }

        $stmt = $pdo->prepare("INSERT INTO votes (candidat_id, faculte_id, promotion_id) VALUES (?, ?, ?)");
        $stmt->execute([$candidat_id, $_SESSION['faculte_id'], $_SESSION['promotion_id']]);

        $stmt = $pdo->prepare("UPDATE utilisateurs SET a_vote = 1 WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);

        $pdo->commit();
        $_SESSION['a_vote'] = 1;
        header('Location: ../electeur/confirmation.php');
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Erreur lors de l'enregistrement du vote : " . $e->getMessage());
    }
} else {
    header('Location: ../electeur/choix_vote.php');
    exit();
}