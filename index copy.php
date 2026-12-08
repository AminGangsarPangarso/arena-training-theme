<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <main>
        <h1>Arena Training</h1>
        <p>Tema WordPress berhasil diaktifkan.</p>
    </main>


    <p>
    <?php
    if ( is_404() ) {
        echo 'DEBUG: URL tidak menemukan data.';
    } elseif ( is_singular( 'pelatihan' ) ) {
        echo 'DEBUG: Data pelatihan ditemukan, tetapi masih memakai index.php.';
    } else {
        echo 'DEBUG: URL ini bukan halaman detail pelatihan.';
    }
    ?>
</p>

    <?php wp_footer(); ?>
</body>
</html>