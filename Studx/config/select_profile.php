<?php
session_start();

if (isset($_POST['profile_id'])) {
    $profileId = intval($_POST['profile_id']);
    $_SESSION['profile_id'] = $profileId;

    // Redirection vers index.php
    header('Location: ../pages/index.php');
    exit;
} else {
    // Gestion du cas où aucun profil n'est sélectionné
    echo "Erreur : aucun profil sélectionné.";
}
?>
