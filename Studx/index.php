<?php 
include("includes\db.php");
include(__DIR__ . '\includes\functions.php');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Studx - Films, Séries, Podcasts">
    <title>Studx</title>
    <link rel="stylesheet" href="assets\css\swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets\css\index.css">
    <link rel="stylesheet" href="assets\css\index.css">
    <link rel="stylesheet" href="assets\css\footer.css">
    <link rel="stylesheet" href="assets\css\responsive.css">
    <link rel="stylesheet" href="assets\css\header.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <script src="assets\js\index.js" defer></script>
    <script src="assets\js\global.js" defer></script>
    <script src="assets\js\swiper-bundle.min.js"></script>
</head>
<style>
.bas_auth {
    font-family: "Open Sans", serif;
    font-weight: 500;
}

.auth-container {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 50px;
}

.btn {
    padding: 15px 30px;
    border: none;
    border-radius: 25px;
    font-size: 18px;
    cursor: pointer;
    background-color: rgba(166, 147, 243, 0.5);
    transition: transform 0.2s ease, background-color 0.3s ease;
}

.btn:hover {
    transform: scale(1.1);
    background-color: rgba(166, 147, 243, 0.7);
}

.form-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.hidden {
    display: none;
}

.form-container {
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    width: 400px;
}

.auth-form input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.auth-form h2 {
    margin-bottom: 20px;
    text-align: center;
}

.submit-btn {
    background-color: #6c5ce7;
    color: white;
}

.submit-btn:hover {
    background-color: #574b90;
}

.error-message { 
    color: red; margin-bottom: 10px; 
}

</style>
<head>
  <div class="navbar">
    <div class="logo">
      <a href="..\pages\index.php">
        <img src="https://studx.fr/wp-content/uploads/2024/09/def38b8a-b325-4de9-b5df-55acfcf00457.png" alt="logo">
      </a>
    </div>
  </div>        
</head>
<body>

<div class="slider">
  <div class="swiper-container">
    <div class="swiper-wrapper">
        <?php foreach ($images as $image): ?>
        <div class="swiper-slide">
            <img src="<?php echo $image['affiche_du_media']; ?>" alt="Image">
            <div class="content-wrapper">
                <div class="new-tag">Nouveauté</div>
                <h1 class="main-title"><?php echo $image['titre_du_media']; ?></h1>
                <div class="details">
                    <span class="imdb">IMDb</span>
                    <span><?php echo $image['nombre_de_likes_du_media']; ?> Likes</span>
                    <span><?php echo date('Y', strtotime($image['date_de_sortie'])); ?></span>
                    <span>HD</span>
                </div>
                <p class="description"><?php echo $image['description_du_media']; ?></p>
                <a href="details.php?id=<?php echo $image['id_du_media']; ?>" class="cta">Regardez maintenant</a>
            </div>
            <div class="age-limit"><?php echo $image['age_limite']; ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <!-- Pagination -->
    <div class="swiper-pagination"></div>
  </div>
</div>

<!-- Section en bas -->
<div class="bottom-section">
    <div class="left-content">
        <img src="https://studx.fr/wp-content/uploads/2024/09/Copie-de-Yellow-Pink-500k-Subscribers-YouTube-Thumbnail-e1726333748945.png" alt="Image promotionnelle">
    </div>
    <div class="right-content">
        <h2>Le meilleur choix pour une excellente expérience <u>streaming</u></h2>

        <div class="content">
            <img src="https://studx.fr/wp-content/uploads/2020/11/icon01.png" alt="Icone">
            <div>
                <h4>Accès en voyage</h4>
                <p>Gardez l'accès à votre contenu de divertissement tout en parcourant le monde. Choisissez parmi nos contenus.</p>
            </div>
        </div>

        <div class="content">
            <img src="https://studx.fr/wp-content/uploads/2020/11/icon02.png" alt="Icone">
            <div>
                <h4>Diffusion sans interruption</h4>
                <p>Pas de panne, les lectures vidéos sont fluides !</p>
            </div>
        </div>

        <div class="content">
            <img src="https://studx.fr/wp-content/uploads/2020/11/icon03.png" alt="Icone">
            <div>
                <h4>Restez en sécurité à tout moment</h4>
                <p>Accédez et profitez en toute sécurité de votre contenu préféré, même sur le Wi-Fi public.</p>
            </div>
        </div>

        <div class="content">
            <img src="https://studx.fr/wp-content/uploads/2020/12/devices01.png" alt="Icone">
            <div>
                <h4>Contenu hebdomadaire</h4>
                <p>Chaque semaine, et plus généralement le vendredi, la plateforme sera alimentée de nouveaux contenus. Notification par mail.</p>
            </div>
        </div>
    </div>
</div>
<div class="auth-container">
    <button class="btn" id="signup-btn">S'inscrire</button>
    <button class="btn" id="login-btn">Se connecter</button>
</div>

<div class="form-overlay hidden" id="form-overlay">
    <div class="form-container">
        <!-- Formulaire d'inscription -->
        <form id="signup-form" class="auth-form hidden">
            <h2>Inscription</h2>
            <div id="signup-error" class="error-message"></div>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" id="password" placeholder="Mot de passe" required>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirmer le mot de passe" required>
            <button type="submit" class="btn submit-btn">S'inscrire</button>
        </form>

        <!-- Formulaire de connexion -->
        <form id="login-form" class="auth-form hidden">
            <h2>Connexion</h2>
            <div id="login-error" class="error-message"></div>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit" class="btn submit-btn">Se connecter</button>
        </form>
    </div>
</div>

<script>
    const signupBtn = document.getElementById('signup-btn');
    const loginBtn = document.getElementById('login-btn');
    const formOverlay = document.getElementById('form-overlay');
    const signupForm = document.getElementById('signup-form');
    const loginForm = document.getElementById('login-form');

    signupBtn.addEventListener('click', () => {
        formOverlay.classList.remove('hidden');
        signupForm.classList.remove('hidden');
        loginForm.classList.add('hidden');
    });

    loginBtn.addEventListener('click', () => {
        formOverlay.classList.remove('hidden');
        loginForm.classList.remove('hidden');
        signupForm.classList.add('hidden');
    });

    formOverlay.addEventListener('click', (e) => {
        if (e.target === formOverlay) {
            formOverlay.classList.add('hidden');
        }
    });

    // Validation et soumission du formulaire d'inscription
    signupForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        const errorDiv = document.getElementById('signup-error');

        // Vérification des contraintes du mot de passe
        const passwordRegex = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
        if (!passwordRegex.test(password)) {
            errorDiv.textContent = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
            return;
        }

        // Vérification de la correspondance des mots de passe
        if (password !== confirmPassword) {
            errorDiv.textContent = "Les mots de passe ne correspondent pas.";
            return;
        }

        // Soumission avec AJAX
        const formData = new FormData(this);
        fetch('config/signup.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                errorDiv.textContent = data.message;
            }
        })
        .catch(error => console.error('Erreur:', error));
    });

    // Soumission du formulaire de connexion
    loginForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const formData = new FormData(this);
        fetch('config/login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            const errorDiv = document.getElementById('login-error');
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                errorDiv.textContent = data.message;
            }
        })
        .catch(error => console.error('Erreur:', error));
    });
</script>

</body>
</html>