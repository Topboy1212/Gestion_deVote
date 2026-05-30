<?php
// actions/verif_login.php
session_start();
require_once '../config/db.php'; // On inclut la connexion MAMP

// On vérifie que le formulaire a bien été soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sécurisation minimale des entrées utilisateur
    $matricule = trim($_POST['matricule']);
    $mot_de_passe = $_POST['mot_de_passe'];

    if (empty($matricule) || empty($mot_de_passe)) {
        header('Location: ../auth/login.php?error=Veuillez remplir tous les champs.');
        exit();
    }

    try {
        // Recherche de l'utilisateur par son matricule
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE matricule = ?");
        $stmt->execute([$matricule]);
        $user = $stmt->fetch();

        // Si l'utilisateur existe et que le mot de passe correspond
        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            
            // On stocke ses informations essentielles dans la SESSION
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['matricule']    = $user['matricule'];
            $_SESSION['role']         = $user['role'];
            $_SESSION['faculte_id']   = $user['faculte_id'];
            $_SESSION['promotion_id'] = $user['promotion_id'];
            $_SESSION['a_vote']       = $user['a_vote'];

            // Redirection selon le rôle
            if ($user['role'] === 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../electeur/choix_vote.php');
            }
            exit();

        } else {
            // Identifiants incorrects
            header('Location: ../auth/login.php?error=Identifiant ou mot de passe incorrect.');
            exit();
        }

    } catch (PDOException $e) {
        // En cas de bug de BDD
        header('Location: ../auth/login.php?error=Erreur système. Réessayez plus tard.');
        exit();
    }

} else {
    // Si quelqu'un tente d'accéder au script directement sans passer par le formulaire
    header('Location: ../auth/login.php');
    exit();
}