
<?php
include("..\includes\header.php");
include(__DIR__ . '\..\includes\navbar.php');

require '..\includes\db.php';

// Vérification de la présence de l'identifiant du média dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Identifiant du média manquant.");
}

$media_id = intval($_GET['id']); // Sécuriser l'entrée utilisateur

// Requête SQL pour récupérer les détails du média
$query3 = "
       SELECT 
    m.media_id,
    m.title AS media_title,
    m.description AS media_description,
    m.subtitle,
    m.production,
    m.director,
    m.release_date,
    m.age_limit,
    m.num_views,
    m.category_id,
    m.created_at,
    m.updated_at,
    m.movie_slider_tagline,
    m.select_quality,
    m.imdb_score,
    m.movie_range,
    m.language,
    m.primary_image_url AS primary_image, -- Remplacement de media_images
    m.primary_url,
    GROUP_CONCAT(DISTINCT g.genre_name SEPARATOR ', ') AS genres,
    s.season_id,
    s.season_number,
    s.title AS season_title,
    s.description AS season_description,
    s.release_date AS season_release_date,
    e.episode_id,
    e.title AS episode_title,
    e.description AS episode_description,
    e.duration,
    e.release_date AS episode_release_date,
    e.video_url AS episode_url,
    (SELECT COUNT(*) FROM likes l WHERE l.media_id = m.media_id) AS num_likes,
    GROUP_CONCAT(DISTINCT c.comment_text SEPARATOR ' | ') AS comments
FROM 
    media m
LEFT JOIN media_genres mg ON m.media_id = mg.media_id
LEFT JOIN genres g ON mg.genre_id = g.genre_id
LEFT JOIN seasons s ON m.media_id = s.media_id
LEFT JOIN episodes e ON s.season_id = e.season_id
LEFT JOIN comments c ON m.media_id = c.media_id
WHERE 
    m.visible = 1
    AND m.media_id = :media_id
GROUP BY 
    m.media_id, s.season_id, e.episode_id;
";



$stmt = $pdo->prepare($query3);
$stmt->bindParam(':media_id', $media_id, PDO::PARAM_INT);
$stmt->execute();

$mediaDetails = $stmt->fetchAll();

// Vérification si des détails sont trouvés
if (!$mediaDetails) {
    die("Média introuvable ou non visible.");
}

// Informations principales sur le média
$mainMedia = $mediaDetails[0];

