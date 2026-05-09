<?php
include 'config.php';

$ville_id = $_GET['ville_id'];
$type = $_GET['type'];

$table = $type === 'pharmacie' ? 'pharmacies' : 'hopitaux';

// Récupérer le nom de la ville
$ville_stmt = $pdo->prepare("SELECT nom FROM villes WHERE id = ?");
$ville_stmt->execute([$ville_id]);
$ville = $ville_stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM $table WHERE ville_id = ?");
$stmt->execute([$ville_id]);
$resultats = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Liste des <?= $type ?>s à <?= htmlspecialchars($ville['nom']) ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #006633;
      --secondary-color: #FFD700;
      --text-dark: #333333;
      --text-light: #ffffff;
      --bg-color: #f8f9fa;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--bg-color);
      padding: 20px;
      max-width: 1200px;
      margin: 0 auto;
      color: var(--text-dark);
    }

    .header-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      flex-wrap: wrap;
      gap: 15px;
    }

    .nav-links {
      display: flex;
      gap: 15px;
    }

    .nav-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 15px;
      border-radius: 50px;
      text-decoration: none;
      color: var(--primary-color);
      transition: all 0.3s;
    }

    .nav-link.home {
      background-color: rgba(0, 102, 51, 0.1);
    }

    .nav-link.back {
      background-color: rgba(0, 102, 51, 0.1);
    }

    .nav-link:hover {
      background-color: var(--primary-color);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 102, 51, 0.2);
    }

    h1 {
      color: var(--primary-color);
      text-align: center;
      margin: 30px 0;
      position: relative;
      padding-bottom: 15px;
    }

    h1::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 3px;
      background: var(--secondary-color);
    }

    .list-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 25px;
    }

    .item-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      padding: 25px;
      transition: all 0.3s;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.6s forwards;
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .item-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 102, 51, 0.15);
    }

    .item-name {
      color: var(--primary-color);
      margin-top: 0;
      margin-bottom: 15px;
      padding-bottom: 15px;
      border-bottom: 1px solid rgba(0, 102, 51, 0.1);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .item-name i {
      color: var(--secondary-color);
      font-size: 1.5rem;
    }

    .item-info {
      margin: 15px 0;
      display: flex;
      gap: 10px;
    }

    .item-label {
      font-weight: 600;
      color: var(--primary-color);
      min-width: 80px;
    }

    .item-value {
      flex: 1;
    }

    .map-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-top: 15px;
      padding: 8px 15px;
      background-color: rgba(0, 102, 51, 0.1);
      color: var(--primary-color);
      text-decoration: none;
      border-radius: 50px;
      transition: all 0.3s;
    }

    .map-link:hover {
      background-color: var(--primary-color);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 102, 51, 0.2);
    }

    .no-results {
      text-align: center;
      grid-column: 1 / -1;
      padding: 40px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .no-results i {
      font-size: 3rem;
      color: #ccc;
      margin-bottom: 15px;
    }

    .no-results p {
      color: #666;
      font-size: 1.2rem;
      margin: 0;
    }

    /* Animation delay for cards */
    .item-card:nth-child(1) {
      animation-delay: 0.1s;
    }

    .item-card:nth-child(2) {
      animation-delay: 0.2s;
    }

    .item-card:nth-child(3) {
      animation-delay: 0.3s;
    }

    .item-card:nth-child(4) {
      animation-delay: 0.4s;
    }

    .item-card:nth-child(5) {
      animation-delay: 0.5s;
    }

    .item-card:nth-child(6) {
      animation-delay: 0.6s;
    }
  </style>
</head>

<body>
  <div class="header-container">
    <div class="nav-links">
      <a href="index.php" class="nav-link home animate__animated animate__fadeInLeft">
        <i class="fas fa-home"></i> Accueil
      </a>
      <a href="choix.php?ville_id=<?= $ville_id ?>" class="nav-link back animate__animated animate__fadeInLeft">
        <i class="fas fa-arrow-left"></i> Retour
      </a>
    </div>
  </div>

  <h1 class="animate__animated animate__fadeInDown">
    <?php if ($type === 'pharmacie'): ?>
      <i class="fas fa-prescription-bottle-alt"></i>
    <?php else: ?>
      <i class="fas fa-hospital"></i>
    <?php endif; ?>
    <?= ucfirst($type) ?>s à <?= htmlspecialchars($ville['nom']) ?>
  </h1>

  <div class="list-container">
    <?php if (empty($resultats)): ?>
      <div class="no-results animate__animated animate__fadeIn">
        <i class="fas fa-info-circle"></i>
        <p>Aucun <?= $type ?> trouvé pour cette ville.</p>
      </div>
    <?php else: ?>
      <?php foreach ($resultats as $index => $item): ?>
        <div class="item-card">
          <h3 class="item-name">
            <?php if ($type === 'pharmacie'): ?>
              <i class="fas fa-prescription-bottle-alt"></i>
            <?php else: ?>
              <i class="fas fa-hospital"></i>
            <?php endif; ?>
            <?= htmlspecialchars($item['nom']) ?>
          </h3>

          <div class="item-info">
            <span class="item-label"><i class="fas fa-map-marker-alt"></i> Adresse</span>
            <span class="item-value"><?= htmlspecialchars($item['adresse']) ?></span>
          </div>

          <div class="item-info">
            <span class="item-label"><i class="fas fa-phone"></i> Téléphone</span>
            <span class="item-value"><?= htmlspecialchars($item['telephone']) ?></span>
          </div>

          <?php if (!empty($item['horaires'])): ?>
            <div class="item-info">
              <span class="item-label"><i class="fas fa-clock"></i> Horaires</span>
              <span class="item-value"><?= htmlspecialchars($item['horaires']) ?></span>
            </div>
          <?php endif; ?>

          <?php if ($type === 'hopital' && !empty($item['services'])): ?>
            <div class="item-info">
              <span class="item-label"><i class="fas fa-procedures"></i> Services</span>
              <span class="item-value"><?= htmlspecialchars($item['services']) ?></span>
            </div>
          <?php endif; ?>

          <?php if (!empty($item['localisation'])): ?>
            <a href="<?= htmlspecialchars($item['localisation']) ?>" target="_blank" class="map-link">
              <i class="fas fa-map-marked-alt"></i> Localiser sur Google Maps
            </a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</body>

</html>