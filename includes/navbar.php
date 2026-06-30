<?php
function navClass(string $page, string $activePage): string
{
    return $page === $activePage ? 'nav-link active' : 'nav-link';
}
?>
<header class="site-header" id="site-header">
    <div class="container nav-shell">
        <a class="brand" href="index.php" aria-label="POSA home">
            <img src="assets/posalogo.png?v=2" alt="POSA Research logo" width="160" height="64" decoding="async">
        </a>

        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation menu">
            <span></span><span></span><span></span>
        </button>

        <nav class="primary-nav" id="primary-navigation" aria-label="Primary navigation">
            <a class="<?= navClass('home', $activePage) ?>" href="index.php">Home</a>
            <a class="<?= navClass('about', $activePage) ?>" href="about.php">About Us</a>
            <a class="<?= navClass('services', $activePage) ?>" href="products-services.php">Products &amp; Services</a>
            <a class="<?= navClass('knowledge', $activePage) ?>" href="knowledge-center.php">Knowledge Center</a>
            <a class="<?= navClass('compliance', $activePage) ?>" href="compliance.php">Compliance</a>
        </nav>
    </div>
</header>
