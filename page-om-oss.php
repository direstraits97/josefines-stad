<?php get_header(); ?>
<main>
      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section class="about">
        <h2>Om företaget</h2>
        <?php query_posts("category_name=omforetaget&posts_per_page=-1"); /* Poster om företaget. */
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
      <section class="about">
        <h2>Våra anställda</h2>
        <?php query_posts("category_name=anstallda&posts_per_page=-1"); /* Poster om anställda. */
        if (have_posts()) {
          while (have_posts()) {
          the_post();
          ?> 
        <article>
          <div class="picturecontainer">
              <?php
              if(has_post_thumbnail()) {
                the_post_thumbnail();
              }
              ?>
          </div>
          <div class="aboutheadingandp">
            <h3><?php the_title(); ?></h3>
            <?php the_content(); ?>
          </div>
        </article>
        <?php
          }
        }
        ?>
      </section>
      <section>
        <h2>Kontakta oss</h2>
        <div id="form">
          <?php
          echo do_shortcode('[forminator_form id="110"]'); /* Shortcode som skapats med ett formulär-plugin, formulär modifierat i wp-admin. */
          ?>
        </div>
      </section>
    </main>
<?php get_footer(); ?>