<?php get_header(); ?>
<main>
      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <h2>AI som hjälpmedel</h2>
      <section id="fallback">
        <?php query_posts("category_name=ai&posts_per_page=-1"); /* Hämtar relevant post. */
          if (have_posts()) {
          while (have_posts()) {
          the_post();
          ?>
          <h3><?php the_title(); ?></h3>
          <?php the_content(); ?>
        <?php 
          }
          }
          ?>
      </section>
    </main>
<?php get_footer(); ?>