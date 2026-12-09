<?php
get_header();

$kata_kunci   = '';
$filter_jenis = '';

$jenis_pelatihan = [
    'sertifikasi'     => 'Sertifikasi',
    'non-sertifikasi' => 'Non Sertifikasi',
];

if ( isset( $_GET['cari_pelatihan'] ) && is_string( $_GET['cari_pelatihan'] ) ) {
    $kata_kunci = sanitize_text_field( wp_unslash( $_GET['cari_pelatihan'] ) );
}

if ( isset( $_GET['filter_jenis'] ) && is_string( $_GET['filter_jenis'] ) ) {
    $pilihan = sanitize_key( wp_unslash( $_GET['filter_jenis'] ) );

    if ( isset( $jenis_pelatihan[ $pilihan ] ) ) {
        $filter_jenis = $pilihan;
    }
}
?>

<section class="catalog-hero" aria-labelledby="catalog-hero-title">
    <div class="catalog-hero__inner">
        <p>Program Pelatihan</p>
        <h1 id="catalog-hero-title">
            Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional
        </h1>
    </div>
</section>

<main class="training-catalog">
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

            <select name="filter_jenis" aria-label="Jenis pelatihan">
                <option value="">Semua jenis</option>

                <?php foreach ( $jenis_pelatihan as $slug => $label ) : ?>
                    <option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $filter_jenis, $slug ); ?>>
                        <?php echo esc_html( $label ); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Cari</button>

            <?php if ( '' !== $kata_kunci || '' !== $filter_jenis ) : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <?php
    foreach ( $jenis_pelatihan as $slug => $label ) :
        if ( '' !== $filter_jenis && $slug !== $filter_jenis ) {
            continue;
        }

        $parameter_halaman = 'halaman_' . str_replace( '-', '_', $slug );
        $nomor_halaman     = 1;

        if ( isset( $_GET[ $parameter_halaman ] ) && is_string( $_GET[ $parameter_halaman ] ) ) {
            $nomor_halaman = max( 1, (int) $_GET[ $parameter_halaman ] );
        }

        $pelatihan = new WP_Query( [
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'posts_per_page' => 12,
            'paged'          => $nomor_halaman,
            's'              => $kata_kunci,
            'tax_query'      => [
                [
                    'taxonomy' => 'jenis_pelatihan',
                    'field'    => 'slug',
                    'terms'    => $slug,
                ],
            ],
        ] );
        ?>

        <section id="<?php echo esc_attr( 'katalog-' . $slug ); ?>">
            <h2><?php echo esc_html( $label ); ?></h2>

            <?php if ( $pelatihan->have_posts() ) : ?>
                <div class="training-grid">
                    <?php while ( $pelatihan->have_posts() ) : ?>
                        <?php $pelatihan->the_post(); ?>

                        <article class="training-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium' ); ?>
                            <?php else : ?>
                                <img
                                    src="<?php echo esc_url( get_theme_file_uri( 'assets/images/training-thumb.jpg' ) ); ?>"
                                    alt=""
                                    width="72"
                                    height="72"
                                    loading="lazy"
                                >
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

                <?php if ( $pelatihan->max_num_pages > 1 ) : ?>
                    <nav class="catalog-pagination"
                        aria-label="<?php echo esc_attr( 'Halaman ' . $label ); ?>">

                        <?php if ( $nomor_halaman > 1 ) : ?>
                            <a href="<?php echo esc_url(
                                add_query_arg( $parameter_halaman, $nomor_halaman - 1 ) . '#katalog-' . $slug
                            ); ?>">Sebelumnya</a>
                        <?php endif; ?>

                        <span aria-current="page">
                            <?php echo esc_html( $nomor_halaman . ' / ' . $pelatihan->max_num_pages ); ?>
                        </span>

                        <?php if ( $nomor_halaman < $pelatihan->max_num_pages ) : ?>
                            <a href="<?php echo esc_url(
                                add_query_arg( $parameter_halaman, $nomor_halaman + 1 ) . '#katalog-' . $slug
                            ); ?>">Berikutnya</a>
                        <?php endif; ?>

                    </nav>
                <?php endif; ?>

            <?php else : ?>
                <p>Tidak ada pelatihan yang ditemukan di halaman ini.</p>

                <?php if ( $nomor_halaman > 1 ) : ?>
                    <a href="<?php echo esc_url(
                        remove_query_arg( $parameter_halaman ) . '#katalog-' . $slug
                    ); ?>">Kembali ke halaman pertama</a>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <?php wp_reset_postdata(); ?>
    <?php endforeach; ?>
</main>

<?php get_footer(); ?>