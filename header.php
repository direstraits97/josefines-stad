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
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/styles.css"> <!-- Hämtar sökvägen till relevant fil. -->
    <title>Josefine's Städ AB</title>
    <?php wp_head(); ?>
    <style>
      #background {
        background-image: url("<?php echo get_template_directory_uri(); ?>/media/lilac.png"); /* För att hämta bakgrundsbild. */
        background-image: url("<?php echo get_template_directory_uri(); ?>/media/lilac.avif");
      }
    </style>
  </head>
  <body>
    <header>
      <div id="logoandtitle">
        <img src="<?php echo get_template_directory_uri(); ?>/media/logo.svg" id="logo" alt="">
        <h1 id="bigscreentitle">Josefine's Städ AB</h1>
      </div>
      <button
        id="menuopen"
        aria-label="Öppna meny"
        aria-expanded="false"
        aria-controls="navmain"
      >
        <img src="<?php echo get_template_directory_uri(); ?>/media/open.svg" alt="">
      </button>
      <nav id="navmain">
        <button id="menuclose" aria-label="Stäng meny" class="hamburger">
              <img src="<?php echo get_template_directory_uri(); ?>/media/close.svg" alt="">
            </button>
        <?php wp_nav_menu(["theme_location" => "main-menu"]); ?> <!-- Hämtar registerade meny-alternativ från wp-admin som hamnat i huvudmenyn. -->
      </nav>
    </header>