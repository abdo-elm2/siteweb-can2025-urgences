<?php
$title = "Choix de la ville";
include 'include/header.php';
include 'config.php';

$stmt = $pdo->query("SELECT * FROM villes");
$villes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="city-selection animate__animated animate__fadeIn">
    <div class="back-link-container">
        <a href="index.php" class="back-link animate__animated animate__fadeInLeft">
            <i class="fas fa-arrow-left"></i> Retour à l'accueil
        </a>
    </div>

    <div class="header-container animate__animated animate__fadeInDown">
        <h1><i class="fas fa-city"></i> Sélectionnez votre ville</h1>
        <div class="wave-divider"></div>
    </div>

    <div class="form-container animate__animated animate__fadeInUp">
        <form action="choix.php" method="get">
            <div class="form-group">
                <div class="select-wrapper">
                    <select name="ville_id" id="ville_id" required class="animate__animated animate__fadeIn">
                        <option value="" disabled selected>Choisir une ville...</option>
                        <?php foreach ($villes as $ville): ?>
                            <option value="<?= $ville['id'] ?>"><?= htmlspecialchars($ville['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="select-arrow">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn-submit animate__animated animate__pulse animate__infinite">
                <i class="fas fa-arrow-right"></i> Continuer
            </button>
        </form>
    </div>
</div>

<style>
    .city-selection {
        max-width: 800px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 102, 51, 0.1);
    }

    .back-link-container {
        margin-bottom: 2rem;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #006633;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
    }

    .back-link:hover {
        color: #004d26;
        transform: translateX(-5px);
    }

    .header-container {
        text-align: center;
        margin-bottom: 2rem;
    }

    h1 {
        color: #006633;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .wave-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, #006633, transparent);
        width: 50%;
        margin: 0 auto;
    }

    .form-container {
        max-width: 500px;
        margin: 0 auto;
    }

    .form-group {
        margin-bottom: 2rem;
    }

    .select-wrapper {
        position: relative;
    }

    select {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        appearance: none;
        font-size: 16px;
        background-color: white;
        transition: all 0.3s;
    }

    select:focus {
        border-color: #006633;
        box-shadow: 0 0 0 3px rgba(0, 102, 51, 0.2);
        outline: none;
    }

    .select-arrow {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #006633;
    }

    .btn-submit {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #006633, #008045);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 102, 51, 0.2);
    }
</style>

<?php include 'include/footer.php'; ?>