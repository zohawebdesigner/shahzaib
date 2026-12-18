<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Preloader -->
<div class="preloader" id="preloader">
    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/logo.webp' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="preloader-logo">
    <div class="preloader-bar-wrap">
        <div class="preloader-bar"></div>
    </div>
</div>

<!-- Site Header -->
<header class="site-header" id="siteHeader">
    <nav class="nav-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
            <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/logo.webp' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="logo-img">
        </a>

        <div class="nav-links" id="navLinks">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' class="active"' : ''; ?>>Home</a>
            <a href="<?php echo esc_url( home_url( '/#inspection' ) ); ?>">Reports</a>
            <a href="<?php echo esc_url( home_url( '/financing' ) ); ?>">Financing</a>
            <a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About</a>
            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a>
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( vehicle_get_myaccount_url() ); ?>">My Account</a>
                <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>">Log Out</a>
            <?php else : ?>
                <a href="<?php echo esc_url( vehicle_get_myaccount_url() ); ?>">Log In</a>
            <?php endif; ?>
            <a href="<?php echo esc_url( home_url( '/#home' ) ); ?>" class="nav-cta">Check a vehicle</a>
        </div>

        <button class="nav-toggle" id="navToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>
    <div class="nav-overlay" id="navOverlay"></div>
</header>

<main class="site-main">
