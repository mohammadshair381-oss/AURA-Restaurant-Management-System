<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$pageTitle = "Register | AURA Restaurant";
$error = null;

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO users (name, email, phone, password, role)
                VALUES (:name, :email, :phone, :password, 'user')
            ");

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone,
                ':password' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            redirect(BASE_URL . 'login.php');
        } catch (PDOException $e) {
            $error = "Email is already registered.";
        }
    }
}

require_once 'includes/header.php';
?>

<section class="hero">
    <div class="container hero-wrapper">
        <div class="hero-content">
            <span class="tagline">Join AURA</span>
            <h1>Create Account</h1>
            <p>Register to keep your reservation requests connected to your profile.</p>
        </div>
        <div class="about-content">
            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form class="contact-form" method="post" action="<?= BASE_URL ?>register.php">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="tel" name="phone" placeholder="Phone Number">
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn">Register</button>
            </form>
            <p><a href="<?= BASE_URL ?>login.php">Already have an account?</a></p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
