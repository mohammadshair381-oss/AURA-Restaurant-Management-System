<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$pageTitle = "AURA Restaurant | Premium Fine Dining";

require_once 'includes/header.php';
?>





    <!-- Hero -->

    <section class="hero">

        <div class="container hero-wrapper">

            <div class="hero-content">

                <span class="tagline">
                    Luxury Fine Dining
                </span>

                <h1>
                    A Culinary Experience Beyond Expectations
                </h1>

                <p>

                    Discover handcrafted gourmet dishes, elegant interiors,
                    and unforgettable hospitality designed to make every
                    dining experience truly exceptional.

                </p>

                <div class="hero-buttons">

                    <a href="<?= BASE_URL ?>menu.php" class="btn">
                        Explore Menu
                    </a>

                    <a href="<?= BASE_URL ?>contact.php" class="btn-outline">
                        Book Now
                    </a>

                </div>

            </div>

            <div class="hero-image">

                <img src="<?= BASE_URL ?>assets/images/hero-v2.jpg" alt="Luxury Restaurant">

            </div>

        </div>

    </section>

    <!-- Statistics -->

    <section class="stats">

        <div class="container stats-grid">

            <div class="stat-card">

                <h2>20+</h2>

                <p>Years of Excellence</p>

            </div>

            <div class="stat-card">

                <h2>5000+</h2>

                <p>Happy Customers</p>

            </div>

            <div class="stat-card">

                <h2>15+</h2>

                <p>Expert Chefs</p>

            </div>

            <div class="stat-card">

                <h2>35+</h2>

                <p>Awards Won</p>

            </div>

        </div>

    </section>

        <!-- About -->

    <section class="about">

        <div class="container about-wrapper">

            <div class="about-image">

                <img src="<?= BASE_URL ?>assets/images/chef-v2.jpg" alt="Executive Chef">

            </div>

            <div class="about-content">

                <span class="tagline">
                    About AURA
                </span>

                <h2>
                    Where Passion Meets Perfection
                </h2>

                <p>

                    At AURA Restaurant, every dish is crafted with passion,
                    using the finest ingredients and modern culinary
                    techniques to deliver an unforgettable dining experience.

                </p>

                <p>

                    From intimate dinners to grand celebrations,
                    our luxurious ambiance and exceptional hospitality
                    make every visit truly memorable.

                </p>

                <a href="<?= BASE_URL ?>about.php" class="btn">

                    Discover More

                </a>

            </div>

        </div>

    </section>


    <!-- Services -->

    <section class="services">

        <div class="container">

            <div class="section-title">

                <span class="tagline">

                    Premium Services

                </span>

                <h2>

                    Experience More Than Dining

                </h2>

            </div>

            <div class="services-grid">

                <div class="service-card">

                    <img src="<?= BASE_URL ?>assets/images/service1.jpg" alt="Private Dining">

                    <h3>Private Dining</h3>

                    <p>

                        Elegant private spaces designed for family
                        celebrations, business meetings and special occasions.

                    </p>

                </div>

                <div class="service-card">

                    <img src="<?= BASE_URL ?>assets/images/service2.jpg" alt="Online Reservation">

                    <h3>Online Reservation</h3>

                    <p>

                        Reserve your favorite table quickly through our
                        seamless reservation experience.

                    </p>

                </div>

                <div class="service-card">

                    <img src="<?= BASE_URL ?>assets/images/service3.jpg" alt="Premium Catering">

                    <h3>Premium Catering</h3>

                    <p>

                        Luxury catering services with customized gourmet
                        menus for weddings and corporate events.

                    </p>

                </div>

                <div class="service-card">

                    <img src="<?= BASE_URL ?>assets/images/service4.jpg" alt="Live Music">

                    <h3>Live Music</h3>

                    <p>

                        Enjoy live performances while experiencing
                        world-class cuisine in a relaxing atmosphere.

                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- Signature Menu -->

    <section class="signature-menu">

        <div class="container">

            <div class="section-title">

                <span class="tagline">

                    Signature Collection

                </span>

                <h2>

                    Chef's Recommended Dishes

                </h2>

            </div>

            <div class="menu-grid">

                <div class="menu-card">

                    <img src="<?= BASE_URL ?>assets/images/dish1.png" alt="Signature Steak">

                    <div class="menu-content">

                        <span class="category">

                            Main Course

                        </span>

                        <h3>

                            Signature Grilled Steak

                        </h3>

                        <div class="rating">

                            ★★★★★

                        </div>

                        <div class="price">

                            ₹1,499

                        </div>

                    </div>

                </div>

                <div class="menu-card">

                    <img src="<?= BASE_URL ?>assets/images/dish2.png" alt="Seafood">

                    <div class="menu-content">

                        <span class="category">

                            Seafood

                        </span>

                        <h3>

                            Premium Seafood Platter

                        </h3>

                        <div class="rating">

                            ★★★★★

                        </div>

                        <div class="price">

                            ₹1,799

                        </div>

                    </div>

                </div>

                <div class="menu-card">

                    <img src="<?= BASE_URL ?>assets/images/dish3.png" alt="Dessert">

                    <div class="menu-content">

                        <span class="category">

                            Dessert

                        </span>

                        <h3>

                            Chocolate Lava Delight

                        </h3>

                        <div class="rating">

                            ★★★★★

                        </div>

                        <div class="price">

                            ₹599

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

        <!-- Gallery -->

    <section class="gallery">

        <div class="container">

            <div class="section-title">

                <span class="tagline">
                    Restaurant Gallery
                </span>

                <h2>
                    Moments of Elegance
                </h2>

            </div>

            <div class="gallery-grid">

                <div class="gallery-item">

                    <img src="<?= BASE_URL ?>assets/images/gallery-v2-1.jpg" alt="Restaurant Interior">

                </div>

                <div class="gallery-item">

                    <img src="<?= BASE_URL ?>assets/images/gallery-v2-2.jpg" alt="Luxury Dining">

                </div>

                <div class="gallery-item">

                    <img src="<?= BASE_URL ?>assets/images/gallery-v2-3.jpg" alt="Restaurant Lounge">

                </div>

                <div class="gallery-item">

                    <img src="<?= BASE_URL ?>assets/images/gallery-v2-4.jpg" alt="Evening Ambience">

                </div>

            </div>

        </div>

    </section>


    <!-- Testimonials -->

    <section class="testimonials">

        <div class="container">

            <div class="section-title">

                <span class="tagline">
                    Happy Guests
                </span>

                <h2>
                    What Our Customers Say
                </h2>

            </div>

            <div class="testimonial-grid">

                <div class="testimonial-card">

                    <img src="<?= BASE_URL ?>assets/images/customer1.png" alt="Customer">

                    <h3>Rahul Sharma</h3>

                    <div class="rating">★★★★★</div>

                    <p>

                        "Outstanding food, elegant ambience and exceptional
                        hospitality. AURA exceeded every expectation."

                    </p>

                </div>

                <div class="testimonial-card">

                    <img src="<?= BASE_URL ?>assets/images/customer2.png" alt="Customer">

                    <h3>Priya Mehta</h3>

                    <div class="rating">★★★★★</div>

                    <p>

                        "Every dish was beautifully presented and tasted
                        absolutely amazing. Highly recommended."

                    </p>

                </div>

                <div class="testimonial-card">

                    <img src="<?= BASE_URL ?>assets/images/customer3.png" alt="Customer">

                    <h3>Amit Verma</h3>

                    <div class="rating">★★★★★</div>

                    <p>

                        "One of the finest dining experiences I've ever had.
                        Perfect for family dinners and celebrations."

                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- Reservation CTA -->

    <section class="reservation">

        <div class="container reservation-content">

            <h2>
                Reserve Your Table Today
            </h2>

            <p>

                Experience premium dining with handcrafted cuisine,
                luxurious interiors and world-class hospitality.

            </p>

            <a href="<?= BASE_URL ?>contact.php" class="btn">

                Book Your Table

            </a>

        </div>

    </section>




<?php require_once 'includes/footer.php'; ?>