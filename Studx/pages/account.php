<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

if (!isset($_SESSION['profile_id'])) {
    header('Location: select_profile.php');
    exit;
}

$userId = $_SESSION['user_id'];
$profileId = $_SESSION['profile_id'];
$defaultImage = "https://static.vecteezy.com/system/resources/previews/020/911/740/non_2x/user-profile-icon-profile-avatar-user-icon-male-icon-face-icon-profile-icon-free-png.png";

// Récupération des infos du profil
$stmt = $pdo->prepare("SELECT profile_name, profile_image FROM profiles WHERE profile_id = ? AND user_id = ?");
$stmt->execute([$profileId, $userId]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

$profileName = $profile['profile_name'] ?? 'Utilisateur';
$profileImage = !empty($profile['profile_image']) ? "../uploads/" . $profile['profile_image'] : $defaultImage;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .profile-container {
            text-align: center;
            margin-top: 60px;
        }
        .profile-container img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .profile-container h2 {
            margin-bottom: 20px;
        }
        .profile-actions a, .profile-actions form {
            display: inline-block;
            margin: 10px;
        }
        .profile-actions button, .profile-actions a.button-link {
            padding: 10px 20px;
            background-color:rgb(203, 150, 213);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }
        .profile-actions button:hover, .profile-actions a.button-link:hover {
            background-color:rgb(187, 137, 195);
        }
    </style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="profile-container">
    <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Photo de profil">
    <h2><?php echo htmlspecialchars($profileName); ?></h2>

    <div class="profile-actions">
        <!-- Changer de profil -->
        <a href="http://localhost/studx/Studx/pages/profile.php" class="button-link">Changer de profil</a>

        <!-- Déconnexion -->
        <form action="../config/process_logout.php" method="POST">
            <button type="submit">Se déconnecter</button>
        </form>
    </div>
</div>

</body>
</html>
