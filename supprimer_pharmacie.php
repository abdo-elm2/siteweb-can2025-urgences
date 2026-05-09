<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: pharmacien_login.php?ville_id=' . $_GET['ville_id'] . '&action=delete');
    exit;
}

$ville_id = $_GET['ville_id'];

// Récupérer la liste des pharmacies
$pharmacies = $pdo->prepare("SELECT * FROM pharmacies WHERE ville_id = ?");
$pharmacies->execute([$ville_id]);

// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pharmacie_id'])) {
    $pharmacie_id = $_POST['pharmacie_id'];

    $stmt = $pdo->prepare("DELETE FROM pharmacies WHERE id = ? AND ville_id = ?");
    $stmt->execute([$pharmacie_id, $ville_id]);


    header('Location: villes.php');
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Supprimer Pharmacie</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        h1 {
            color: #dc3545;
            text-align: center;
            margin-bottom: 2rem;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #006633;
            text-decoration: none;
            transition: all 0.3s;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .pharmacy-list {
            display: grid;
            gap: 1rem;
        }

        .pharmacy-item {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transform: translateX(-20px);
            opacity: 0;
            animation: fadeInRight 0.5s forwards;
        }

        @keyframes fadeInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .pharmacy-info h3 {
            margin: 0;
            color: #333;
        }

        .pharmacy-info p {
            margin: 0.5rem 0 0;
            color: #666;
        }

        .delete-form {
            margin-left: 1rem;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .delete-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.2);
        }

        .no-pharmacies {
            text-align: center;
            color: #666;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>
    <a href="villes.php" class="back-link">← Retour aux villes</a>
    <h1 class="animate__animated animate__fadeIn">Supprimer une pharmacie</h1>

    <div class="pharmacy-list">
        <?php if ($pharmacies->rowCount() > 0): ?>
            <?php foreach ($pharmacies as $index => $pharma): ?>
                <div class="pharmacy-item" style="animation-delay: <?= $index * 0.1 ?>s">
                    <div class="pharmacy-info">
                        <h3><?= htmlspecialchars($pharma['nom']) ?></h3>
                        <p><?= htmlspecialchars($pharma['adresse']) ?></p>
                    </div>
                    <form method="POST" class="delete-form" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette pharmacie?')">
                        <input type="hidden" name="pharmacie_id" value="<?= $pharma['id'] ?>">
                        <button type="submit" class="delete-btn animate__animated animate__pulse animate__infinite">Supprimer</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-pharmacies animate__animated animate__fadeIn">
                Aucune pharmacie à afficher pour cette ville.
            </div>
        <?php endif; ?>
    </div>
</body>

</html>