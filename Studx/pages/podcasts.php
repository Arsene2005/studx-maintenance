

<?php 
include("..\includes\db.php");
include("..\includes\header.php");
include(__DIR__ . '\..\includes\functions.php');
include(__DIR__ . '\..\includes\navbar.php');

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
                m.visible = 1 AND mc.category_name = 'podcast'
            GROUP BY 
                m.media_id, m.primary_image_url, m.title, m.description, mc.category_name, m.release_date, m.production, m.director, m.age_limit
            ORDER BY 
                m.created_at DESC
            LIMIT 3";

$stmt = $pdo->prepare($query1);
$stmt->execute();
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);



$query4 = "SELECT 
    g.genre_name AS genre,
    m.media_id AS id_media,
    m.title,
    m.subtitle,
    m.description AS media_description,
    m.age_limit,
    COUNT(e.episode_id) AS number_of_episodes,
    SEC_TO_TIME(SUM(TIME_TO_SEC(e.duration))) AS total_duration,
    m.release_date,
    m.production,
    m.director,
    m.num_views,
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
WHERE 
    m.visible = 1 AND mc.category_name = 'podcast'
GROUP BY 
    g.genre_name, m.media_id
ORDER BY 
    g.genre_name ASC, m.title ASC;";

$mediaData = $pdo->query($query4)->fetchAll(PDO::FETCH_ASSOC);

// Grouper les médias par genre
$mediaByGenre = [];
foreach ($mediaData as $media) {
    $mediaByGenre[$media['genre']][] = $media;
}
?>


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
                <a href="details.php?id=<?php echo $image['id_du_media']; ?>" class="cta">Ecoutez maintenant</a>
            </div>
            <div class="age-limit"><?php echo $image['age_limite']; ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <!-- Pagination -->
    <div class="swiper-pagination"></div>
  </div>
</div>

<div class="page-mediatheque">
    <?php foreach ($mediaByCategorie as $categorie => $medias) : ?>
        <div class="part2_page1-genre-section">
            <h2 class="part2_page1-genre-title"><?= htmlspecialchars($categorie) ?></h2>
            <div class="part2_page1-media-row">
            <?php foreach ($medias as $media) : ?>
                <div class="part2_page1-media-item" data-media-id="<?= $media['id_media'] ?>">
                    <?php if (!empty($media['media_image_url'])) : ?>
                        <img src="<?= htmlspecialchars($media['media_image_url']) ?>" alt="<?= htmlspecialchars($media['title']) ?>">
                    <?php endif; ?>
                    <div class="part2_page1-media-details">
                        <?php if (!empty($media['title'])) : ?>
                            <h3><?= htmlspecialchars($media['title']) ?></h3>
                        <?php endif; ?>
                        <div class="part2_page1-info">
                            <?php if (!empty($media['age_limit'])) : ?>
                                <span class="part2_page1-age-limit"><?= htmlspecialchars($media['age_limit']) ?>+</span>
                            <?php endif; ?>
                            <span class="part2_page1-hd-badge">HD</span>
                            <?php if (!empty($media['release_date'])) : ?>
                                <span class="part2_page1-realese-date"><?= htmlspecialchars(date('Y', strtotime($media['release_date']))) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($media['number_of_episodes'])) : ?>
                                <span class="part2_page1-episodes"><?= htmlspecialchars($media['number_of_episodes']) ?> Episodes</span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($media['genres'])) : ?>
                            <p><?= htmlspecialchars($media['genres']) ?></p>
                        <?php endif; ?>
                        <div class="part2_page1-actions">
                            <a href="details.php?id=<?= $media['id_media'] ?>" class="part2_page1-play-button">▶</a>
                            <button class="part2_page1-add-button">+</button>
                            <button class="part2_page1-like-button">♡</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script src="..\assets\js\action_btn.js" defer></script> 

<?php
include("../includes/footer.php")
?>
