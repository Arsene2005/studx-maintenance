<?php
session_start();
include(__DIR__ . '/../includes/db.php');

// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

// Récupération des profils de l'utilisateur
$userId = $_SESSION['user_id'];
$query = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
$query->execute([$userId]);
$profiles = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisissez un profil</title>
    <link rel="stylesheet" href="../assets/css/profile.css">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color:rgb(202, 130, 197);
            color: #fff;
            text-align: center;
            padding: 50px;
        }

        .profiles-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin: 30px;
        }

        .profile-card {
            background: #2d2d2d;
            border-radius: 15px;
            padding: 20px;
            width: 150px;
            text-align: center;
            box-shadow: 0 5px 15px rgb(202, 130, 197);
            transition: transform 0.2s ease;
            cursor: pointer;
        }

        .profile-card:hover {
            transform: scale(1.1);
        }

        .profile-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 15px;
            background: #444;
            display: inline-block;
            overflow: hidden;
        }

        .profile-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .profile-name {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .add-profile {
            background: #444;
            color: #fff;
            font-size: 18px;
            padding: 20px;
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .add-profile:hover {
            transform: scale(1.1);
            background: #666;
        }
    </style>
    <script>
        function selectProfile(profileId) {
            // Créer un formulaire et soumettre avec profile_id
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '../config/select_profile.php';

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'profile_id';
            input.value = profileId;

            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</head>
<body>

<h1>Bienvenue, choisissez un profil</h1>

<div class="profiles-container">
    <?php foreach ($profiles as $profile): ?>
        <div class="profile-card">
            <!-- Clic uniquement sur l'image -->
            <div class="profile-image" onclick="selectProfile(<?php echo $profile['profile_id']; ?>)">
                <?php if ($profile['profile_image']): ?>
                    <img src="../uploads/<?php echo htmlspecialchars($profile['profile_image']); ?>" alt="Profile Image">
                <?php else: ?>
                    <img src="https://static.vecteezy.com/system/resources/previews/020/911/740/non_2x/user-profile-icon-profile-avatar-user-icon-male-icon-face-icon-profile-icon-free-png.png" alt="profil">
                <?php endif; ?>
            </div>

            <!-- Nom cliquable -->
            <div class="profile-name" onclick="selectProfile(<?php echo $profile['profile_id']; ?>)">
                <?php echo htmlspecialchars($profile['profile_name']); ?>
            </div>

            <?php if ($profile['kids']): ?>
                <small>Profil Kids</small>
            <?php endif; ?>

            <!-- Formulaire visible et cliquable -->
            <form action="../config/upload_photo.php" method="POST" enctype="multipart/form-data" style="margin-top: 10px;">
                <input type="file" name="profile_image" accept="image/*" required style="margin-bottom: 5px; font-size: 12px;">
                <input type="hidden" name="profile_id" value="<?php echo $profile['profile_id']; ?>">
                <button type="submit" style="padding: 5px 10px; font-size: 12px; border: none; background: #555; color: white; border-radius: 5px; cursor: pointer;">
                    Modifier la photo
                </button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>





<?php
include("../includes/footer.php")
?>