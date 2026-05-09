<?php
// 1. Inclusion de la configuration BD
require 'config.php';

// 2. Initialisation des variables et sécurisation des entrées
$name = $email = $message = '';
$errors = [];
$success = false;

// 3. Vérification si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage des données
    $name = trim(htmlspecialchars($_POST['name'] ?? ''));
    $email = trim(htmlspecialchars($_POST['email'] ?? ''));
    $message = trim(htmlspecialchars($_POST['message'] ?? ''));

    // Validation
    if (empty($name)) {
        $errors['name'] = 'Le nom est obligatoire';
    }

    if (empty($email)) {
        $errors['email'] = 'L\'email est obligatoire';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email invalide';
    }

    if (empty($message)) {
        $errors['message'] = 'Le message est obligatoire';
    }

    // 4. Si pas d'erreurs, insertion en base
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contactss (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);

            $success = true;
            // Réinitialisation des champs après succès
            $name = $email = $message = '';
        } catch (PDOException $e) {
            $errors['database'] = 'Erreur d\'enregistrement : ' . $e->getMessage();
        }
    }
}

// 5. Redirection ou affichage des messages
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($success) {
        header('Location: index.php?contact=success');
        exit;
    }
    // Si erreur, on reste sur la page avec les messages
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - CAN 2025</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include 'include/header.php'; ?>

    <main class="container">
        <?php if ($success): ?>
            <div class="alert success">
                <p>Merci ! Votre message a été envoyé avec succès.</p>
            </div>
        <?php elseif (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="contact-form">
            <h1>Contactez-nous</h1>
            <form action="send_contact.php" method="post">
                <div class="form-group <?= isset($errors['name']) ? 'error' : '' ?>">
                    <label for="name">Nom complet *</label>
                    <input type="text" id="name" name="name" value="<?= $name ?>" required>
                </div>

                <div class="form-group <?= isset($errors['email']) ? 'error' : '' ?>">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?= $email ?>" required>
                </div>

                <div class="form-group <?= isset($errors['message']) ? 'error' : '' ?>">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" required><?= $message ?></textarea>
                </div>

                <button type="submit" class="btn">Envoyer</button>
            </form>
        </section>
    </main>

    <?php include 'include/footer.php'; ?>
</body>

</html>