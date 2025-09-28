<?php
session_start();
include(__DIR__ . '/../includes/db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profileId = intval($_POST['profile_id']);
    $userId = $_SESSION['user_id'];

    if (
        isset($_FILES['profile_image']) &&
        $_FILES['profile_image']['error'] === 0 &&
        preg_match('/^image\/(jpeg|png|webp)$/', $_FILES['profile_image']['type'])
    ) {
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid('profile_', true) . '.' . $ext;
        $uploadDir = __DIR__ . '/../uploads/';
        $targetPath = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {
            $stmt = $pdo->prepare("UPDATE profiles SET profile_image = ? WHERE profile_id = ? AND user_id = ?");
            $stmt->execute([$imageName, $profileId, $userId]);

            header("Location: ../pages/select_profile.php");
            exit;
        } else {
            echo "Erreur lors de l'upload du fichier.";
        }
    } else {
        echo "Fichier invalide ou erreur d'envoi.";
    }
}
?>
