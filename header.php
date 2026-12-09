<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php $catalog = home_url( '/' ) . '#cari-pelatihan'; ?>
<header class="site-header<?php echo is_front_page() ? ' site-header--overlay' : ''; ?>">
    <div class="site-header__inner site-container">
        <a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <img class="site-header__logo" src="<?php echo esc_url( get_theme_file_uri( is_front_page() ? 'assets/images/logo-white.png' : 'assets/images/logo.png' ) ); ?>" alt="Fresh Consultant" width="256" height="132">
        </a>

        <?php // Di desktop isi menu tampil sebaris; di layar <= 930px menjadi panel samping yang dibuka tombol hamburger. ?>
        <div class="site-header__menu" id="site-menu">
            <nav class="site-header__nav" aria-label="Navigasi utama">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
                <?php arena_training_page_link( 'tentang-kami', 'Tentang Kami' ); ?>
                <details class="site-header__training">
                    <summary>Pelatihan <?php arena_training_icon( 'chevron-down' ); ?></summary>
                    <div class="site-header__submenu">
                        <a href="<?php echo esc_url( $catalog ); ?>">Semua Pelatihan</a>
                        <a href="<?php echo esc_url( home_url( '/' ) . '#katalog-sertifikasi' ); ?>">Sertifikasi</a>
                        <a href="<?php echo esc_url( home_url( '/' ) . '#katalog-non-sertifikasi' ); ?>">Non Sertifikasi</a>
                    </div>
                </details>
                <?php arena_training_page_link( 'artikel', 'Artikel' ); ?>
                <?php arena_training_page_link( 'aktivitas', 'Aktivitas' ); ?>
                <?php arena_training_page_link( 'kontak', 'Kontak', '#kontak' ); ?>
            </nav>
            <a class="training-button site-header__cta" href="#kontak">Hubungi Kami</a>
        </div>

        <a class="site-header__search" href="<?php echo esc_url( $catalog ); ?>" aria-label="Cari pelatihan"><?php arena_training_icon( 'search' ); ?></a>

        <button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="site-menu" aria-label="Buka menu">
            <span class="site-header__toggle-icon site-header__toggle-icon--open"><?php arena_training_icon( 'menu' ); ?></span>
            <span class="site-header__toggle-icon site-header__toggle-icon--close"><?php arena_training_icon( 'x' ); ?></span>
        </button>
        <div class="site-header__backdrop"></div>
    </div>
</header>