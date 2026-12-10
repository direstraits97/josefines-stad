<?php get_header(); ?>
<main>
      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section id="integrity">
        <?php query_posts("category_name=integritetspolicy-titel&posts_per_page=-1"); /* Hämtar titel och datum för senast uppdaterad integritetspolicy. */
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

          <?php query_posts("category_name=integritetspolicy&posts_per_page=-1"); /* Hämtar alla poster som integritetspolicyn består av. */
          if (have_posts()) {
          while (have_posts()) {
          the_post();
          ?>
        <article>
          <h3><?php the_title(); ?></h3>
          <?php the_content(); ?>
        </article>
        <?php 
          }
          }
          ?>
      </section>
    </main>
    <?php get_footer(); ?>