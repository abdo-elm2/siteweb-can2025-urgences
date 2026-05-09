<?php
require 'config.php';

// Fonction pour enregistrer la visite
function trackVisit($pdo, $page)
{
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Inconnu';

    // Vérifie si cette IP a déjà visité aujourd'hui
    $stmt = $pdo->prepare("SELECT id FROM visiteurss 
                          WHERE ip_address = ? 
                          AND DATE(visit_time) = CURDATE() 
                          LIMIT 1");
    $stmt->execute([$ip]);

    if (!$stmt->fetch()) {
        // Nouveau visiteur pour aujourd'hui
        $insert = $pdo->prepare("INSERT INTO visiteurss
                                (ip_address, user_agent, page_visited) 
                                VALUES (?, ?, ?)");
        $insert->execute([$ip, $user_agent, $page]);
    }
}

// Appel de la fonction avec la page actuelle
trackVisit($pdo, basename($_SERVER['PHP_SELF']));
