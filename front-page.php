<?php get_header(); ?>
    <main>
      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section id="news">
        <h2>Nyheter</h2>
<?php 
query_posts("category_name=nyheter&posts_per_page=-1"); /* Efterfrågar alla poster under nyheter. */
if(have_posts()) {
  while(have_posts()) {
    the_post();
    ?>
        <article>
          <div class="picturecontainer">
              <?php
              if(has_post_thumbnail()) { /* Om det finns tillhörande bild. */
                the_post_thumbnail();
              }
              ?>
          </div>
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3> <!-- Länkar till ensamstående undersida för hela nyheten. -->
          <?php the_excerpt(); ?> <!--Sammanfattning om nyhet-->
          <p><b>Publicerad: <?php echo get_the_date(); ?></b></p> <!-- Datum för publicering. -->
          <p><a href="<?php the_permalink(); ?>">Läs mer</a></p>
        </article>
        <?php
       }
    }
  ?>
      </section>
    </main>
<?php get_footer(); ?>
