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
    <div class="preloader__inner">
        <div class="preloader__logo">
            <span class="preloader__icon">
                <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <rect width="40" height="40" rx="10" fill="var(--clr-primary)"/>
                    <path d="M12 20L18 26L28 14" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </div>
        <div class="preloader__bar">
            <div class="preloader__bar-fill"></div>
        </div>
    </div>
</div>

<!-- Site Header -->
<header class="site-header" id="siteHeader">
    <div class="container">
        <nav class="nav">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav__logo" aria-label="<?php bloginfo( 'name' ); ?>">
                <span class="nav__logo-icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <rect width="32" height="32" rx="8" fill="var(--clr-primary)"/>
                        <path d="M10 16L14 20L22 12" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="nav__logo-text">VehicleReport<span class="nav__logo-accent">.uk</span></span>
            </a>

            <ul class="nav__links" id="navLinks">
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav__link">Home</a></li>
                <li><a href="#how-it-works" class="nav__link">How It Works</a></li>
                <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="nav__link">About Us</a></li>
                <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="nav__link">Contact</a></li>
            </ul>

            <div class="nav__actions">
                <?php if ( is_user_logged_in() ) : ?>
                    <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="nav__link nav__link--auth">Logout</a>
                    <a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>" class="nav__link nav__link--auth">My Account</a>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/login' ) ); ?>" class="nav__link nav__link--auth">Log In</a>
                <?php endif; ?>
                <a href="#hero" class="btn btn--primary btn--sm nav__cta">Get Vehicle Report</a>
            </div>

            <button class="nav__toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
                <span class="nav__toggle-line"></span>
                <span class="nav__toggle-line"></span>
                <span class="nav__toggle-line"></span>
            </button>
        </nav>
    </div>
</header>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu__inner">
        <ul class="mobile-menu__links">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-menu__link">Home</a></li>
            <li><a href="#how-it-works" class="mobile-menu__link">How It Works</a></li>
            <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="mobile-menu__link">About Us</a></li>
            <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="mobile-menu__link">Contact</a></li>
        </ul>
        <div class="mobile-menu__actions">
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>" class="btn btn--primary btn--full">My Account</a>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/login' ) ); ?>" class="btn btn--outline btn--full">Log In</a>
                <a href="<?php echo esc_url( home_url( '/signup' ) ); ?>" class="btn btn--primary btn--full">Sign Up</a>
            <?php endif; ?>
            <a href="#hero" class="btn btn--primary btn--full mobile-menu__cta">Get Vehicle Report</a>
        </div>
    </div>
</div>

<main class="site-main">
