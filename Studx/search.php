<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['profile_id'] = 1;

include("../includes/header.php");
include("../includes/navbar.php");
require '../includes/db.php';

$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$results = [];
$totalResults = 0;
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

if ($query) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM media WHERE title LIKE :query OR description LIKE :query LIMIT :limit OFFSET :offset");
        $searchTerm = '%' . $query . '%';
        $stmt->bindValue(':query', $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM media WHERE title LIKE :query OR description LIKE :query");
        $countStmt->bindValue(':query', $searchTerm, PDO::PARAM_STR);
        $countStmt->execute();
        $totalResults = $countStmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Erreur lors de la recherche: " . $e->getMessage());
    }
}

$totalPages = ceil($totalResults / $limit);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats de recherche</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
        h1 { color: #333; }
        .search-form { margin-bottom: 30px; }
        .search-form input[type="text"] { padding: 8px; width: 300px; }
        .search-form button { padding: 8px 12px; }
        .result-item {
            background: white;
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .result-item img {
            width: 120px;
            height: auto;
            margin-right: 20px;
            border-radius: 8px;
        }
        .result-info h3 {
            margin: 0;
            color: #2a5db0;
        }
        .result-info p {
            margin: 5px 0;
            color: #555;
        }
        .pagination a {
            margin: 0 5px;
            text-decoration: none;
            color: blue;
        }
        .pagination a.active {
            font-weight: bold;
            color: red;
        }
    </style>
</head>
<body>

<h1>Résultats de recherche</h1>

<form method="get" action="search.php" class="search-form">
    <input 
        type="text" 
        name="query" 
        value="<?= htmlspecialchars($query); ?>" 
        placeholder="Rechercher un média..."
    >
    <button type="submit">Rechercher</button>
</form>

<?php if (!$query): ?>
    <p>Veuillez entrer un terme de recherche.</p>

<?php elseif (empty($results)): ?>
    <p>Aucun résultat trouvé pour "<?= htmlspecialchars($query); ?>".</p>

<?php else: ?>
    <?php foreach ($results as $result): ?>
        <div class="result-item">
            <a href="details.php?id=<?= $result['media_id']; ?>">
                <img src="<?= $result['primary_image_url']; ?>" alt="<?= htmlspecialchars($result['title']); ?>">
            </a>
            <div class="result-info">
                <h3><a href="details.php?id=<?= $result['media_id']; ?>"><?= htmlspecialchars($result['title']); ?></a></h3>
                <p><?= htmlspecialchars(substr($result['description'], 0, 120)); ?>...</p>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?query=<?= urlencode($query); ?>&page=<?= $page - 1; ?>">Précédent</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?query=<?= urlencode($query); ?>&page=<?= $i; ?>"
               class="<?= ($i == $page) ? 'active' : ''; ?>">
               <?= $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a href="?query=<?= urlencode($query); ?>&page=<?= $page + 1; ?>">Suivant</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

</body>
</html>