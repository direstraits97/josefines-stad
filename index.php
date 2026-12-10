<!-- Fallback-fil när WP inte hittar någon fil som passar. -->
<?php get_header(); ?>
<main>
      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section id="fallback">
        <?php
          if (have_posts()) {
          while (have_posts()) {
          the_post();
          ?>
          <h2><?php the_title(); ?></h2>
          <?php the_content(); ?>
        <?php 
          }
          }
          ?>
      </section>
    </main>
<?php get_footer(); ?>