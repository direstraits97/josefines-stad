<footer>
      <div>
        <h2>Viktig information om webbplatsen</h2>
        <nav id="navsecondary">
          <?php wp_nav_menu(["theme_location" => "secondary-menu"]); ?> <!-- Hämtar sidfotsmeny -->
        </nav>
      </div>
      <div>
        <h2>Kontakta oss:</h2>
        <p>
          Tel:
          <a href="tel:#">073-123 45 67</a>
        </p>
        <p>
          Epost:
          <a href="mailto:#">josefinesstad@gmail.com</a>
        </p>
          <?php if ( is_active_sidebar( 'sidfot-widget' ) ) : ?> <!-- Kollar om widget är aktiv -->
    <aside>
        <?php dynamic_sidebar( 'sidfot-widget' ); ?> <!-- Plats för widget -->
    </aside>
<?php endif; ?>
      </div>
    </footer>
    <script src="<?php echo get_template_directory_uri(); ?>/js/main.js" defer></script>
    <div id="background"></div>
    <?php wp_footer(); ?>
  </body>
</html>