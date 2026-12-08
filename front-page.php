<?php get_header(); ?>

<section class="catalog-hero" aria-labelledby="catalog-hero-title">
    <div class="catalog-hero__inner">
        <p>Program Pelatihan</p>
        <h1 id="catalog-hero-title">
            Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional
        </h1>
    </div>
</section>

<main class="training-catalog">

    <?php   
$kata_kunci = '';

if ( isset( $_GET['cari_pelatihan'] ) && is_string( $_GET['cari_pelatihan'] ) ) {
    $kata_kunci = sanitize_text_field( wp_unslash( $_GET['cari_pelatihan'] ) );
}
?>

<form class="catalog-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label for="cari-pelatihan">Cari pelatihan</label>

    <div class="catalog-search__controls">
        <input
            type="search"
            id="cari-pelatihan"
            name="cari_pelatihan"
            placeholder="Contoh: ketinggian"
            value="<?php echo esc_attr( $kata_kunci ); ?>"
        >
        <button type="submit">Cari</button>

        <?php if ( '' !== $kata_kunci ) : ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Reset</a>
        <?php endif; ?>
    </div>
</form>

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
            's' => $kata_kunci,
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

<?php get_footer(); ?>