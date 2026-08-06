<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$pageTitle = "Menu Items | AURA Restaurant";
$message = null;
$error = null;
$editItem = null;

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'create') {
            if (sanitize($_POST['name'] ?? '') === '') {
                throw new RuntimeException("Menu item name is required.");
            }

            $stmt = $pdo->prepare("
                INSERT INTO menu_items (category_id, name, description, price, image, status)
                VALUES (:category_id, :name, :description, :price, :image, :status)
            ");

            $stmt->execute([
                ':category_id' => (int)($_POST['category_id'] ?? 1),
                ':name' => sanitize($_POST['name'] ?? ''),
                ':description' => sanitize($_POST['description'] ?? ''),
                ':price' => (float)($_POST['price'] ?? 0),
                ':image' => sanitize($_POST['image'] ?? ''),
                ':status' => ($_POST['status'] ?? '') === 'Unavailable' ? 'Unavailable' : 'Available'
            ]);

            $message = "Menu item created successfully.";
        }

        if ($action === 'update') {
            if (sanitize($_POST['name'] ?? '') === '') {
                throw new RuntimeException("Menu item name is required.");
            }

            $stmt = $pdo->prepare("
                UPDATE menu_items
                SET category_id = :category_id,
                    name = :name,
                    description = :description,
                    price = :price,
                    image = :image,
                    status = :status
                WHERE id = :id
            ");

            $stmt->execute([
                ':id' => (int)($_POST['id'] ?? 0),
                ':category_id' => (int)($_POST['category_id'] ?? 1),
                ':name' => sanitize($_POST['name'] ?? ''),
                ':description' => sanitize($_POST['description'] ?? ''),
                ':price' => (float)($_POST['price'] ?? 0),
                ':image' => sanitize($_POST['image'] ?? ''),
                ':status' => ($_POST['status'] ?? '') === 'Unavailable' ? 'Unavailable' : 'Available'
            ]);

            $message = "Menu item updated successfully.";
        }

        if ($action === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = :id");
            $stmt->execute([':id' => (int)($_POST['id'] ?? 0)]);

            $message = "Menu item deleted successfully.";
        }
    } catch (Throwable $e) {
        $error = "Operation failed. Please check the menu item details.";
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = :id");
    $stmt->execute([':id' => (int)$_GET['edit']]);
    $editItem = $stmt->fetch();
}

$categoriesStmt = $pdo->prepare("SELECT * FROM categories ORDER BY name");
$categoriesStmt->execute();
$categories = $categoriesStmt->fetchAll();

$itemsStmt = $pdo->prepare("
    SELECT menu_items.*, categories.name AS category_name
    FROM menu_items
    JOIN categories ON categories.id = menu_items.category_id
    ORDER BY menu_items.id DESC
");
$itemsStmt->execute();
$items = $itemsStmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="hero">
    <div class="container hero-wrapper">
        <div class="hero-content">
            <span class="tagline">Admin</span>
            <h1>Menu Items</h1>
            <p>Create, view, update, and delete restaurant menu items.</p>
            <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn-outline">Back To Dashboard</a>
        </div>

        <div class="about-content">
            <?php if ($message): ?>
                <p><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form class="contact-form" method="post" action="<?= BASE_URL ?>admin/menu-items.php">
                <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">

                <?php if ($editItem): ?>
                    <input type="hidden" name="id" value="<?= (int)$editItem['id'] ?>">
                <?php endif; ?>

                <select name="category_id" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category['id'] ?>" <?= $editItem && (int)$editItem['category_id'] === (int)$category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="text" name="name" placeholder="Item Name" value="<?= htmlspecialchars($editItem['name'] ?? '') ?>" required>

                <textarea name="description" rows="4" placeholder="Description"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>

                <input type="number" step="0.01" name="price" placeholder="Price" value="<?= htmlspecialchars((string)($editItem['price'] ?? '')) ?>" required>

                <input type="text" name="image" placeholder="Image Filename" value="<?= htmlspecialchars($editItem['image'] ?? '') ?>">

                <select name="status">
                    <option value="Available" <?= !$editItem || $editItem['status'] === 'Available' ? 'selected' : '' ?>>Available</option>
                    <option value="Unavailable" <?= $editItem && $editItem['status'] === 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
                </select>

                <button type="submit" class="btn"><?= $editItem ? 'Update Item' : 'Create Item' ?></button>
            </form>
        </div>
    </div>
</section>

<section class="services">
    <div class="container">
        <div class="section-title">
            <span class="tagline">Manage</span>
            <h2>Existing Menu Items</h2>
        </div>

        <div class="services-grid">
            <?php foreach ($items as $item): ?>
                <div class="service-card">
                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                    <p><?= htmlspecialchars($item['category_name']) ?></p>
                    <p><?= htmlspecialchars($item['description'] ?? '') ?></p>
                    <p><?= formatPrice((float)$item['price']) ?> | <?= htmlspecialchars($item['status']) ?></p>
                    <p>
                        <a href="<?= BASE_URL ?>admin/menu-items.php?edit=<?= (int)$item['id'] ?>">Edit</a>
                    </p>
                    <form method="post" action="<?= BASE_URL ?>admin/menu-items.php">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
