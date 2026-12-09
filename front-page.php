<?php
get_header();

$types = [ 'sertifikasi' => 'Sertifikasi', 'non-sertifikasi' => 'Non Sertifikasi' ];
$keyword = arena_training_query_text( 'cari_pelatihan' );
$type = arena_training_query_text( 'filter_jenis' );
$sort = arena_training_query_text( 'urutan' );
$selects = [ 'filter_jenis' => $types, 'urutan' => [ 'terbaru' => 'Terbaru', 'judul' => 'Judul A–Z' ] ];
$meta_query = [];
foreach ( [ 'kategori', 'metode', 'lokasi' ] as $key ) {
    $options = arena_training_filter_options( $key );
    $selects[ $key ] = array_combine( $options, $options );
    $value = arena_training_query_text( $key );
    if ( '' !== $value && isset( $selects[ $key ][ $value ] ) ) {
        $meta_query[] = [ 'key' => $key, 'value' => $value ];
    }
}
?>

<main class="training-catalog">
    <section class="catalog-hero" aria-labelledby="catalog-hero-title">
        <div class="catalog-hero__inner site-container">
            <p>Program Pelatihan</p>
            <h1 id="catalog-hero-title">Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
        </div>
    </section>

    <form class="catalog-search site-container" method="get" action="<?php echo esc_url( home_url( '/' ) . '#cari-pelatihan' ); ?>">
        <div class="catalog-search__controls">
            <label class="catalog-search__field">
                <?php arena_training_icon( 'search' ); ?>
                <input type="search" id="cari-pelatihan" name="cari_pelatihan" aria-label="Cari pelatihan atau kompetensi"
                    placeholder="Cari pelatihan atau kompetensi..." value="<?php echo esc_attr( $keyword ); ?>">
            </label>
            <button class="training-button" type="submit">Cari Pelatihan</button>
        </div>
        <div class="catalog-search__filters">
            <?php foreach ( [ 'kategori' => 'Kategori', 'metode' => 'Metode', 'filter_jenis' => 'Sertifikasi', 'lokasi' => 'Lokasi', 'urutan' => 'Urutkan' ] as $key => $label ) : ?>
                <label class="catalog-filter">
                    <select name="<?php echo esc_attr( $key ); ?>" aria-label="<?php echo esc_attr( $label ); ?>" <?php disabled( empty( $selects[ $key ] ) ); ?>>
                        <option value=""><?php echo esc_html( $label ); ?></option>
                        <?php foreach ( $selects[ $key ] as $value => $text ) : ?>
                            <option value="<?php echo esc_attr( $value ); ?>" <?php selected( arena_training_query_text( $key ), (string) $value ); ?>><?php echo esc_html( $text ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php arena_training_icon( 'chevron-down' ); ?>
                </label>
            <?php endforeach; ?>
            <?php if ( $keyword || $type || $sort || $meta_query ) : ?>
                <a href="<?php echo esc_url( home_url( '/' ) . '#cari-pelatihan' ); ?>">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <?php foreach ( $types as $slug => $label ) :
        if ( isset( $types[ $type ] ) && $type !== $slug ) {
            continue;
        }

        $page_key = 'halaman_' . str_replace( '-', '_', $slug );
        $page = max( 1, (int) arena_training_query_text( $page_key ) );
        $query = new WP_Query( [
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'posts_per_page' => 12,
            'paged'          => $page,
            's'              => $keyword,
            'orderby'        => 'judul' === $sort ? [ 'title' => 'ASC', 'ID' => 'ASC' ] : [ 'date' => 'DESC', 'ID' => 'DESC' ],
            'meta_query'     => $meta_query,
            'tax_query'      => [ [ 'taxonomy' => 'jenis_pelatihan', 'field' => 'slug', 'terms' => $slug ] ],
        ] );
        $section = 'katalog-' . $slug;
        ?>
        <section class="catalog-section" id="<?php echo esc_attr( $section ); ?>">
            <div class="site-container">
                <h2><?php echo esc_html( $label ); ?></h2>
                <?php if ( $query->have_posts() ) : ?>
                    <div class="training-grid">
                        <?php while ( $query->have_posts() ) :
                            $query->the_post();
                            get_template_part( 'training-card', null, [ 'training_id' => get_the_ID() ] );
                        endwhile; ?>
                    </div>
                    <?php
                    $pagination = paginate_links( [
                        'base'         => str_replace( '999999999', '%#%', add_query_arg( $page_key, 999999999 ) ),
                        'format'       => '',
                        'current'      => $page,
                        'total'        => $query->max_num_pages,
                        'add_fragment' => '#' . $section,
                        'prev_text'    => arena_training_icon_markup( 'chevron-left' ) . '<span class="screen-reader-text">Sebelumnya</span>',
                        'next_text'    => arena_training_icon_markup( 'chevron-right' ) . '<span class="screen-reader-text">Berikutnya</span>',
                    ] );
                    if ( $pagination ) : ?>
                        <nav class="catalog-pagination" aria-label="<?php echo esc_attr( 'Halaman ' . $label ); ?>">
                            <?php echo $pagination; ?>
                        </nav>
                    <?php endif; ?>
                <?php else : ?>
                    <p>Tidak ada pelatihan yang ditemukan di halaman ini.</p>
                    <?php if ( $page > 1 ) : ?>
                        <a href="<?php echo esc_url( remove_query_arg( $page_key ) . '#' . $section ); ?>">Kembali ke halaman pertama</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endforeach; ?>
</main>

<?php get_footer(); ?>
