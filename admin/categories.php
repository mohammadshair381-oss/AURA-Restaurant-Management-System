<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$pageTitle = "Categories | AURA Restaurant";
$message = null;
$error = null;
$editCategory = null;

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = sanitize($_POST['name'] ?? '');

    try {
        if ($action === 'create') {
            if ($name === '') {
                throw new RuntimeException("Category name is required.");
            }

            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (:name)");
            $stmt->execute([':name' => $name]);
            $message = "Category created successfully.";
        }

        if ($action === 'update') {
            if ($name === '') {
                throw new RuntimeException("Category name is required.");
            }

            $stmt = $pdo->prepare("UPDATE categories SET name = :name WHERE id = :id");
            $stmt->execute([
                ':id' => (int)($_POST['id'] ?? 0),
                ':name' => $name
            ]);
            $message = "Category updated successfully.";
        }

        if ($action === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
            $stmt->execute([':id' => (int)($_POST['id'] ?? 0)]);
            $message = "Category deleted successfully.";
        }
    } catch (Throwable $e) {
        $error = "Operation failed. Please check the category details.";
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute([':id' => (int)$_GET['edit']]);
    $editCategory = $stmt->fetch();
}

$categoriesStmt = $pdo->prepare("
    SELECT categories.*, COUNT(menu_items.id) AS item_count
    FROM categories
    LEFT JOIN menu_items ON menu_items.category_id = categories.id
    GROUP BY categories.id
    ORDER BY categories.id DESC
");
$categoriesStmt->execute();
$categories = $categoriesStmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="hero">
    <div class="container hero-wrapper">
        <div class="hero-content">
            <span class="tagline">Admin</span>
            <h1>Categories</h1>
            <p>Create, view, update, and delete menu categories.</p>
            <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn-outline">Back To Dashboard</a>
        </div>

        <div class="about-content">
            <?php if ($message): ?>
                <p><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form class="contact-form" method="post" action="<?= BASE_URL ?>admin/categories.php">
                <input type="hidden" name="action" value="<?= $editCategory ? 'update' : 'create' ?>">

                <?php if ($editCategory): ?>
                    <input type="hidden" name="id" value="<?= (int)$editCategory['id'] ?>">
                <?php endif; ?>

                <input type="text" name="name" placeholder="Category Name" value="<?= htmlspecialchars($editCategory['name'] ?? '') ?>" required>

                <button type="submit" class="btn"><?= $editCategory ? 'Update Category' : 'Create Category' ?></button>
            </form>
        </div>
    </div>
</section>

<section class="services">
    <div class="container">
        <div class="section-title">
            <span class="tagline">Manage</span>
            <h2>Existing Categories</h2>
        </div>

        <div class="services-grid">
            <?php foreach ($categories as $category): ?>
                <div class="service-card">
                    <h3><?= htmlspecialchars($category['name']) ?></h3>
                    <p><?= (int)$category['item_count'] ?> menu items</p>
                    <p>
                        <a href="<?= BASE_URL ?>admin/categories.php?edit=<?= (int)$category['id'] ?>">Edit</a>
                    </p>
                    <form method="post" action="<?= BASE_URL ?>admin/categories.php">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$category['id'] ?>">
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
