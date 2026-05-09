<?php
require 'config.php';
$title = "Statistiques de visite";
include 'include/header.php';

// Récupère les statistiques
$stats = [];
$queries = [
    'total' => "SELECT COUNT(DISTINCT ip_address) as total FROM visiteurs",
    'today' => "SELECT COUNT(DISTINCT ip_address) as today FROM visiteurs WHERE DATE(visit_time) = CURDATE()",
    'pages' => "SELECT page_visited, COUNT(*) as visits FROM visiteurs GROUP BY page_visited ORDER BY visits DESC",
    'recent' => "SELECT ip_address, page_visited, visit_time FROM visiteurs ORDER BY visit_time DESC LIMIT 10"
];

foreach ($queries as $key => $sql) {
    $stmt = $pdo->query($sql);
    $stats[$key] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="stats-container">
    <h1>Statistiques de Visite</h1>

    <div class="stat-cards">
        <div class="stat-card">
            <h2>Visiteurs Uniques</h2>
            <div class="stat-value"><?= $stats['total'][0]['total'] ?></div>
            <p>Total depuis le début</p>
        </div>

        <div class="stat-card">
            <h2>Aujourd'hui</h2>
            <div class="stat-value"><?= $stats['today'][0]['today'] ?></div>
            <p>Visiteurs uniques</p>
        </div>
    </div>

    <div class="stat-section">
        <h2>Pages les plus visitées</h2>
        <table class="stat-table">
            <thead>
                <tr>
                    <th>Page</th>
                    <th>Visites</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['pages'] as $page): ?>
                    <tr>
                        <td><?= htmlspecialchars($page['page_visited']) ?></td>
                        <td><?= $page['visits'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="stat-section">
        <h2>Dernières visites</h2>
        <table class="stat-table">
            <thead>
                <tr>
                    <th>Adresse IP</th>
                    <th>Page</th>
                    <th>Heure</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['recent'] as $visit): ?>
                    <tr>
                        <td><?= htmlspecialchars($visit['ip_address']) ?></td>
                        <td><?= htmlspecialchars($visit['page_visited']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($visit['visit_time'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'include/footer.php'; ?>