<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<header class="header">

    <div class="container navbar">

        <a href="<?= BASE_URL ?>index.php" class="logo">AURA</a>

        <nav class="nav-menu">

            <ul class="nav-links">

                <li>
                    <a href="<?= BASE_URL ?>index.php"
                        class="<?= $currentPage == 'index.php' ? 'active' : '' ?>">
                        Home
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>about.php"
                        class="<?= $currentPage == 'about.php' ? 'active' : '' ?>">
                        About
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>menu.php"
                        class="<?= $currentPage == 'menu.php' ? 'active' : '' ?>">
                        Menu
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>contact.php"
                        class="<?= $currentPage == 'contact.php' ? 'active' : '' ?>">
                        Contact
                    </a>
                </li>

                <?php if (isLoggedIn()): ?>

                    <?php if (isAdmin()): ?>

                        <li>
                            <a href="<?= BASE_URL ?>admin/dashboard.php">
                                Dashboard
                            </a>
                        </li>

                    <?php endif; ?>

                    <li>
                        <a href="<?= BASE_URL ?>logout.php">
                            Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li>
                        <a href="<?= BASE_URL ?>login.php">
                            Login
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </nav>

        <a href="<?= BASE_URL ?>contact.php" class="btn">
            Reserve Table
        </a>

        <div class="menu-toggle">
            ☰
        </div>

    </div>

</header>
