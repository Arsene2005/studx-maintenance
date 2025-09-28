<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact & Centre d'aide</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background-color: #0D0D0D;
            color: #FFFFFF;
            font-family: 'Arial', sans-serif;
            padding: 1rem;
        }

        h1, h2 {
            color: #C1A1FF;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .faq {
            margin-bottom: 3rem;
        }

        .faq-item {
            margin-bottom: 1.5rem;
            cursor: pointer;
        }

        .faq-item h3 {
            margin-bottom: 0.5rem;
            color: #C1A1FF;
        }

        .faq-item p {
            display: none;
            margin-left: 1rem;
        }

        form {
            background-color: #1A1A1A;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(193, 161, 255, 0.1);
        }

        input, textarea {
            width: 100%;
            padding: 1rem;
            margin: 0.5rem 0 1.5rem;
            border: none;
            border-radius: 8px;
            background-color: #2A2A2A;
            color: #FFF;
        }

        input::placeholder, textarea::placeholder {
            color: #aaa;
        }

        button {
            background-color: #C1A1FF;
            color: #000;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #a580e8;
        }

        .contact-button {
            text-align: center;
            margin-top: 2rem;
        }

        .contact-button a {
            text-decoration: none;
            background-color: #C1A1FF;
            color: #000;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: bold;
            display: inline-block;
        }

        .contact-button a:hover {
            background-color: #a580e8;
        }

        .confirmation {
            display: none;
            color: #C1A1FF;
            margin-top: 1rem;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Centre d'Aide</h1>
    <div class="faq">
        <div class="faq-item">
            <h3>Comment puis-je créer un compte ?</h3>
            <p>Rendez-vous sur la page d'inscription et suivez les étapes. C’est rapide et gratuit !</p>
        </div>
        <div class="faq-item">
            <h3>J’ai oublié mon mot de passe</h3>
            <p>Utilisez le lien “Mot de passe oublié” sur la page de connexion pour le réinitialiser.</p>
        </div>
        <div class="faq-item">
            <h3>Comment contacter l’assistance ?</h3>
            <p>Vous pouvez utiliser le formulaire ci-dessous ou cliquer sur le bouton en bas de page pour nous écrire directement.</p>
        </div>
    </div>

    <h2>Contactez-nous</h2>
    <form action="mailto:contact@votreentreprise.com" method="POST" enctype="text/plain" onsubmit="return showConfirmation()">
        <input type="text" name="name" placeholder="Votre nom" required>
        <input type="email" name="email" placeholder="Votre adresse email" required>
        <textarea name="message" rows="6" placeholder="Votre message..." required></textarea>
        <button type="submit">Envoyer</button>
        <div class="confirmation" id="confirmationMessage">Merci pour votre message ! Nous reviendrons vers vous rapidement.</div>
    </form>

    <div class="contact-button">
        <a href="mailto:contact@votreentreprise.com">Contacter l'entreprise</a>
    </div>

</div>

<script>
    // Animation pour les FAQ
    document.querySelectorAll(".faq-item").forEach(item => {
        item.addEventListener("click", () => {
            const p = item.querySelector("p");
            p.style.display = (p.style.display === "block") ? "none" : "block";
        });
    });

    // Message de confirmation après soumission
    function showConfirmation() {
        const msg = document.getElementById('confirmationMessage');
        msg.style.display = 'block';
        return true; // Continue le submit pour le mailto
    }
</script>

<?php include("../includes/footer.php"); ?>
</body>
</html>
