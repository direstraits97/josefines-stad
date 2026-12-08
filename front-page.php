<?php get_header(); ?>
    <main>
      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section id="news">
        <h2>Nyheter</h2>

<?php 
query_posts("category_name=nyheter&posts_per_page=2");
if(have_posts()) {
  while(have_posts()) {
    the_post();
    ?>
        <article>
          <div class="picturecontainer">
              <?php
              if(has_post_thumbnail()) {
                the_post_thumbnail("large");
              }
              ?>
          </div>
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><h3>
          <?php the_excerpt(); ?>
          <p>Publicerad: <?php echo get_the_date(); ?></p>
          <a href="<?php the_permalink(); ?>">Läs mer</a>
        </article>
        <?php
       }
    }
  ?>
      </section>
    </main>
<?php get_footer(); ?>
