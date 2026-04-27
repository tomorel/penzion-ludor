<?php
$pageTitle = 'Kontakt';
$metaDescription = 'Kontakt na Penzion Ludor ve Strážnici.';
$currentPage = 'contact';
include 'sn/header.php';
?>

<section class="section container contact-page">
  <div class="section-heading">
    <h1>Kontaktujte nás</h1>
    <p>Adresa dle Booking.com: Náměstí Svobody 484, 696 62 Strážnice.</p>
  </div>

  <div class="contact-layout">
    <form class="contact-form card" method="post" action="#">
      <label for="name">Jméno a příjmení *</label>
      <input type="text" id="name" name="name" required>

      <label for="email">E-mail *</label>
      <input type="email" id="email" name="email" required>

      <label for="phone">Telefon</label>
      <input type="tel" id="phone" name="phone">

      <label for="message">Zpráva *</label>
      <textarea id="message" name="message" rows="5" required></textarea>

      <button type="submit" class="btn-primary">Odeslat poptávku</button>
    </form>

    <aside class="card contact-info">
      <h2>Penzion Ludor</h2>
      <p>Náměstí Svobody 484<br>696 62 Strážnice</p>
      <p><strong>Check‑in:</strong> 14:00–17:00</p>
      <p><strong>Check‑out:</strong> do 10:00</p>
      <p><strong>Vybavení:</strong> sdílená kuchyň, Wi‑Fi zdarma, parkování zdarma, rodinné i nekuřácké pokoje.</p>
    </aside>
  </div>
</section>

<?php include 'sn/footer.php'; ?>