// Si une vidéo principale existe
$video_url = $mainMedia['primary_url'] ?? '';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($mainMedia['media_title']); ?></title>
    <style>
        /* Styles Globaux */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: grey;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 5px;
            background-color:white;
        }

        /* Section Vidéo */
        .video-container {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            border: solid;
            background-color: #141414;
            padding:20px;
            padding-top: 50px;
        }

        iframe {
            width: 900px;
            height: 506px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.8);
        }

        /* Informations du Média */
        .media-details {
            display: flex;
            justify-content: space-between;
            width: 90%;
            max-width: 1200px;
            margin-top: 30px;
            color:black;
        }

        .media-info {
            flex: 1;
            padding: 10px;
            margin-right: 20px;
        }

        .media-info h1 {
            font-size: 4em;
            margin-bottom: 30px;
            font-family: "Open Sans", serif;
            font-weight: 500;
        }

        .media-info p {
            font-size: 1.1em;
            margin-bottom: 15px;
            font-family: "Open Sans", serif;
            font-weight: 300;
        }

        .media-info .meta {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .media-info .meta .badge {
            background-color: #4CAF50;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }

        .media-info .meta span {
            margin-left: 20px;
        }

        .media-info .meta span:first-of-type {
            margin-left: 10px;
        }

        .media-image img {
            max-width: 300px;
            height: auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.8);
        }

        .episode-list {
            width: 90%;
            max-width: 1200px;
            margin-top: 50px;
            padding: 20px;
        }

        .episode-list h3 {
            font-size: 1.8em;
            margin-bottom: 20px;
        }

        .season-item {
            margin-bottom: 40px;
        }

        .season-item h4 {
            font-size: 1.5em;
            margin-bottom: 15px;
        }

        .episode-item {
            display: flex;
            justify-content: space-between;
            margin: 20px;
            padding: 10px;
            border: 1px solid grey;
            border-radius: 15px;
            background-color: white;
            transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .episode-item:hover {
            background-color: rgba(0, 0, 0, 0.05);
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.13);
        }

        .episode-item p {
            font-size: 1.1em;
        }

        .imdb{
            background: #ffc107;
            color: #000;
            font-weight: bold;
            border-radius:2px;
            padding:2px;
        }

        .hd1{
            border: 1px, solid, black;
        }

        .hd2{
            margin-right: -15px;
        }

        .hd{
            border: 1px, solid, black;
            background-color: black;
            color:white;
            font-weight: bold;
            padding-left: 5px; 
            padding-right: 5px; 
        }

        .bouton_action {
            display: flex;
            justify-content: flex-start;
            margin: 20px;
            width: 100%;
            margin-top:100px;
        }

        .bouton_action button {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 10px 20px;
            border-radius: 50px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
            display: flex;
            align-items: center;
        }

        .bouton_action button:hover {
            background-color:rgba(0, 0, 0, 0.11);
            transform: scale(1.1);
        }

        .bouton_action svg {
            margin-right: 8px;
        }

        .like-count {
            font-size: 1.2em;
            font-weight: bold;
            margin: 20px;
        }

        .like, .deaslike, .watch_later {
            margin:5px;
        }

        .favorite{
            margin:5px;
            font-family: "Open Sans", serif;
            font-weight: 500;
            font-size:15px;
        }

        /* Détails de l'épisode */
.episode-details {
    margin-left: 10px;
    display: none;
    width: 90%;
    max-width: 1200px;
    margin-top: 30px;
    color: black; /* Même couleur de texte que dans la section Informations du Média */
}

.episode-details h3 {
    font-size: 1.8em;
    margin-bottom: 20px;
    font-family: "Open Sans", serif;
    font-weight: 500; /* Même police et poids que le titre du média */
}

.episode-details .episode-info {
    font-family: "Open Sans", serif;
    font-weight: 300; /* Même poids que la description du média */
}

.episode-details .episode-info p {
    font-size: 1.1em;
    margin-bottom: 15px;
}

.episode-details .episode-info strong {
    font-weight: 500; /* Fort accent sur les titres */
}


    </style>
</head>
<body>

<div class="container">
    <!-- Section Vidéo -->
    <div class="video-container">
        <iframe src="<?php echo htmlspecialchars($video_url); ?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>

    <!-- Section Informations du Média -->
    <div class="media-details">
        <div class="media-info">
            <?php if (!empty($mainMedia['media_title'])): ?>
                <h1><?php echo htmlspecialchars($mainMedia['media_title']); ?></h1>
            <?php endif; ?>
            
            <div class="meta">
                <?php if (!empty($mainMedia['age_limit'])): ?>
                    <div class="badge">+<?php echo htmlspecialchars($mainMedia['age_limit']); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($mainMedia['imdb_score'])): ?>
                    <span class="imdb">IMDb</span>
                    <span><?php echo htmlspecialchars($mainMedia['imdb_score']); ?></span>
                <?php endif; ?>
                
                <?php if (!empty($mainMedia['release_date'])): ?>
                    <span><?php echo htmlspecialchars(date("Y", strtotime($mainMedia['release_date']))); ?></span>
                <?php endif; ?>

                <?php if (!empty($mainMedia['language'])): ?>
                    <span><?php echo htmlspecialchars($mainMedia['language']); ?></span>
                <?php endif; ?>
                
                <?php if (!empty($mainMedia['select_quality'])): ?>
                    <span class="hd1">
                    <span class="hd2"><?php echo htmlspecialchars($mainMedia['select_quality']); ?></span><span class="hd">HD</span></span>
                <?php endif; ?>
                
                <?php if (!empty($mainMedia['genres'])): ?>
                    <span style="color: red; font-weight: bold;">Contenu réservé - <?php echo htmlspecialchars($mainMedia['genres']); ?></span>
                <?php endif; ?>

            </div>
            
            <?php if (!empty($mainMedia['director'])): ?>
                <p><strong>Réalisateur :</strong> <?php echo htmlspecialchars($mainMedia['director']); ?></p>
            <?php endif; ?>
            
            <?php if (!empty($mainMedia['production'])): ?>
                <p><strong>Production :</strong> <?php echo htmlspecialchars($mainMedia['production']); ?></p>
            <?php endif; ?>
            
            <?php if (!empty($mainMedia['media_description'])): ?>
                <p><strong>Description :</strong></p>
                <p><?php echo nl2br(htmlspecialchars($mainMedia['media_description'])); ?></p>
            <?php endif; ?>
        </div>

        <div class="media-image">
            <img src="<?php echo htmlspecialchars($mainMedia['primary_image']); ?>" alt="Image du média">
        </div>
    </div>

    <!-- Détails de l'épisode sélectionné -->
    <div class="episode-details">
        <div class="episode-info">
            <h4 id="episode-title"></h4>
            <p><strong>Description:</strong> <span id="episode-description"></span></p>
            <p><strong>Durée:</strong> <span id="episode-duration"></span> minutes</p>
            <p><strong>Date de sortie:</strong> <span id="episode-release-date"></span></p>
        </div>
    </div>


    <div class="bouton_action">
        <button class="favorite">
            favori <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="#434343"><path d="M333.33-259 480-347l146.67 89-39-166.67 129-112-170-15L480-709l-66.67 156.33-170 15 129 112.34-39 166.33ZM233-120l65-281L80-590l288-25 112-265 112 265 288 25-218 189 65 281-247-149-247 149Zm247-353.33Z"/></svg>
        </button>
        <button class="like">
            <svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#434343"><path d="M717.33-120H274.67v-514.67L553.33-920 596-882.67q6.33 5.67 9.83 15.67t3.5 22.33v11.34l-44.66 198.66H850q26.67 0 46.67 20t20 46.67v81.23q0 7.1.33 14.77t-2.33 14.67L790.67-170q-8.92 20.83-29.73 35.42Q740.13-120 717.33-120Zm-376-66.67H726l124-292.66V-568H481.33l53.34-239.33-193.34 200.66v420Zm0-420v420-420Zm-66.66-28V-568H146v381.33h128.67V-120H79.33v-514.67h195.34Z"/></svg>
        </button> 
        <span class="like-count"><?php echo $mainMedia['num_likes']; ?> likes</span>
        <button class="deaslike">
            <svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#434343"><path d="M241.33-840H684v514.67L405.33-40l-42.66-37.33Q356.33-83 352.83-93t-3.5-22.33v-11.34L394-325.33H108.67q-26.67 0-46.67-20T42-392v-81.23q0-7.1-.33-14.77-.34-7.67 2.33-14.67L168-790q8.92-20.83 29.73-35.42Q218.54-840 241.33-840Zm376 66.67H232.67l-124 292.66V-392h368.66L424-152.67l193.33-200.66v-420Zm0 420v-420 420Zm66.67 28V-392h128.67v-381.33H684V-840h195.33v514.67H684Z"/></svg>
        </button>
        <button class="watch_later">
            <svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#434343"><path d="M120-326.67v-66.66h293.33v66.66H120ZM120-490v-66.67h460V-490H120Zm0-163.33V-720h460v66.67H120ZM646.67-160v-166.67H480v-66.66h166.67V-560h66.66v166.67H880v66.66H713.33V-160h-66.66Z"/></svg>
        </button>
    </div>


    <!-- Section Liste des Saisons et Épisodes -->
    <?php if (!empty($mainMedia['episode_url'])): ?>
    <div class="episode-list">
        <?php 
        $currentSeasonNumber = null;
        foreach ($mediaDetails as $episode):
            // Si la saison change, on affiche un nouveau titre de saison
            if ($episode['season_number'] !== $currentSeasonNumber):
                $currentSeasonNumber = $episode['season_number']; // Mise à jour du numéro de saison
        ?>
                <div class="season-item">
                    <h4>Saison <?php echo htmlspecialchars($episode['season_number']); ?> : <?php echo htmlspecialchars($episode['season_title']); ?></h4>
                    <p><?php echo htmlspecialchars($episode['season_description']); ?></p>
                    <div class="episode-items">
        <?php endif; ?>
        
            <div class="episode-item" data-url="<?php echo htmlspecialchars($episode['episode_url']); ?>" data-title="<?php echo htmlspecialchars($episode['episode_title']); ?>" data-description="<?php echo htmlspecialchars($episode['episode_description']); ?>" data-duration="<?php echo htmlspecialchars($episode['duration']); ?>" data-release-date="<?php echo date("d M Y", strtotime($episode['episode_release_date'])); ?>">
                <div class="episode-info">
                    <h5><?php echo "Épisode " . htmlspecialchars($episode['episode_id']) . ": " . htmlspecialchars($episode['episode_title']); ?></h5>
                    <p><?php echo htmlspecialchars($episode['episode_description']); ?></p>
                </div>
            </div>

        <?php endforeach; ?>
                    </div> <!-- Fin des épisodes -->
                </div> <!-- Fin de la saison -->
    </div>
    <?php endif; ?>

