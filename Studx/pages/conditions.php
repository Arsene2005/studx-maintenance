<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Conditions d'utilisation - Studx</title>
    <style>
        :root {
            --primary-color:rgb(195, 147, 207);
            --text-color: #1e1e1e;
            --subtext-color: #555;
            --bg-color: #f9f9f9;
            --card-bg: #ffffff;
            --radius: 12px;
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
            padding: 40px 30px;
            background-color: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.06);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 40px;
        }

        h2 {
            color: var(--subtext-color);
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .section {
            margin-bottom: 30px;
        }

        p {
            color: var(--subtext-color);
            line-height: 1.7;
            margin: 0 0 15px;
        }

        ul {
            margin: 10px 0 0 20px;
            padding: 0;
        }

        .back-link {
            display: inline-block;
            margin-top: 40px;
            padding: 12px 24px;
            background-color: var(--primary-color);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .back-link:hover {
            background-color:rgb(198, 124, 224);
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 20px;
                margin: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Conditions d'utilisation de Studx</h1>

        <div class="section">
            <h2>1. Acceptation des conditions</h2>
            <p>En accédant au site Studx, vous acceptez sans réserve les présentes conditions générales d'utilisation. Si vous n'acceptez pas ces conditions, veuillez ne pas utiliser nos services.</p>
        </div>

        <div class="section">
            <h2>2. Utilisation du service</h2>
            <p>Studx vous accorde une licence limitée, non exclusive et non transférable pour accéder à son contenu et l'utiliser à des fins personnelles et non commerciales uniquement.</p>
        </div>

        <div class="section">
            <h2>3. Propriété intellectuelle</h2>
            <p>L’ensemble du contenu présent sur Studx (textes, images, vidéos, logo, code, etc.) est protégé par les lois en vigueur sur la propriété intellectuelle. Toute reproduction ou diffusion sans autorisation est strictement interdite.</p>
        </div>

        <div class="section">
            <h2>4. Responsabilité</h2>
            <p>Studx ne saurait être tenu responsable en cas de dommages directs ou indirects liés à l’utilisation de son site ou à l’indisponibilité temporaire de ses services.</p>
        </div>

        <div class="section">
            <h2>5. Modifications</h2>
            <p>Nous nous réservons le droit de modifier ces conditions d'utilisation à tout moment. Les utilisateurs seront informés en cas de changement significatif.</p>
        </div>

        <a href="../pages/index.php" class="back-link">← Retour à l'accueil</a>
    </div>

    <?php include("../includes/footer.php"); ?>
</body>
</html>
