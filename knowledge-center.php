<?php
$pageTitle = 'Knowledge Center | POSA Market Education';
$pageDescription = 'Browse POSA educational videos, articles, and social content.';
$activePage = 'knowledge';
$canonicalPath = 'knowledge-center.php';


// 1. Include your new database connection file

require __DIR__ . '/includes/db.php'; 

require __DIR__ . '/includes/header.php';

require __DIR__ . '/includes/navbar.php';

// 2. Fetch the data directly from the database

if (!isset($pdo)) {
    die('PDO connection not loaded. Check includes/db.php');
}
 $stmt = $pdo->query("SELECT * FROM knowledge_items ORDER BY id DESC");
 
//  $stmt = $pdo->query("SELECT * FROM knowledge_content ORDER BY id DESC");



$knowledgeContent = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getPlatformSocialLink(string $platform): string
{
    $links = [
        'Instagram' => 'https://www.instagram.com/posaresearch/',
        'Facebook' => 'https://www.facebook.com/posaresearchanalyst',
        'YouTube' => 'https://www.youtube.com/@PosaResearch',
    ];

    return $links[$platform] ?? '#';
}
?>

<main id="main-content">
    <!-- ... your existing hero section ... -->

    <section class="section" aria-labelledby="library-title">
        <div class="container">
            <!-- ... your existing headings/filter bar ... -->

            <!-- 3. PASTE THE DYNAMIC GRID HERE -->
            <div class="knowledge-grid">
                <?php foreach ($knowledgeContent as $item): 
                    // Logic to map platform to FontAwesome icon
                    $icon = ($item['platform'] == 'YouTube') ? 'fa-brands fa-youtube' : 
                            (($item['platform'] == 'Instagram') ? 'fa-brands fa-instagram' : 'fa-brands fa-facebook');
                    $platformSocialLink = getPlatformSocialLink($item['platform']);
                ?>
                <article class="card knowledge-card" data-platform="<?= htmlspecialchars($item['platform'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="knowledge-thumb">
                        <img src="<?= htmlspecialchars($item['thumbnail'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>" width="640" height="400" loading="lazy" decoding="async">
                        <a class="platform-badge" href="<?= htmlspecialchars($platformSocialLink, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Open <?= htmlspecialchars($item['platform'], ENT_QUOTES, 'UTF-8') ?> page">
                            <i class="<?= $icon ?>" aria-hidden="true"></i><?= htmlspecialchars($item['platform'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </div>
                    <div class="knowledge-body">
                        <h2><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <a class="button button-small" href="<?= htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                            <?= htmlspecialchars($item['cta'], ENT_QUOTES, 'UTF-8') ?> 
                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
