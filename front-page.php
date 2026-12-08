<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

 <main class="training-catalog">
    <h1>Katalog Pelatihan</h1>

    <?php
    $jenis_pelatihan = [
        'sertifikasi'     => 'Sertifikasi',
        'non-sertifikasi' => 'Non Sertifikasi',
    ];

    foreach ( $jenis_pelatihan as $slug => $label ) :
        $pelatihan = new WP_Query( [
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'posts_per_page' => 12,
            'tax_query'      => [
                [
                    'taxonomy' => 'jenis_pelatihan',
                    'field'    => 'slug',
                    'terms'    => $slug,
                ],
            ],
        ] );
        ?>
        <section>
            <h2><?php echo esc_html( $label ); ?></h2>

            <?php if ( $pelatihan->have_posts() ) : ?>
               <div class="training-grid">
    <?php while ( $pelatihan->have_posts() ) : ?>
        <?php $pelatihan->the_post(); ?>

        <article class="training-card">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium' ); ?>
            <?php endif; ?>

            <div>
                <h3>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h3>
                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16 ) ); ?></p>
            </div>
        </article>
    <?php endwhile; ?>
</div>
            <?php else : ?>
                <p>Belum ada pelatihan di kategori ini.</p>
            <?php endif; ?>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endforeach; ?>
</main>

    <?php wp_footer(); ?>
</body>
</html>