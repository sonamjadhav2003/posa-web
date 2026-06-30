<?php
$pageTitle = $pageTitle ?? 'POSA | Personalized Objective Strategic Analysis';
$pageDescription = $pageDescription ?? 'Independent, actionable equity research and investor education for Indian market participants.';
$activePage = $activePage ?? '';
$canonicalPath = $canonicalPath ?? basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0a2d6f">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="POSA">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="assets/posalogo.png?v=2">
    <link rel="canonical" href="<?= htmlspecialchars($canonicalPath, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="icon" href="assets/posalogo.png?v=2" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body data-page="<?= htmlspecialchars($activePage, ENT_QUOTES, 'UTF-8') ?>">
<a class="skip-link" href="#main-content">Skip to main content</a>
