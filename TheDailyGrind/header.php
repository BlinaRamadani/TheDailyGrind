<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body  <?php body_class(); ?>>
<header class="dg-navbar">
  <div class="dg-nav-container">
    <a class="dg-nav-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      TheDailyGrind
    </a>
    <?php if ( get_bloginfo('description') ) : ?>
      <p class="dg-nav-tagline"><?php bloginfo('description'); ?></p>
    <?php endif; ?>
    <nav class="dg-nav-menu">
      <?php
      wp_nav_menu( array(
          'theme_location' => 'primary',
          'menu_class' => 'dg-nav-list'
      ) );
      ?>
    </nav>
  </div>
</header>