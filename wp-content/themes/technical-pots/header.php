<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="University of Aberdeen Mumbai Campus - 500+ years of academic excellence launching in India. Explore Undergraduate and Postgraduate programmes.">
  <title><?php wp_title('|', true, 'right'); bloginfo('name'); ?></title>

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <?php $header = get_field('header', 'option'); ?>

  <!-- ==========================================================================
       1. Top Header & Navigation
       ========================================================================== -->
  <header class="top-header">
    <div class="container">
      <nav class="navbar navbar-expand-lg navbar-dark p-0">
        <!-- University Logo -->
        <a class="navbar-brand me-auto" href="<?php echo esc_url(home_url('/')); ?>">
          <img src="<?php echo $header['header_logo']['url']; ?>" alt="University of Aberdeen Logo" width="220" height="48">
        </a>

        <!-- Mobile Toggler -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Menu & Actions -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarContent">

    <?php
    wp_nav_menu(array(
        'theme_location' => 'main_menu',
        'container'      => false,
        'menu_class'     => 'navbar-nav align-items-lg-center me-lg-4 mb-3 mb-lg-0',
        'fallback_cb'    => false,
        'depth'          => 2,
        'walker'         => new Bootstrap_NavWalker(), // Remove this line if not using a Bootstrap walker.
    ));
    ?>

    <div class="d-flex align-items-center gap-3">
        <a href=" <?php echo $header['header_button']['url']; ?>" class="btn btn-yellow">
            <?php echo $header['header_button']['title']; ?>
        </a>
    </div>

</div>
      </nav>
    </div>
     <div class="sub-header" >
    <a href="#" >University of Aberdeen UK</a>
  </div>
  </header>


 

