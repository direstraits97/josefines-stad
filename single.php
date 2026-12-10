<!-- Fil för besökt nyhet. -->
<?php get_header(); ?>
<main>
      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section id="fallback">
        <?php
          if (have_posts()) {
          while (have_posts()) {
          the_post();
          ?>
          <div class="picturecontainer">
              <?php
              if(has_post_thumbnail()) {
                the_post_thumbnail();
              }
              ?>
          </div>
          <h2><?php the_title(); ?></h2>
          <?php the_content(); ?>
          <p><b>Publicerad: <?php echo get_the_date(); ?></b></p>
          <p><a href="<?php echo wp_get_referer(); ?>"><img src="<?php echo get_template_directory_uri() ?>/media/back.svg" alt="">Tillbaka</a></p> <!-- Tillbaka-knapp till tidigare besökt sida. -->
        <?php 
          }
          }
          ?>
      </section>
    </main>
<?php get_footer(); ?>