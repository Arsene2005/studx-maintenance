<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentions légales - Studx</title>
    <style>
        :root {
            --primary-color:rgb(234, 164, 234);
            --text-color: #333;
            --subtext-color: #555;
            --light-text: #777;
            --bg-color: #f9f9f9;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px 20px;
            background-color: var(--bg-color);
            color: var(--text-color);
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }

        h1 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 30px;
        }

        .section {
            margin-bottom: 25px;
        }

        h2 {
            color: var(--subtext-color);
            margin-bottom: 10px;
        }

        p {
            color: var(--light-text);
            line-height: 1.6;
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            text-decoration: none;
            color: white;
            background-color: var(--primary-color);
            padding: 10px 20px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .back-link:hover {
            background-color:rgb(211, 144, 218);
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Mentions légales</h1>

        <div class="section">
            <h2>Éditeur du site</h2>
            <p>Nom de l'entreprise : [Nom de votre entreprise]</p>
            <p>Adresse : [Votre adresse]</p>
            <p>Numéro de téléphone : [Votre numéro de téléphone]</p>
            <p>Adresse e-mail : [Votre adresse e-mail]</p>
        </div>

        <div class="section">
            <h2>Directeur de la publication</h2>
            <p>[Nom du directeur de la publication]</p>
        </div>

        <div class="section">
            <h2>Hébergeur du site</h2>
            <p>Nom de l'hébergeur : [Nom de l'hébergeur]</p>
            <p>Adresse de l'hébergeur : [Adresse de l'hébergeur]</p>
        </div>

        <a href="../pages/index.php" class="back-link">← Retour à l'accueil</a>
    </div>

    <?php include("../includes/footer.php") ?>
    
</body>
</html>
<?php
// Fin du fichier mentions légales