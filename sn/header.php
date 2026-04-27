<?php
$currentPage = $currentPage ?? '';
$pageTitle = $pageTitle ?? 'Penzion Ludor';
$metaDescription = $metaDescription ?? 'Moderní ubytování v centru Strážnice.';
?>
<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | penzion.ludor.cz</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container nav-wrap">
      <a href="index.php" class="logo" aria-label="Penzion Ludor domů">
        <span class="logo-badge">L</span>
        <span>Penzion Ludor</span>
      </a>
      <button class="nav-toggle" aria-expanded="false" aria-controls="site-nav">
        <span class="sr-only">Zobrazit menu</span>
        ☰
      </button>
      <nav id="site-nav" class="site-nav" aria-label="Hlavní navigace">
        <a class="<?= $currentPage === 'home' ? 'active' : '' ?>" href="index.php">Domů</a>
        <a class="<?= $currentPage === 'rooms' ? 'active' : '' ?>" href="pokoje.php">Pokoje</a>
        <a class="<?= $currentPage === 'contact' ? 'active' : '' ?>" href="kontakt.php">Kontakt</a>
      </nav>
    </div>
  </header>
  <main>
