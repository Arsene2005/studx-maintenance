<?php
session_start();
header('Content-Type: application/json');

include(__DIR__ . '/../includes/db.php');

// Vérifie que la requête est bien en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Requête invalide.']);
    exit;
}

$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$errors = [];

// Validation de l'email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Adresse email invalide.';
}

// Vérification unicité de l'email avant de hacher le mot de passe
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetchColumn() > 0) {
    $errors[] = 'Cet email est déjà utilisé.';
}

// Validation du mot de passe
if ($password !== $confirmPassword) {
    $errors[] = 'Les mots de passe ne correspondent pas.';
}

$passwordPattern = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';
if (!preg_match($passwordPattern, $password)) {
    $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.';
}

// Gestion des erreurs de validation
if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Traitement de la photo de profil
$photoName = null;
if (!empty($_FILES['photo']['name'])) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['photo']['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Format de photo non autorisé.']);
        exit;
    }

    if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'La photo dépasse 2 Mo.']);
        exit;
    }

    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $photoName = uniqid('user_', true) . '.' . $ext;
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $uploadPath = $uploadDir . $photoName;

    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors du téléchargement de la photo.']);
        exit;
    }
}

try {
    $pdo->beginTransaction();

    // Insertion utilisateur
    $stmt = $pdo->prepare("INSERT INTO users (email, password, role, photo) VALUES (?, ?, 'client', ?)");
    $stmt->execute([$email, $hashedPassword, $photoName]);
    $userId = $pdo->lastInsertId();

    // Création des profils par défaut
    $profiles = [
        ['name' => 'Kids', 'kids' => 1],
        ['name' => 'Profil 1', 'kids' => 0],
        ['name' => 'Profil 2', 'kids' => 0],
    ];
    $profileStmt = $pdo->prepare("INSERT INTO profiles (user_id, profile_name, kids) VALUES (?, ?, ?)");
    foreach ($profiles as $profile) {
        $profileStmt->execute([$userId, $profile['name'], $profile['kids']]);
    }

    $pdo->commit();
    $_SESSION['user_id'] = $userId;

    echo json_encode(['success' => true, 'redirect' => 'pages/profile.php']);
} catch (Exception $e) {
    $pdo->rollBack();
    error_log('Erreur inscription : ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur interne. Veuillez réessayer plus tard.']);
}
?>
