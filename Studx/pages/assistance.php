<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mentions légales - Studx</title>
    <style>
        :root {
            --primary-color:rgb(185, 130, 202);
            --text-color: #222;
            --subtext-color: #666;
            --bg-color: #f4f4f4;
            --card-bg: #fff;
            --border-radius: 12px;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            background-color: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        h1 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 40px;
        }

        h2 {
            color: var(--subtext-color);
            margin-bottom: 10px;
        }

        .section {
            margin-bottom: 30px;
        }

        p {
            line-height: 1.6;
            color: var(--subtext-color);
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 24px;
            background-color: var(--primary-color);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .back-link:hover {
            background-color:rgb(182, 135, 201);
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
                margin: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Mentions légales</h1>

        <div class="section">
            <h2>Éditeur du site</h2>
            <p>Nom de l'entreprise : <strong>[Nom de votre entreprise]</strong></p>
            <p>Adresse : [Votre adresse]</p>
            <p>Numéro de téléphone : [Votre numéro de téléphone]</p>
            <p>Adresse e-mail : <a href="mailto:[Votre adresse e-mail]">[Votre adresse e-mail]</a></p>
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
