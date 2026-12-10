<?php
/*
Template Name: Undersida med nyheter-sidebar
*/
?>

<?php get_header(); ?>
<main id="sidebarlayout">
  <?php
          if (have_posts()) {
          while (have_posts()) {
          the_post();
          ?>

      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section id="pagecontentwithsidebar"> <!-- Det som själva sidan har som innehåll. -->
        <h2><?php the_title(); ?></h2>
        <?php the_content(); ?>
      </section>
      <section id="sidebar"> <!-- Sidebar som hämtar nyheter. -->
        <h2>Nyheter</h2>
        <?php
        $news = new WP_Query([ /* Efterfrågar en ny query (tre senaste nyheter) i en pågående loop. */
          "category_name" => "nyheter",
          "posts_per_page" => 3
        ]);
        
        if($news->have_posts()) { /* Vanlig loop som fokuserar på queryn skapad ovan. */
          while ($news->have_posts()) {
            $news->the_post();

          ?>
        <article>
         <div class="picturecontainers">
          <?php
              if(has_post_thumbnail()) {
                the_post_thumbnail();
              }
              ?>    
         </div>
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <?php the_excerpt(); ?>
        <a href="<?php the_permalink(); ?>">Läs mer</a>
        </article>
                <?php 
          }
          }
        ?>
      </section>
              <?php 
          }
          }
          ?>
    </main>
<?php get_footer(); ?>