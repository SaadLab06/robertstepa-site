<?php
/**
 * Pied de page du thème.
 *
 * @package robert-stepa
 */
?></main>

<footer class="site-footer" data-screen-label="12 Footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <span class="brand-name">Robert Stepa</span>
        <p class="footer-pitch">Votre relais de confiance entre la France et la Pologne.</p>
        <div class="footer-social">
          <a href="https://www.linkedin.com/in/robert-stepa" target="_blank" rel="noopener" aria-label="LinkedIn"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.36V9h3.41v1.56h.05c.47-.9 1.63-1.85 3.36-1.85 3.6 0 4.27 2.37 4.27 5.46ZM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12ZM7.12 20.45H3.55V9h3.57ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"></path></svg></a>
          <a href="https://www.youtube.com/@robertstepa" target="_blank" rel="noopener" aria-label="YouTube"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"></path><path d="m10 15 5-3-5-3z"></path></svg></a>
          <a href="https://www.instagram.com/robertstepa" target="_blank" rel="noopener" aria-label="Instagram"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg></a>
          <a href="https://www.facebook.com/robertstepa" target="_blank" rel="noopener" aria-label="Facebook"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
        </div>
      </div>
      <div class="footer-col">
        <h3>Services</h3>
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/salons-professionnels/' ) ); ?>">Salons professionnels</a></li>
          <li><a href="<?php echo esc_url( home_url( '/visites-usines/' ) ); ?>">Visites d'usines</a></li>
          <li><a href="<?php echo esc_url( home_url( '/recherche-partenaires/' ) ); ?>">Recherche de partenaires</a></li>
          <li><a href="<?php echo esc_url( home_url( '/transport-logistique/' ) ); ?>">Transport et logistique</a></li>
          <li><a href="<?php echo esc_url( home_url( '/transactions-franco-polonaises/' ) ); ?>">Transactions</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h3>Contact</h3>
        <ul>
          <li><a href="tel:+33652662216">+33 6 52 66 22 16</a></li>
          <li><a href="mailto:info@robertstepa.fr">info@robertstepa.fr</a></li>
          <li>FR · PL</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 Robert Stepa</span>
      <a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>">Mentions légales</a>
      <a href="<?php echo esc_url( home_url( '/politique-confidentialite/' ) ); ?>">Politique de confidentialité</a>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
