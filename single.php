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
                the_post_thumbnail("large");
              }
              ?>
          </div>
          <h2><?php the_title(); ?></h2>
          <?php the_content(); ?>
          <p><b>Publicerad: <?php echo get_the_date(); ?></b></p>
          <p><a href="<?php echo home_url(); ?>"><img src="<?php echo get_template_directory_uri() ?>/media/back.svg" alt="">Tillbaka till startsidan</a></p>
        <?php 
          }
          }
          ?>
      </section>
    </main>
<?php get_footer(); ?>