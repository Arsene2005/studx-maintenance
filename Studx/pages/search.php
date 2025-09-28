<?php
session_start();
// Ligne temporaire pour simuler une session utilisateur connectée (à retirer plus tard)
$_SESSION['user_id'] = 1;
$_SESSION['profile_id'] = 1;

include("../includes/header.php");
include("../includes/navbar.php");
require '../includes/db.php';

// Récupération de la requête
$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$results = [];
$totalResults = 0;
$limit = 10; // Nombre de résultats par page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

if ($query) {
    try {
        // Requête pour récupérer les résultats avec pagination
        $stmt = $pdo->prepare("SELECT * FROM media WHERE title LIKE :query OR description LIKE :query LIMIT :limit OFFSET :offset");
        $searchTerm = '%' . $query . '%';
        $stmt->bindValue(':query', $searchTerm, PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Nombre total de résultats pour la pagination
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        ul { list-style-type: none; padding: 0; }
        li { margin-bottom: 20px; }
        li a { font-weight: bold; color: #2a5db0; text-decoration: none; }
        li p { margin: 5px 0; color: #666; }
        .pagination a {
            margin: 0 5px;
            text-decoration: none;
            color: blue;
        }
        .pagination a.active {
            font-weight: bold;
            color: red;
        }
        .search-form {
            margin-bottom: 30px;
        }
        .search-form input[type="text"] {
            padding: 8px;
            width: 300px;
        }
        .search-form button {
            padding: 8px 12px;
        }
    </style>
</head>
<body>

<h1>Résultats de recherche</h1>

<!-- Barre de recherche -->
<form method="get" action="search.php" class="search-form">
    <input 
        type="text" 
        name="query" 
        value="<?php echo htmlspecialchars($query); ?>" 
        placeholder="Rechercher un média..."
    >
    <button type="submit">Rechercher</button>
</form>

<?php if (!$query): ?>
    <p>Veuillez entrer un terme de recherche.</p>

<?php elseif (empty($results)): ?>
    <p>Aucun résultat trouvé pour "<?php echo htmlspecialchars($query); ?>".</p>

<?php else: ?>
    <ul>
        <?php foreach ($results as $result): ?>
            <li>
                <a href="media.php?id=<?php echo $result['media_id']; ?>">
                    <?php echo htmlspecialchars($result['title']); ?>
                </a>
                <p><?php echo htmlspecialchars(substr($result['description'], 0, 100)); ?>...</p>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Pagination -->
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?query=<?php echo urlencode($query); ?>&page=<?php echo $page - 1; ?>">Précédent</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?query=<?php echo urlencode($query); ?>&page=<?php echo $i; ?>"
               class="<?php echo ($i == $page) ? 'active' : ''; ?>">
               <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a href="?query=<?php echo urlencode($query); ?>&page=<?php echo $page + 1; ?>">Suivant</a>
        <?php endif; ?>
    </div>

<?php endif; ?>

</body>
</html>