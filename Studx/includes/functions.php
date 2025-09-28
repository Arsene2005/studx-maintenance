<?php
// Récupérer les données pour les images et les informations associées
$query1 = "SELECT 
                m.media_id AS id_du_media,
                m.primary_image_url AS affiche_du_media,
                m.title AS titre_du_media,
                m.description AS description_du_media,
                COUNT(l.like_id) AS nombre_de_likes_du_media,
                mc.category_name AS categorie_du_media,
                m.release_date AS date_de_sortie,
                m.production AS production,
                m.director AS director,
                m.age_limit AS age_limite
            FROM 
                media m
            JOIN 
                media_categories mc ON m.category_id = mc.category_id
            LEFT JOIN 
                likes l ON m.media_id = l.media_id
            WHERE 
                m.visible = 1
            GROUP BY 
                m.media_id, m.primary_image_url, m.title, m.description, mc.category_name, m.release_date, m.production, m.director, m.age_limit
            ORDER BY 
                m.created_at DESC
            LIMIT 3";

$stmt = $pdo->prepare($query1);
$stmt->execute();
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);



// Requête SQL pour récupérer les données des médias, regroupées par genre
$query2 = "SELECT 
            m.media_id AS id_media,
            m.title,
            m.subtitle,
            m.description AS media_description,
            GROUP_CONCAT(DISTINCT g.genre_name ORDER BY g.genre_name ASC SEPARATOR ', ') AS genres,
            m.age_limit,
            COUNT(DISTINCT e.episode_id) AS number_of_episodes,
            SEC_TO_TIME(SUM(TIME_TO_SEC(e.duration))) AS total_duration,
            m.release_date,
            m.production,
            m.director,
            m.num_views,
            mc.category_name AS media_category,
            m.primary_image_url AS media_image_url
        FROM 
            media m
        LEFT JOIN 
            media_genres mg ON m.media_id = mg.media_id
        LEFT JOIN 
            genres g ON mg.genre_id = g.genre_id
        LEFT JOIN 
            seasons s ON m.media_id = s.media_id
        LEFT JOIN 
            episodes e ON s.season_id = e.season_id
        LEFT JOIN 
            media_categories mc ON m.category_id = mc.category_id
        GROUP BY 
            m.media_id, m.title, m.subtitle, m.description, m.age_limit, m.release_date, 
            m.production, m.director, m.num_views, mc.category_name, m.primary_image_url
        ORDER BY 
            m.release_date DESC";

$mediaData = $pdo->query($query2)->fetchAll(PDO::FETCH_ASSOC);

// Grouper les médias par catégorie
$mediaByCategorie = [];
foreach ($mediaData as $media) {
    $mediaByCategorie[$media['media_category']][] = $media;
}
?>