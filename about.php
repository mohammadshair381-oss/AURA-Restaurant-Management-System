<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$pageTitle = "About | AURA Restaurant";

require_once 'includes/header.php';
?>



    <!-- About Hero -->

    <section class="hero">

        <div class="container hero-wrapper">

            <div class="hero-content">

                <span class="tagline">

                    About AURA

                </span>

                <h1>

                    Crafting Memorable Dining Experiences Since 2005

                </h1>

                <p>

                    AURA Restaurant combines exceptional cuisine,
                    elegant interiors, and genuine hospitality to create
                    unforgettable moments for every guest.

                </p>

            </div>

            <div class="hero-image">

                <img src="<?= BASE_URL ?>assets/images/hero-v2.jpg" alt="Luxury Restaurant">

            </div>

        </div>

    </section>

        <!-- Our Story -->

    <section class="about">

        <div class="container about-wrapper">

            <div class="about-image">

                <img src="<?= BASE_URL ?>assets/images/chef-v2.jpg" alt="Executive Chef">

            </div>

            <div class="about-content">

                <span class="tagline">

                    Our Story

                </span>

                <h2>

                    A Journey of Passion & Excellence

                </h2>

                <p>

                    Since 2005, AURA Restaurant has been dedicated to
                    creating extraordinary dining experiences by combining
                    premium ingredients, innovative recipes, and exceptional
                    hospitality.

                </p>

                <p>

                    Every meal is thoughtfully prepared by our expert chefs,
                    ensuring every guest enjoys unforgettable flavors in an
                    elegant atmosphere.

                </p>

            </div>

        </div>

    </section>


    <!-- Mission & Vision -->

    <section class="services">

        <div class="container">

            <div class="section-title">

                <span class="tagline">

                    Our Philosophy

                </span>

                <h2>

                    Mission, Vision & Values

                </h2>

            </div>

            <div class="services-grid">

                <div class="service-card">

                    <h3>

                        Our Mission

                    </h3>

                    <p>

                        To provide exceptional fine dining experiences
                        through world-class cuisine, outstanding service,
                        and unforgettable hospitality.

                    </p>

                </div>

                <div class="service-card">

                    <h3>

                        Our Vision

                    </h3>

                    <p>

                        To become one of India's most admired luxury
                        restaurants known for culinary excellence and
                        elegant dining experiences.

                    </p>

                </div>

                <div class="service-card">

                    <h3>

                        Our Values

                    </h3>

                    <p>

                        Quality, innovation, authenticity, and customer
                        satisfaction remain at the heart of everything
                        we create.

                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- Highlights -->

    <section class="stats">

        <div class="container stats-grid">

            <div class="stat-card">

                <h2>20+</h2>

                <p>Years of Excellence</p>

            </div>

            <div class="stat-card">

                <h2>50+</h2>

                <p>Signature Dishes</p>

            </div>

            <div class="stat-card">

                <h2>15+</h2>

                <p>Professional Chefs</p>

            </div>

            <div class="stat-card">

                <h2>5000+</h2>

                <p>Happy Guests</p>

            </div>

        </div>

    </section>


    <!-- Why Choose Us -->

    <section class="services">

        <div class="container">

            <div class="section-title">

                <span class="tagline">

                    Why Choose Us

                </span>

                <h2>

                    Experience the AURA Difference

                </h2>

            </div>

            <div class="services-grid">

                <div class="service-card">

                    <h3>

                        Premium Ingredients

                    </h3>

                    <p>

                        Fresh, carefully selected ingredients sourced
                        from trusted suppliers for unmatched quality.

                    </p>

                </div>

                <div class="service-card">

                    <h3>

                        Luxury Ambience

                    </h3>

                    <p>

                        Elegant interiors designed to create memorable
                        dining experiences for every occasion.

                    </p>

                </div>

                <div class="service-card">

                    <h3>

                        Expert Chefs

                    </h3>

                    <p>

                        Highly experienced culinary professionals
                        delivering exceptional flavors with creativity.

                    </p>

                </div>

                <div class="service-card">

                    <h3>

                        Exceptional Service

                    </h3>

                    <p>

                        Friendly, attentive staff dedicated to making
                        every guest feel special and welcomed.

                    </p>

                </div>

            </div>

        </div>

    </section>

        <!-- Meet Our Chef -->

    <section class="about">

        <div class="container about-wrapper">

            <div class="about-content">

                <span class="tagline">

                    Meet Our Chef

                </span>

                <h2>

                    Excellence Crafted by Passion

                </h2>

                <p>

                    Our Executive Chef brings years of international
                    culinary expertise, combining classic techniques
                    with modern creativity to create extraordinary dishes.

                </p>

                <p>

                    Every menu is thoughtfully curated to deliver
                    exceptional flavors, elegant presentation, and
                    unforgettable dining experiences.

                </p>

            </div>

            <div class="about-image">

                <img src="<?= BASE_URL ?>assets/images/chef-v2.jpg" alt="Executive Chef">

            </div>

        </div>

    </section>


    <!-- Reservation CTA -->

    <section class="reservation">

        <div class="container reservation-content">

            <span class="tagline">

                Reserve Your Table

            </span>

            <h2>

                Experience Luxury Dining Today

            </h2>

            <p>

                Whether it's a romantic dinner, family gathering,
                or business meeting, AURA Restaurant offers the
                perfect setting for every occasion.

            </p>

            <a href="<?= BASE_URL ?>contact.php" class="btn">

                Book Now

            </a>

        </div>

    </section>



<?php require_once 'includes/footer.php'; ?>