<?php get_header(); ?>
<main>
      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section id="aboutservice">
        <h2>Våra tjänster</h2>
        <div id="picturetextflex">
          <div class="picturecontainerm">
              <img src="<?php echo get_template_directory_uri() ?>/media/cleaningmirror.jpg" alt="Kvinna putsar spegel.">
          </div>
          <article>
            <h3>Vi gör din vardag lite renare</h3>
            <p>
              Ett rent och välstädat hem skapar både trivsel och lugn. Oavsett
              om du behöver regelbunden hjälp med städningen, en ordentlig
              storstädning eller en skinande ren bostad inför flytten finns vi
              här för att hjälpa dig.
            </p>
            <p>
              Vi erbjuder flexibla städtjänster som anpassas efter dina behov
              och önskemål. Med noggrannhet, omtanke och känsla för detaljer ser
              vi till att du kan lägga tiden på det som är viktigast för dig.
            </p>
          </article>
        </div>
      </section>
      <section id="offeredservices">
        <h2>Våra städtjänster</h2>
        <?php query_posts("category_name=tjanster&posts_per_page=-1"); /* Hämtar poster om tjänster från företaget. */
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