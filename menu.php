<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$pageTitle = "Menu | AURA Restaurant";

$selectedCategory = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$categoryStmt = $pdo->prepare("
    SELECT categories.*, COUNT(menu_items.id) AS item_count
    FROM categories
    LEFT JOIN menu_items ON menu_items.category_id = categories.id
    GROUP BY categories.id
    ORDER BY categories.name
");
$categoryStmt->execute();
$categories = $categoryStmt->fetchAll();

$totalItemsStmt = $pdo->prepare("SELECT COUNT(*) FROM menu_items");
$totalItemsStmt->execute();
$totalMenuItems = (int)$totalItemsStmt->fetchColumn();

if ($selectedCategory > 0) {
    $menuStmt = $pdo->prepare("
        SELECT menu_items.*, categories.name AS category_name
        FROM menu_items
        JOIN categories ON categories.id = menu_items.category_id
        WHERE menu_items.category_id = :category_id
        ORDER BY menu_items.id DESC
    ");
    $menuStmt->execute([':category_id' => $selectedCategory]);
} else {
    $menuStmt = $pdo->prepare("
        SELECT menu_items.*, categories.name AS category_name
        FROM menu_items
        JOIN categories ON categories.id = menu_items.category_id
        ORDER BY categories.name, menu_items.id DESC
    ");
    $menuStmt->execute();
}

$menuItems = $menuStmt->fetchAll();
$hasDatabaseCategories = count($categories) > 0;
$hasDatabaseMenu = $totalMenuItems > 0;
$groupedItems = [];

foreach ($menuItems as $item) {
    $groupedItems[$item['category_name']][] = $item;
}

$demoCategories = [
    ['icon' => 'ðŸ¥—', 'name' => 'Starters'],
    ['icon' => 'ðŸ', 'name' => 'Main Course'],
    ['icon' => 'ðŸ°', 'name' => 'Desserts'],
    ['icon' => 'ðŸ¥¤', 'name' => 'Beverages']
];

$demoSections = [
    'Starters' => [
        'heading' => 'Begin Your Culinary Journey',
        'items' => [
            ['image' => 'starter1.png', 'category' => 'Starter', 'name' => 'Crispy Garlic Bruschetta', 'price' => '&#8377;399'],
            ['image' => 'starter2.png', 'category' => 'Starter', 'name' => 'Stuffed Mushroom Bites', 'price' => '&#8377;449'],
            ['image' => 'starter3.png', 'category' => 'Starter', 'name' => 'Herb Cheese Croquettes', 'price' => '&#8377;499']
        ]
    ],
    'Main Course' => [
        'heading' => 'Signature Main Dishes',
        'items' => [
            ['image' => 'main1.png', 'category' => 'Main Course', 'name' => 'Signature Grilled Steak', 'price' => '&#8377;1,499'],
            ['image' => 'main2.png', 'category' => 'Main Course', 'name' => 'Creamy Truffle Pasta', 'price' => '&#8377;999'],
            ['image' => 'main3.png', 'category' => 'Main Course', 'name' => 'Herb Roasted Chicken', 'price' => '&#8377;1,199']
        ]
    ],
    'Seafood' => [
        'heading' => 'Fresh From The Ocean',
        'items' => [
            ['image' => 'seafood1.png', 'category' => 'Seafood', 'name' => 'Grilled Salmon Fillet', 'price' => '&#8377;1,699'],
            ['image' => 'seafood2.png', 'category' => 'Seafood', 'name' => 'Garlic Butter Prawns', 'price' => '&#8377;1,499'],
            ['image' => 'seafood3.png', 'category' => 'Seafood', 'name' => 'Seafood Deluxe Platter', 'price' => '&#8377;1,999']
        ]
    ],
    'Desserts' => [
        'heading' => 'Sweet Endings',
        'items' => [
            ['image' => 'dessert1.png', 'category' => 'Dessert', 'name' => 'Chocolate Lava Cake', 'price' => '&#8377;599'],
            ['image' => 'dessert2.png', 'category' => 'Dessert', 'name' => 'Blueberry Cheesecake', 'price' => '&#8377;649'],
            ['image' => 'dessert3.png', 'category' => 'Dessert', 'name' => 'Tiramisu Delight', 'price' => '&#8377;699']
        ]
    ],
    'Beverages' => [
        'heading' => 'Refreshing Signature Drinks',
        'items' => [
            ['image' => 'drink1.png', 'category' => 'Beverage', 'name' => 'Signature Cold Coffee', 'price' => '&#8377;299'],
            ['image' => 'drink2.png', 'category' => 'Beverage', 'name' => 'Tropical Mocktail', 'price' => '&#8377;349'],
            ['image' => 'drink3.png', 'category' => 'Beverage', 'name' => 'Fresh Fruit Cooler', 'price' => '&#8377;279']
        ]
    ]
];

require_once 'includes/header.php';
?>

    <!-- Hero -->

    <section class="hero">

        <div class="container hero-wrapper">

            <div class="hero-content">

                <span class="tagline">

                    Our Menu

                </span>

                <h1>

                    Discover Our Signature Culinary Collection

                </h1>

                <p>

                    From handcrafted starters to indulgent desserts,
                    every dish is prepared with premium ingredients
                    and exceptional attention to detail.

                </p>

            </div>

            <div class="hero-image">

                <img src="<?= BASE_URL ?>assets/images/hero-v2.jpg" alt="Restaurant Menu">

            </div>

        </div>

    </section>


    <!-- Menu Categories -->

    <section class="stats">

        <div class="container stats-grid">

            <?php if ($hasDatabaseCategories): ?>

                <?php foreach ($categories as $category): ?>

                    <div class="stat-card">

                        <h2><?= (int)$category['item_count'] ?></h2>

                        <p>
                            <a href="<?= BASE_URL ?>menu.php?category=<?= (int)$category['id'] ?>">
                                <?= htmlspecialchars($category['name']) ?>
                            </a>
                        </p>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <?php foreach ($demoCategories as $category): ?>

                    <div class="stat-card">

                        <h2><?= $category['icon'] ?></h2>

                        <p><?= htmlspecialchars($category['name']) ?></p>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </section>


    <?php if ($hasDatabaseMenu): ?>

        <?php if (empty($menuItems)): ?>

            <section class="signature-menu">

                <div class="container">

                    <div class="section-title">

                        <span class="tagline">

                            Menu Collection

                        </span>

                        <h2>

                            No Menu Items Available

                        </h2>

                    </div>

                </div>

            </section>

        <?php endif; ?>

        <?php foreach ($groupedItems as $categoryName => $items): ?>

            <!-- <?= htmlspecialchars($categoryName) ?> -->

            <section class="signature-menu">

                <div class="container">

                    <div class="section-title">

                        <span class="tagline">

                            <?= htmlspecialchars($categoryName) ?>

                        </span>

                        <h2>

                            <?= $selectedCategory > 0 ? 'Filtered Menu Items' : htmlspecialchars($categoryName . ' Collection') ?>

                        </h2>

                    </div>

                    <div class="menu-grid">

                        <?php foreach ($items as $item): ?>

                            <div class="menu-card">

                                <img src="<?= BASE_URL ?>assets/images/<?= htmlspecialchars($item['image'] ?: 'hero-v2.jpg') ?>" alt="<?= htmlspecialchars($item['name']) ?>">

                                <div class="menu-content">

                                    <span class="category">

                                        <?= htmlspecialchars($item['category_name']) ?>

                                    </span>

                                    <h3>

                                        <?= htmlspecialchars($item['name']) ?>

                                    </h3>

                                    <p>

                                        <?= htmlspecialchars($item['description'] ?? '') ?>

                                    </p>

                                    <div class="rating">

                                        &#9733;&#9733;&#9733;&#9733;&#9733;

                                    </div>

                                    <div class="price">

                                        &#8377;<?= number_format((float)$item['price'], 2) ?>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </section>

        <?php endforeach; ?>

    <?php else: ?>

        <?php foreach ($demoSections as $sectionTitle => $section): ?>

            <!-- <?= htmlspecialchars($sectionTitle) ?> -->

            <section class="signature-menu">

                <div class="container">

                    <div class="section-title">

                        <span class="tagline">

                            <?= htmlspecialchars($sectionTitle) ?>

                        </span>

                        <h2>

                            <?= htmlspecialchars($section['heading']) ?>

                        </h2>

                    </div>

                    <div class="menu-grid">

                        <?php foreach ($section['items'] as $item): ?>

                            <div class="menu-card">

                                <img src="<?= BASE_URL ?>assets/images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['category']) ?>">

                                <div class="menu-content">

                                    <span class="category">

                                        <?= htmlspecialchars($item['category']) ?>

                                    </span>

                                    <h3>

                                        <?= htmlspecialchars($item['name']) ?>

                                    </h3>

                                    <div class="rating">

                                        &#9733;&#9733;&#9733;&#9733;&#9733;

                                    </div>

                                    <div class="price">

                                        <?= $item['price'] ?>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </section>

        <?php endforeach; ?>

    <?php endif; ?>


    <!-- Chef's Special -->

    <section class="reservation">

        <div class="container reservation-content">

            <span class="tagline">

                Chef's Special

            </span>

            <h2>

                Experience Our Most Exclusive Signature Dish

            </h2>

            <p>

                Carefully crafted with premium ingredients and artistic
                presentation, our Chef's Special is the perfect choice
                for guests seeking a truly unforgettable dining experience.

            </p>

            <a href="<?= BASE_URL ?>contact.php" class="btn">

                Reserve Your Table

            </a>

        </div>

    </section>

<?php require_once 'includes/footer.php'; ?>
