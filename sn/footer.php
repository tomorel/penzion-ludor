  </main>
  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <h3>Penzion Ludor</h3>
        <p>Ubytování v centru Strážnice.</p>
      </div>
      <div>
        <h4>Adresa</h4>
        <p>Náměstí Svobody 484<br>696 62 Strážnice</p>
      </div>
      <div>
        <h4>Dle Booking.com</h4>
        <p>Skóre: 9,0 / 10</p>
        <p>Nejoblíbenější vybavení: Wi‑Fi zdarma, parkování zdarma, rodinné pokoje.</p>
      </div>
    </div>
    <p class="copyright">&copy; <?= date('Y') ?> Penzion Ludor. Všechna práva vyhrazena.</p>
  </footer>

  <script>
    const navToggle = document.querySelector('.nav-toggle');
    const siteNav = document.querySelector('#site-nav');

    if (navToggle && siteNav) {
      navToggle.addEventListener('click', () => {
        const expanded = navToggle.getAttribute('aria-expanded') === 'true';
        navToggle.setAttribute('aria-expanded', String(!expanded));
        siteNav.classList.toggle('open');
      });
    }

    const form = document.querySelector('.contact-form');
    if (form) {
      form.addEventListener('submit', (event) => {
        const requiredFields = form.querySelectorAll('[required]');
        let valid = true;

        requiredFields.forEach((field) => {
          if (!field.value.trim()) {
            valid = false;
            field.classList.add('error');
          } else {
            field.classList.remove('error');
          }
        });

        if (!valid) {
          event.preventDefault();
          alert('Prosím vyplňte všechna povinná pole.');
        }
      });
    }
  </script>
</body>
</html>
