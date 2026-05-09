<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: pharmacien_login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ville_id = $_SESSION['ville_id'];
    $nom = $_POST['nom'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];
    $horaires = $_POST['horaires'] ?? '24h/24';
    $localisation = $_POST['localisation'];

    $pdo->prepare("INSERT INTO pharmacies (ville_id, nom, adresse, telephone, horaires, localisation) 
                  VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([$ville_id, $nom, $adresse, $telephone, $horaires, $localisation]);

    header('Location: villes.php');
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Ajouter Pharmacie</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.5s forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            color: #006633;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 500;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s;
        }

        input:focus,
        textarea:focus {
            border-color: #006633;
            box-shadow: 0 0 0 3px rgba(0, 102, 51, 0.1);
            outline: none;
        }

        button {
            background: #006633;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }

        button:hover {
            background: #004d26;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 102, 51, 0.2);
        }

        .back-link {
            display: inline-block;
            margin-top: 1rem;
            color: #006633;
            text-decoration: none;
            transition: all 0.3s;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="form-container animate__animated animate__fadeInUp">
        <h2>Ajouter une pharmacie</h2>
        <form method="POST">
            <div class="form-group">
                <label for="nom">Nom de la pharmacie</label>
                <input type="text" id="nom" name="nom" required>
            </div>

            <div class="form-group">
                <label for="adresse">Adresse complète</label>
                <input type="text" id="adresse" name="adresse" required>
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" id="telephone" name="telephone" required>
            </div>

            <div class="form-group">
                <label for="horaires">Horaires</label>
                <input type="text" id="horaires" name="horaires" value="24h/24">
            </div>

            <div class="form-group">
                <label for="localisation">Lien Google Maps</label>
                <input type="text" id="localisation" name="localisation" required>
            </div>

            <button type="submit" class="animate__animated animate__pulse animate__infinite">Enregistrer</button>
        </form>

        <a href="villes.php" class="back-link">← Retour aux villes</a>
    </div>
</body>

</html>