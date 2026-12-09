<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

   <?php
$halaman_pendaftaran = get_page_by_path( 'pendaftaran' );
$tautan_pencarian = home_url( '/' ) . '#cari-pelatihan';
?>

<header class="site-header">
    <a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <img
            class="site-header__logo"
            src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-white.png' ) ); ?>"
            alt="Fresh Consultant"
            width="256"
            height="132"
        >
    </a>

    <nav class="site-header__nav" aria-label="Navigasi utama">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
        <a href="<?php echo esc_url( $tautan_pencarian ); ?>">Pelatihan</a>
    </nav>

    <div class="site-header__actions">
        <a class="site-header__search" href="<?php echo esc_url( $tautan_pencarian ); ?>">
            <img
                src="<?php echo esc_url( get_theme_file_uri( 'assets/icons/search.svg' ) ); ?>"
                alt="Cari pelatihan"
                width="18"
                height="18"
            >
        </a>

        <?php if ( $halaman_pendaftaran && 'publish' === $halaman_pendaftaran->post_status ) : ?>
            <a class="site-header__cta" href="<?php echo esc_url( get_permalink( $halaman_pendaftaran ) ); ?>">
                Daftar Pelatihan
            </a>
        <?php endif; ?>
    </div>
</header>