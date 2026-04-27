<?php
$pageTitle = 'Pokoje';
$metaDescription = 'Typy pokojů v Penzionu Ludor dle aktuální nabídky na Booking.com.';
$currentPage = 'rooms';
include 'sn/header.php';
?>

<section class="section container">
  <div class="section-heading">
    <h1>Naše pokoje</h1>
    <p>Popisy pokojů vychází z aktuálních typů uvedených na Booking.com.</p>
  </div>

  <div class="cards-grid rooms-grid">
    <article class="card room-card">
      <img src="assets/img/pokoj-triple-a.svg" alt="Třílůžkový pokoj s koupelnou">
      <h2>Třílůžkový pokoj s koupelnou</h2>
      <p>Dispozice: 1 jednolůžková postel a 1 manželská postel.</p>
      <span class="pill">Kapacita: až 3 hosté</span>
    </article>

    <article class="card room-card">
      <img src="assets/img/pokoj-triple-b.svg" alt="Třílůžkový pokoj s koupelnou">
      <h2>Třílůžkový pokoj s koupelnou</h2>
      <p>Druhá samostatně nabízená varianta třílůžkového pokoje.</p>
      <span class="pill">Kapacita: až 3 hosté</span>
    </article>

    <article class="card room-card">
      <img src="assets/img/pokoj-family.svg" alt="Rodinný pokoj s vlastní koupelnou">
      <h2>Rodinný pokoj s vlastní koupelnou</h2>
      <p>Dispozice: 2 manželské postele, vhodné pro rodinný pobyt.</p>
      <span class="pill">Kapacita: až 4 hosté</span>
    </article>

    <article class="card room-card">
      <img src="assets/img/pokoj-quad-external-bath.svg" alt="Čtyřlůžkový pokoj se soukromou koupelnou mimo pokoj">
      <h2>Čtyřlůžkový pokoj se soukromou koupelnou mimo pokoj</h2>
      <p>Dispozice: 2 manželské postele + soukromá koupelna umístěná mimo pokoj.</p>
      <span class="pill">Kapacita: až 4 hosté</span>
    </article>
  </div>
</section>

<?php include 'sn/footer.php'; ?>
