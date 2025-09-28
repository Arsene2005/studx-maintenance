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
    header('Location: profile.php');
    exit;
}

$profileId = $_SESSION['profile_id'];
$defaultProfileImage = "https://static.vecteezy.com/system/resources/previews/020/911/740/non_2x/user-profile-icon-profile-avatar-user-icon-male-icon-face-icon-profile-icon-free-png.png";

// GESTION DE L'UPLOAD DE NOUVELLE IMAGE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['new_profile_image'])) {
    $uploadDir = __DIR__ . '/../uploads/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    $file = $_FILES['new_profile_image'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (in_array($mime, $allowedTypes) && $file['size'] <= 2 * 1024 * 1024) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFileName = uniqid('profile_', true) . '.' . $ext;
        $uploadPath = $uploadDir . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $stmt = $pdo->prepare("UPDATE profiles SET profile_image = :image WHERE profile_id = :id");
            $stmt->execute([
                ':image' => $newFileName,
                ':id' => $profileId
            ]);
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// RÉCUPÉRATION IMAGE DE PROFIL
try {
    $stmt = $pdo->prepare("SELECT profile_image FROM profiles WHERE profile_id = :profile_id");
    $stmt->bindParam(':profile_id', $profileId, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $profileImage = !empty($result['profile_image']) ? '../uploads/' . $result['profile_image'] : $defaultProfileImage;
} catch (PDOException $e) {
    error_log("Erreur lors de la récupération de l'image de profil: " . $e->getMessage());
    $profileImage = $defaultProfileImage;
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Navbar avec photo modifiable</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        nav {
            background-color: #111;
            color: white;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 30px;
        }

        .logo img {
            height: 40px;
        }

        .links a {
            margin: 0 10px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .links a:hover {
            color: #f90;
        }

        .search-bar input[type="text"] {
            padding: 5px;
            border-radius: 5px;
            border: none;
        }

        .search-bar button {
            padding: 5px 8px;
            border: none;
            background-color: #f90;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        .profile {
            position: relative;
            width: 45px;
            height: 45px;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
        }

        .editable-profile .edit-overlay {
            position: absolute;
            bottom: -5px;
            right: -5px;
            background-color: #000000aa;
            color: white;
            font-size: 12px;
            padding: 2px 5px;
            border-radius: 50%;
            cursor: pointer;
            display: none;
        }

        .editable-profile:hover .edit-overlay {
            display: block;
        }

        .burger-menu {
            display: none;
            flex-direction: column;
            gap: 4px;
            cursor: pointer;
        }

        .burger-menu div {
            width: 25px;
            height: 3px;
            background-color: white;
        }

        .dropdown-menu {
            display: none;
            background-color: #111;
            padding: 20px;
        }

        .dropdown-menu a {
            display: block;
            margin: 10px 0;
            color: white;
            text-decoration: none;
        }

        .close-menu {
            font-size: 24px;
            color: white;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .links, .search-bar {
                display: none;
            }

            .burger-menu {
                display: flex;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="navbar">
        <div class="logo">
            <a href="../pages/index.php">
                <img src="https://studx.fr/wp-content/uploads/2024/09/def38b8a-b325-4de9-b5df-55acfcf00457.png" alt="logo">
            </a>
        </div>

        <div class="links">
            <a href="../pages/index.php">ACCUEIL</a>
            <a href="../pages/movies.php">FILM</a>
            <a href="../pages/series.php">SÉRIES</a>
            <a href="../pages/podcasts.php">PODCAST</a>
            <a href="../pages/contact.php">CONTACT</a>
            <a href="../pages/account.php">COMPTE</a>
        </div>

        <div class="search-bar">
            <form action="../pages/search.php" method="GET">
                <input type="text" name="query" placeholder="Tapez votre recherche ici..." required>
                <button type="submit">&#128269;</button>
            </form>
        </div>

        <div class="profile editable-profile">
            <form action="" method="POST" enctype="multipart/form-data" id="profilePhotoForm">
                <input type="file" name="new_profile_image" id="profilePhotoInput" accept="image/*" style="display: none;" onchange="document.getElementById('profilePhotoForm').submit();">
                <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="profil" class="profile-img" onclick="document.getElementById('profilePhotoInput').click();">
                <div class="edit-overlay" onclick="document.getElementById('profilePhotoInput').click();">🖊️</div>
            </form>
        </div>

        <div class="burger-menu" onclick="toggleMenu()">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <div class="dropdown-menu" id="dropdownMenu">
        <span class="close-menu" onclick="toggleMenu()">×</span>

        <div class="dropdown-search">
            <input type="text" id="dropdownSearchInput" placeholder="Rechercher...">
            <button onclick="searchMedia()">Rechercher</button>
        </div>

        <a href="../pages/index.php">Accueil</a>
        <a href="../pages/movies.php">Film</a>
        <a href="../pages/series.php">Séries</a>
        <a href="../pages/podcasts.php">Podcast</a>
        <a href="../pages/contact.php">Contact</a>
        <a href="../pages/profile.php">Profil</a>
        <a href="../pages/account.php">Compte</a>
    </div>
</nav>

<script>
    function toggleMenu() {
        const menu = document.getElementById("dropdownMenu");
        menu.style.display = (menu.style.display === "block") ? "none" : "block";
    }

    function searchMedia() {
        let query = document.getElementById('dropdownSearchInput')?.value.trim();
        if (query) {
            window.location.href = `../pages/search.php?query=${encodeURIComponent(query)}`;
        }
    }
</script>

</body>
</html>
<?php
// Fermer la connexion PDO      