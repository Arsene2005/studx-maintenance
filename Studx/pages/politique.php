<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Politique de confidentialité - Studx</title>
    <style>
        :root {
            --primary-color:rgb(183, 128, 200);
            --text-color: #222;
            --subtext-color: #555;
            --bg-color: #f9f9f9;
            --card-bg: #ffffff;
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
            line-height: 1.7;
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
            background-color:rgb(195, 147, 209);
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
        <h1>Politique de confidentialité de Studx</h1>

        <div class="section">
            <h2>1. Collecte d'informations</h2>
            <p>Nous collectons certaines informations lorsque vous utilisez Studx, telles que votre nom d'utilisateur, votre adresse e-mail, votre adresse IP et vos préférences de visionnage.</p>
        </div>

        <div class="section">
            <h2>2. Utilisation des informations</h2>
            <p>Ces informations sont utilisées pour personnaliser votre expérience, fournir des recommandations, assurer la sécurité du service et améliorer nos fonctionnalités.</p>
        </div>

        <div class="section">
            <h2>3. Partage des données</h2>
            <p>Nous ne partageons pas vos données personnelles avec des tiers sauf pour :</p>
            <ul>
                <li>Des partenaires de confiance impliqués dans la prestation de nos services</li>
                <li>Respecter la loi ou les obligations légales</li>
                <li>Prévenir les fraudes ou activités malveillantes</li>
            </ul>
        </div>

        <div class="section">
            <h2>4. Vos droits</h2>
            <p>Conformément au RGPD, vous disposez d’un droit d’accès, de rectification, de suppression et d’opposition concernant vos données. Pour exercer vos droits, contactez-nous à l'adresse suivante : <strong>contact@studx.fr</strong>.</p>
        </div>

        <div class="section">
            <h2>5. Sécurité</h2>
            <p>Nous mettons en œuvre des mesures techniques et organisationnelles pour protéger vos données contre l'accès non autorisé, la perte ou la modification.</p>
        </div>

        <a href="../pages/index.php" class="back-link">← Retour à l'accueil</a>
    </div>

   
</body>
</html>

<?php include("../includes/footer.php") ?>