</body>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Sélectionne tous les éléments d'épisode
        const episodeItems = document.querySelectorAll('.episode-item');
        const videoIframe = document.querySelector('iframe'); // L'iframe où la vidéo est affichée
        const episodeDetailsSection = document.querySelector('.episode-details'); // Section des détails de l'épisode
        const episodeTitle = document.getElementById('episode-title');
        const episodeDescription = document.getElementById('episode-description');
        const episodeDuration = document.getElementById('episode-duration');
        const episodeReleaseDate = document.getElementById('episode-release-date');

        // Ajoute un écouteur d'événement pour chaque épisode
        episodeItems.forEach(item => {
            item.addEventListener('click', function () {
                // Récupère l'URL de l'épisode depuis l'attribut data-url
                const episodeUrl = item.getAttribute('data-url');
                const title = item.getAttribute('data-title');
                const description = item.getAttribute('data-description');
                const duration = item.getAttribute('data-duration');
                const releaseDate = item.getAttribute('data-release-date');

                // Met à jour le src de l'iframe avec l'URL de l'épisode
                videoIframe.src = episodeUrl;

                // Met à jour les détails de l'épisode
                episodeTitle.textContent = title;
                episodeDescription.textContent = description;
                episodeDuration.textContent = duration;
                episodeReleaseDate.textContent = releaseDate;

                // Affiche la section des détails de l'épisode
                episodeDetailsSection.style.display = 'block';

                // Optionnellement, on pourrait aussi faire défiler l'écran vers la vidéo
                videoIframe.scrollIntoView({ behavior: 'smooth' });
            });
        });
    });
</script>



