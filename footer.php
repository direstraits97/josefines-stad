<footer>
      <div>
        <h2>Viktig information om webbplatsen</h2>
        <nav id="navsecondary">
          <?php wp_nav_menu(["theme_location" => "secondary-menu"]); ?>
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
          <?php if ( is_active_sidebar( 'sidfot-widget' ) ) : ?>
    <aside>
        <?php dynamic_sidebar( 'sidfot-widget' ); ?>
    </aside>
<?php endif; ?>
        </p>
      </div>
    </footer>
    <script src="<?php echo get_template_directory_uri(); ?>/js/main.js" defer></script>
    <style>
      #background {
        background-image: url("<?php echo get_template_directory_uri(); ?>/media/lilac.png");
        background-image: url("<?php echo get_template_directory_uri(); ?>/media/lilac.avif");
      }
    </style>
    <div id="background"></div>
    <?php wp_footer(); ?>
  </body>
</html>