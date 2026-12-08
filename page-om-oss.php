<?php get_header(); ?>
<main>
  

      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section class="about">
        <h2>Om företaget</h2>
        <?php query_posts("category_name=omforetaget&posts_per_page=-1"); 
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
        <article>
          <div class="picturecontainer">
            <picture>
              <source srcset="/media/vd.avif" type="image/avif">
              <img src="/media/vd.jpg" alt="Ägaren som städar.">
            </picture>
          </div>
          <div class="aboutheadingandp">
            <h3>Josefine Backlund - Verkställande direktör och ägare</h3>
            <p>
              Bakom Josefine's Städ AB står Josefine, som med drivkraft,
              engagemang och en passion för service grundade företaget med en
              vision om att erbjuda personlig städservice av hög kvalitet. Med
              kunden i fokus och noggrannhet i varje detalj vill hon skapa rena,
              trivsamma miljöer och bygga långvariga kundrelationer. För
              Josefine handlar städning inte bara om rena ytor – utan också om
              trygghet, kvalitet och omtanke.
            </p>
          </div>
        </article>
      </section>
      <section>
        <h2>Kontakta oss</h2>
        <div id="form">
          <form>
            <p>
              Vill du ha en offert med rådgivning från oss? Eller vill du kanske
              bli en medarbetare? Fyll i kontaktformuläret så återkommer vi med
              svar inom tre arbetsdagar.
            </p>
            <label for="fullname">Namn:</label>
            <input type="text" id="fullname" name="fullname">
            <br>
            <label for="contactinfo1">E-post:</label>
            <input type="email" id="contactinfo1" name="contactinfo1">
            <br>
            <label for="contactinfo2">Telefon:</label>
            <input type="tel" id="contactinfo2" name="contactinfo2">
            <br>
            <label for="subject">Ärendetyp:</label>
            <select id="subject" name="subject">
              <option value="application">Jobbansökan</option>
              <option value="suggestion">
                Offert på flyttstäd/företagsstäd
              </option>
              <option value="other">Övrigt</option>
            </select>
            <br>
            <label for="message">Meddelande:</label>
            <textarea id="message" name="message"></textarea>
            <br>
            <input type="submit" value="Skicka" class="primarybutton">
          </form>
        </div>
      </section>
    </main>
<?php get_footer(); ?>