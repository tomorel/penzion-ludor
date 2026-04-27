<?php
$pageTitle = 'Penzion Ludor';
$metaDescription = 'Penzion Ludor ve Strážnici – pokoje, vybavení a kontaktní informace dle Booking.com.';
$currentPage = 'home';
include 'sn/header.php';
?>

<section class="hero">
  <img src="assets/img/hero-straznice.svg" alt="Penzion Ludor ve Strážnici" class="hero-image">
  <div class="hero-content container">
    <p class="kicker">penzion.ludor.cz</p>
    <h1>Penzion Ludor</h1>
    <p class="subtitle">V centru Strážnice</p>
    <a href="kontakt.php" class="btn-primary">Zjistit dostupnost</a>
  </div>
</section>

<section class="section container">
  <div class="section-heading">
    <h2>Přehled pokojů</h2>
    <p>Typy pokojů odpovídají aktuálnímu přehledu na Booking.com.</p>
  </div>
  <div class="cards-grid">
    <article class="card">
      <img src="assets/img/pokoj-triple-a.svg" alt="Třílůžkový pokoj s koupelnou">
      <h3>Třílůžkový pokoj s koupelnou</h3>
      <p>1 jednolůžková postel + 1 manželská postel.</p>
      <span class="pill">Kapacita: 3 osoby</span>
    </article>
    <article class="card">
      <img src="assets/img/pokoj-triple-b.svg" alt="Třílůžkový pokoj s koupelnou">
      <h3>Třílůžkový pokoj s koupelnou</h3>
      <p>Druhá varianta stejného typu pokoje vedená v nabídce.</p>
      <span class="pill">Kapacita: 3 osoby</span>
    </article>
    <article class="card">
      <img src="assets/img/pokoj-family.svg" alt="Rodinný pokoj s vlastní koupelnou">
      <h3>Rodinný pokoj s vlastní koupelnou</h3>
      <p>2 manželské postele pro rodinný pobyt.</p>
      <span class="pill">Kapacita: 4 osoby</span>
    </article>
    <article class="card">
      <img src="assets/img/pokoj-quad-external-bath.svg" alt="Čtyřlůžkový pokoj se soukromou koupelnou mimo pokoj">
      <h3>Čtyřlůžkový pokoj se soukromou koupelnou mimo pokoj</h3>
      <p>2 manželské postele a soukromá koupelna mimo pokoj.</p>
      <span class="pill">Kapacita: 4 osoby</span>
    </article>
  </div>
</section>

<section class="section section-soft">
  <div class="container pricing">
    <div class="section-heading">
      <h2>Hodnocení a vybavení</h2>
      <p>Aktualizováno dle Booking.com (9,0 / 10, 36 hodnocení).</p>
    </div>
    <div class="price-table">
      <div><strong>Lokalita</strong><span>9,5 / 10</span></div>
      <div><strong>Čistota</strong><span>9,7 / 10</span></div>
      <div><strong>Personál</strong><span>9,9 / 10</span></div>
      <div><strong>Nejoblíbenější vybavení</strong><span>Nekuřácké pokoje, Wi‑Fi zdarma (37 Mbps), parkování zdarma</span></div>
    </div>
  </div>
</section>

<section class="section container">
  <div class="section-heading">
    <h2>Mapa</h2>
    <p>Náměstí Svobody 484, 696 62 Strážnice.</p>
  </div>
  <div class="map-wrap">
    <iframe
      title="Mapa Penzion Ludor"
      src="https://www.google.com/maps?q=N%C3%A1m%C4%9Bst%C3%AD+Svobody+484,+Str%C3%A1%C5%BEnice&output=embed"
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</section>

<section class="section container contact-cta">
  <div>
    <h2>Kontakt</h2>
    <p>Check‑in: 14:00–17:00, check‑out: do 10:00. Pro rezervaci vyplňte formulář níže.</p>
  </div>
  <a href="kontakt.php" class="btn-primary">Přejít na kontakt</a>
</section>

<?php include 'sn/footer.php'; ?>
