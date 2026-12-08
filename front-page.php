<!doctype html>
<html lang="sv">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
      href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Sniglet:wght@400;800&display=swap"
      rel="stylesheet">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri() ?>/css/styles.css">
    <title>Josefine's städ AB | Hem</title>
    <?php wp_head(); ?>
  </head>
  <body>
    <header>
      <div id="logoandtitle">
        <img src="<?php echo get_template_directory_uri() ?>/media/logo.svg" id="logo" alt="">
        <h1 id="bigscreentitle">Josefine's Städ AB</h1>
      </div>
      <button
        id="menuopen"
        aria-label="Öppna meny"
        aria-expanded="false"
        aria-controls="navmain"
      >
        <img src="<?php echo get_template_directory_uri() ?>/media/open.svg" alt="">
      </button>
      <nav id="navmain">
        <ul>
          <li class="hamburger">
            <button id="menuclose" aria-label="Stäng meny">
              <img src="<?php echo get_template_directory_uri() ?>/media/close.svg" alt="">
            </button>
          </li>
          <li><a href="index.html">Hem</a></li>
          <li><a href="service.html">Tjänster</a></li>
          <li><a href="about.html">Om oss</a></li>
        </ul>
      </nav>
    </header>
    <main>
      <h1 id="mobiletitle">Josefine's Städ AB</h1>
      <section id="news">
        <h2>Nyheter</h2>
        <article>
          <div class="picturecontainer">
            <picture>
              <source srcset="<?php echo get_template_directory_uri() ?>/media/cleaner.avif" type="image/avif">
              <img
                src="<?php echo get_template_directory_uri() ?>/media/cleaner.jpg"
                alt="Städare med dammvippa framför en spegel.">
            </picture>
          </div>
          <h3>Nu finns det nya städtillfällen för hemstäd!</h3>
          <p>
            Är du trött på att försöka få vardagen att gå ihop? Vi kan hjälpa
            till med avlastning! Just nu har vi fått några öppningar i schemat
            och kan erbjuda dig regelbunden städning med det där lilla extra.
            Välj mellan en gång i månaden eller varannan vecka. Tveka inte att
            höra av dig, passa på medan tiderna finns! Vi är tillgängliga via
            telefon på nummer
            <a href="tel:#">073-123 45 67</a>
            alla vardagar mellan 08-17, och du kan även vända dig till vår
            epost:
            <a href="mailto:#">josefinesstad@gmail.com</a>
            . Vi ser fram emot att underlätta din vardag!
          </p>
        </article>
        <article>
          <div class="picturecontainer">
            <picture>
              <source srcset="<?php echo get_template_directory_uri() ?>/media/cleaners.avif" type="image/avif">
              <img
                src="<?php echo get_template_directory_uri() ?>/media/cleaners.jpg"
                alt="Tre lokalvårdare som städar ett kök.">
            </picture>
          </div>
          <h3>Vi uttökar personalstyrkan!</h3>
          <p>
            Det har gått snabbt här inom företaget! Förra året startade jag
            detta företag på egen hand, och nu är vi plötsligt fyra stycken. Vi
            är alla så tacksamma för våra fina kunder, vars dagar vi kan få att
            gå ihop på ett enklare sätt medan de kan spendera mer tid på det
            viktiga i livet. Några av er kunder kanske redan har hunnit träffa
            personen i fråga, men vi välkomnar nu Emelie till gänget! Mer
            information om Emelie kommer dyka upp under "Om oss" tillsammans med
            resten av personalen. Varmt välkommen!
          </p>
        </article>
      </section>
    </main>
    <footer>
      <div>
        <h2>Viktig information om webbplatsen</h2>
        <p><a href="integrity.html">Integritetspolicy</a></p>
        <p><a href="ai.html">AI som hjälpmedel</a></p>
      </div>
      <div>
        <h2>Kontakta oss:</h2>
        <p>
          Tel:
          <a href="tel:#">073-123 45 67</a>
        </p>
        <p>
          Epost:
          <a href="mailto:#">josefinesstad@gmail.com</a>
        </p>
      </div>
    </footer>
    <script src="<?php echo get_template_directory_uri() ?>/js/main.js" defer></script>
    <div id="background"></div>
    <?php wp_footer(); ?>
  </body>
</html>
