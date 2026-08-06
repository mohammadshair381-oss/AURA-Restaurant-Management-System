<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$pageTitle = "Contact | AURA Restaurant";
$reservationMessage = null;
$reservationError = null;
$contactMessage = null;
$contactError = null;

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod === 'POST') {
    $formType = $_POST['form_type'] ?? '';

    if ($formType === 'reservation') {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO reservations
                    (user_id, customer_name, email, phone, guests, reservation_date, reservation_time, special_request)
                VALUES
                    (:user_id, :customer_name, :email, :phone, :guests, :reservation_date, :reservation_time, :special_request)
            ");

            $stmt->execute([
                ':user_id' => currentUserId(),
                ':customer_name' => sanitize($_POST['customer_name'] ?? ''),
                ':email' => sanitize($_POST['email'] ?? ''),
                ':phone' => sanitize($_POST['phone'] ?? ''),
                ':guests' => (int)($_POST['guests'] ?? 1),
                ':reservation_date' => $_POST['reservation_date'] ?? '',
                ':reservation_time' => $_POST['reservation_time'] ?? '',
                ':special_request' => sanitize($_POST['special_request'] ?? '')
            ]);

            $reservationMessage = "Reservation request submitted successfully.";
        } catch (Throwable $e) {
            $reservationError = "Reservation could not be saved. Please check the details.";
        }
    }

    if ($formType === 'contact') {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages (name, email, subject, message)
                VALUES (:name, :email, :subject, :message)
            ");

            $stmt->execute([
                ':name' => sanitize($_POST['name'] ?? ''),
                ':email' => sanitize($_POST['email'] ?? ''),
                ':subject' => sanitize($_POST['subject'] ?? ''),
                ':message' => sanitize($_POST['message'] ?? '')
            ]);

            $contactMessage = "Message sent successfully.";
        } catch (Throwable $e) {
            $contactError = "Message could not be saved. Please check the details.";
        }
    }
}

require_once 'includes/header.php';
?>

    <!-- Hero -->

    <section class="hero">

        <div class="container hero-wrapper">

            <div class="hero-content">

                <span class="tagline">

                    Contact Us

                </span>

                <h1>

                    We'd Love To Welcome You

                </h1>

                <p>

                    Whether you're planning a romantic dinner,
                    family celebration, or corporate gathering,
                    our team is here to make your experience memorable.

                </p>

            </div>

            <div class="hero-image">

                <img src="<?= BASE_URL ?>assets/images/hero-v2.jpg" alt="AURA Restaurant">

            </div>

        </div>

    </section>


    <!-- Contact Information -->

    <section class="services">

        <div class="container">

            <div class="section-title">

                <span class="tagline">

                    Get In Touch

                </span>

                <h2>

                    Contact Information

                </h2>

            </div>

            <div class="services-grid">

                <div class="service-card">

                    <h3>Address</h3>

                    <p>

                        Connaught Place<br>
                        New Delhi, India

                    </p>

                </div>

                <div class="service-card">

                    <h3>Phone</h3>

                    <p>

                        +91 98765 43210<br>
                        +91 98765 43211

                    </p>

                </div>

                <div class="service-card">

                    <h3>Email</h3>

                    <p>

                        info@aurarestaurant.com<br>
                        reservations@aurarestaurant.com

                    </p>

                </div>

                <div class="service-card">

                    <h3>Opening Hours</h3>

                    <p>

                        Mon - Fri : 11 AM - 11 PM<br>
                        Sat - Sun : 10 AM - 12 AM

                    </p>

                </div>

            </div>

        </div>

    </section>

        <!-- Contact Form -->

    <section class="about">

        <div class="container about-wrapper">

            <div class="about-content">

                <span class="tagline">

                    Reservation Request

                </span>

                <h2>

                    Book Your Table

                </h2>

                <p>

                    Fill out the form below and our team will contact you
                    shortly to confirm your reservation.

                </p>

                <?php if ($reservationMessage): ?>
                    <p><?= htmlspecialchars($reservationMessage) ?></p>
                <?php endif; ?>

                <?php if ($reservationError): ?>
                    <p><?= htmlspecialchars($reservationError) ?></p>
                <?php endif; ?>

                <form class="contact-form" method="post" action="<?= BASE_URL ?>contact.php">

                    <input type="hidden" name="form_type" value="reservation">

                    <input type="text" name="customer_name" placeholder="Full Name" required>

                    <input type="email" name="email" placeholder="Email Address" required>

                    <input type="tel" name="phone" placeholder="Phone Number" required>

                    <input type="date" name="reservation_date" required>

                    <input type="time" name="reservation_time" required>

                    <input type="number" name="guests" placeholder="Number of Guests" min="1" required>

                    <textarea name="special_request" rows="6" placeholder="Special Request"></textarea>

                    <button type="submit" class="btn">

                        Book Reservation

                    </button>

                </form>

            </div>

            <div class="about-image">

                <iframe
                    src="https://www.google.com/maps?q=Connaught+Place+New+Delhi&output=embed"
                    width="100%"
                    height="600"
                    style="border:0;border-radius:20px;"
                    loading="lazy"
                    allowfullscreen>
                </iframe>

            </div>

        </div>

    </section>

    <section class="about">

        <div class="container about-wrapper">

            <div class="about-content">

                <span class="tagline">Send Message</span>

                <h2>Contact Our Team</h2>

                <p>
                    Share your question or request and our team will respond shortly.
                </p>

                <?php if ($contactMessage): ?>
                    <p><?= htmlspecialchars($contactMessage) ?></p>
                <?php endif; ?>

                <?php if ($contactError): ?>
                    <p><?= htmlspecialchars($contactError) ?></p>
                <?php endif; ?>

                <form class="contact-form" method="post" action="<?= BASE_URL ?>contact.php">

                    <input type="hidden" name="form_type" value="contact">

                    <input type="text" name="name" placeholder="Full Name" required>

                    <input type="email" name="email" placeholder="Email Address" required>

                    <input type="text" name="subject" placeholder="Subject">

                    <textarea name="message" rows="6" placeholder="Message" required></textarea>

                    <button type="submit" class="btn">Send Message</button>

                </form>

            </div>

            <div class="about-content">

                <span class="tagline">Fine Dining Experience</span>

                <h2>Reserve Your Perfect Evening</h2>

                <p>

                    Enjoy handcrafted gourmet cuisine, elegant interiors,
                    and exceptional hospitality for every special occasion.

                </p>

                <a href="tel:+919876543210" class="btn">

                    Call Now

                </a>

            </div>

        </div>

    </section>

<?php require_once 'includes/footer.php'; ?>
