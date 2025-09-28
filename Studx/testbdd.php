<?php

$host = "127.0.0.1";
$dbname = "stage_test";
$username = "root";
$password = "";

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connexion réussie à la base de données.<br>";

    // Requête SQL
    $sql = "SELECT u.ID, u.user_login, u.user_email, m.status, m.startdate, m.enddate
            FROM wp_users u
            JOIN wp_pmpro_memberships_users m ON u.ID = m.user_id
            WHERE m.status = 'active'
            AND (COALESCE(m.enddate, NOW() + INTERVAL 1 DAY) > NOW())";

    // Exécution de la requête
    $stmt = $pdo->prepare($sql);
    
    if (!$stmt->execute()) {
        var_dump($stmt->errorInfo());
        die("Erreur d'exécution de la requête.");
    }

    // Récupération des résultats
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    print_r($results); // Affiche les résultats pour voir s'ils sont récupérés
    echo "</pre>";

    // Vérification si des résultats ont été trouvés
    if (!empty($results)) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Login</th><th>Email</th><th>Status</th><th>Start Date</th><th>End Date</th></tr>";
        foreach ($results as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['ID']) . "</td>";
            echo "<td>" . htmlspecialchars($row['user_login']) . "</td>";
            echo "<td>" . htmlspecialchars($row['user_email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
            echo "<td>" . htmlspecialchars($row['startdate']) . "</td>";
            echo "<td>" . htmlspecialchars($row['enddate']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Aucun utilisateur actif trouvé.</p>";
    }
} catch (PDOException $e) {
    die("Erreur de connexion ou d'exécution de la requête : " . $e->getMessage());
}

?>
