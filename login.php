<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$pageTitle = "Login | AURA Restaurant";
$error = null;

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        loginUser($user);
        redirect(isAdmin() ? BASE_URL . 'admin/dashboard.php' : BASE_URL . 'index.php');
    }

    $error = "Invalid email or password.";
}

require_once 'includes/header.php';
?>

<section class="hero">
    <div class="container hero-wrapper">
        <div class="hero-content">
            <span class="tagline">Welcome Back</span>
            <h1>Login To AURA</h1>
            <p>Access your account or use the default admin account for project review.</p>
        </div>
        <div class="about-content">
            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form class="contact-form" method="post" action="<?= BASE_URL ?>login.php">
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn">Login</button>
            </form>
            <p><a href="<?= BASE_URL ?>register.php">Create an account</a></p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
