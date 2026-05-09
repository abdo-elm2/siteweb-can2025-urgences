<?php
include 'config.php';

$ville_id = $_GET['ville_id'];

if (!is_numeric($ville_id)) {
  header("Location: villes.php");
  exit;
}

$stmt = $pdo->prepare("SELECT nom FROM villes WHERE id = ?");
$stmt->execute([$ville_id]);
$ville = $stmt->fetch();

if (!$ville) {
  header("Location: villes.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <?php include 'include/header.php'; ?>
  <title>Services à <?= htmlspecialchars($ville['nom']) ?></title>
  <style>
    .service-choice {
      max-width: 800px;
      margin: 2rem auto;
      padding: 2rem;
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 102, 51, 0.1);
      animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #006633;
      text-decoration: none;
      margin-bottom: 1.5rem;
      transition: all 0.3s;
    }

    .back-link:hover {
      color: #004d26;
      transform: translateX(-5px);
    }

    .options {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin: 2rem 0;
    }

    .option-card {
      background: white;
      border-radius: 10px;
      padding: 2rem 1rem;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      transition: all 0.3s;
      transform: scale(0.95);
      opacity: 0;
      animation: cardAppear 0.5s forwards;
    }

    .option-card:nth-child(1) {
      animation-delay: 0.1s;
    }

    .option-card:nth-child(2) {
      animation-delay: 0.2s;
    }

    .option-card:nth-child(3) {
      animation-delay: 0.3s;
    }

    @keyframes cardAppear {
      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    .option-card:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: 0 10px 25px rgba(0, 102, 51, 0.15);
    }

    .option-card i {
      font-size: 2.5rem;
      color: #006633;
      margin-bottom: 1rem;
    }

    .option-card h3 {
      color: #333;
      margin-bottom: 0.5rem;
    }

    .option-card.emergency {
      border-top: 4px solid #dc3545;
    }

    .option-card.emergency i {
      color: #dc3545;
    }

    .admin-actions {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 2rem;
    }

    .admin-btn {
      padding: 12px 20px;
      border-radius: 8px;
      color: white;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s;
    }

    .admin-btn.add {
      background: #28a745;
    }

    .admin-btn.delete {
      background: #dc3545;
    }

    .admin-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>

<body>
  <div class="service-choice">
    <a href="villes.php" class="back-link animate__animated animate__fadeInLeft">
      <i class="fas fa-arrow-left"></i> Changer de ville
    </a>

    <h2 style="text-align: center;" class="animate__animated animate__fadeInDown">
      <i class="fas fa-map-marker-alt"></i> Services disponibles à <?= htmlspecialchars($ville['nom']) ?>
    </h2>

    <div class="options">
      <a href="liste.php?ville_id=<?= $ville_id ?>&type=pharmacie" class="option-card">
        <i class="fas fa-prescription-bottle-alt"></i>
        <h3>Pharmacies</h3>
        <p>Liste complète</p>
      </a>

      <a href="liste.php?ville_id=<?= $ville_id ?>&type=hopital" class="option-card">
        <i class="fas fa-hospital"></i>
        <h3>Hôpitaux</h3>
        <p>Centres médicaux</p>
      </a>

      <a href="urgences.php?ville_id=<?= $ville_id ?>" class="option-card emergency">
        <i class="fas fa-phone-alt"></i>
        <h3>Urgences</h3>
        <p>Contacts d'urgence</p>
      </a>
    </div>

    <div class="admin-actions">
      <a href="pharmacien_login.php?ville_id=<?= $ville_id ?>&action=add" class="admin-btn add animate__animated animate__fadeInUp">
        <i class="fas fa-plus"></i> Ajouter Pharmacie
      </a>
      <a href="pharmacien_login.php?ville_id=<?= $ville_id ?>&action=delete" class="admin-btn delete animate__animated animate__fadeInUp">
        <i class="fas fa-trash-alt"></i> Supprimer Pharmacie
      </a>
    </div>
  </div>

  <?php include 'include/footer.php'; ?>
</body>

</html>