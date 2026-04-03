<?php
require __DIR__ . '/config/db.php';

$stmt = $pdo->query("SELECT * FROM word ORDER BY created_at DESC LIMIT 50");
$words = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mur de la gloire</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>Mur de la gloire</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Mot</th>
            <th>Date</th>
        </tr>
        <?php foreach ($words as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['word'] ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <a href="motus.php">Retour au jeu</a>
</div>
</body>
</html>