<?php
include 'config.php';

$ville_id = $_GET['ville_id'];

// Récupérer le nom de la ville
$stmt = $pdo->prepare("SELECT nom FROM villes WHERE id = ?");
$stmt->execute([$ville_id]);
$ville = $stmt->fetch();

// Récupérer les numéros d'urgence
$urgences = $pdo->query("SELECT * FROM urgences")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Numéros d'urgence</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #dc3545;
            text-align: center;
            margin-bottom: 30px;
        }

        .emergency-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 15px;
        }

        .emergency-item {
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 15px;
            border-radius: 4px;
        }

        .emergency-service {
            font-weight: bold;
            color: #721c24;
            margin-bottom: 5px;
        }

        .emergency-number {
            color: #dc3545;
            font-size: 18px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Numéros d'urgence - <?= htmlspecialchars($ville['nom']) ?></h1>

        <div class="emergency-list">
            <?php foreach ($urgences as $urgence): ?>
                <div class="emergency-item">
                    <div class="emergency-service"><?= htmlspecialchars($urgence['service']) ?></div>
                    <div class="emergency-number"><?= htmlspecialchars($urgence['numero']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="choix.php?ville_id=<?= $ville_id ?>" class="back-link">← Retour</a>
    </div>
</body>

</html>