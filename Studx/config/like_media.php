<?php
session_start();
require '..\includes\db.php';

// Vérification de la session
if (!isset($_SESSION['user_id']) || !isset($_SESSION['profile_id'])) {
    header('Location: ../index.php');
    exit;
}

// Récupération des variables envoyées par AJAX
$media_id = $_POST['media_id'];
$profile_id = $_SESSION['profile_id']; // Utilise le profile_id de la session

// Vérifier si le média est déjà liké par le profil
$query = "SELECT * FROM likes WHERE profile_id = :profile_id AND media_id = :media_id";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':profile_id', $profile_id, PDO::PARAM_INT);
$stmt->bindParam(':media_id', $media_id, PDO::PARAM_INT);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    // Si le média est déjà liké, supprimer le like
    $query = "DELETE FROM likes WHERE profile_id = :profile_id AND media_id = :media_id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':profile_id', $profile_id, PDO::PARAM_INT);
    $stmt->bindParam(':media_id', $media_id, PDO::PARAM_INT);
    $stmt->execute();

    echo "unliked"; // Réponse pour indiquer qu'il a été déliké
} else {
    // Si le média n'est pas encore liké, ajouter un like
    $query = "INSERT INTO likes (profile_id, media_id) VALUES (:profile_id, :media_id)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':profile_id', $profile_id, PDO::PARAM_INT);
    $stmt->bindParam(':media_id', $media_id, PDO::PARAM_INT);
    $stmt->execute();

    echo "liked"; // Réponse pour indiquer qu'il a été liké
}
?>
