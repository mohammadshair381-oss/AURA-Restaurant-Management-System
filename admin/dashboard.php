<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$pageTitle = "Admin Dashboard | AURA Restaurant";

$countQueries = [
    'Users' => "SELECT COUNT(*) FROM users",
    'Categories' => "SELECT COUNT(*) FROM categories",
    'Menu Items' => "SELECT COUNT(*) FROM menu_items",
    'Reservations' => "SELECT COUNT(*) FROM reservations",
    'Contact Messages' => "SELECT COUNT(*) FROM contact_messages"
];

$counts = [];

foreach ($countQueries as $label => $sql) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $counts[$label] = (int)$stmt->fetchColumn();
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="hero">
    <div class="container hero-wrapper">
        <div class="hero-content">
            <span class="tagline">Admin</span>
            <h1>Dashboard</h1>
            <p>Minimal project dashboard with database counts.</p>
            <a href="<?= BASE_URL ?>admin/categories.php" class="btn">Manage Categories</a>
            <a href="<?= BASE_URL ?>admin/menu-items.php" class="btn">Manage Menu Items</a>
        </div>
        <div class="stats-grid">
            <?php foreach ($counts as $label => $count): ?>
                <div class="stat-card">
                    <h2><?= $count ?></h2>
                    <p><?= htmlspecialchars($label) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
