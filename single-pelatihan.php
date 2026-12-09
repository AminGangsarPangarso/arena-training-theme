<?php get_header(); ?>

<main class="training-catalog training-detail">
    <?php while ( have_posts() ) : ?>
        <?php
        the_post();

        $halaman_pendaftaran = get_page_by_path( 'pendaftaran' );
        $jenis_pelatihan     = get_the_term_list( get_the_ID(), 'jenis_pelatihan', '', ', ' );
        ?>

        <article>
            <div class="training-detail__hero">
                <div>
                    <?php if ( $jenis_pelatihan && ! is_wp_error( $jenis_pelatihan ) ) : ?>
                        <p class="training-detail__type">
                            <?php echo esc_html( wp_strip_all_tags( $jenis_pelatihan ) ); ?>
                        </p>
                    <?php endif; ?>

                    <h1><?php the_title(); ?></h1>
                </div>

              <?php if ( has_post_thumbnail() ) : ?>
    <?php the_post_thumbnail( 'large', [ 'class' => 'training-detail__image' ] ); ?>
<?php else : ?>
    <img
        class="training-detail__image"
        src="<?php echo esc_url( get_theme_file_uri( 'assets/images/training-photo.jpg' ) ); ?>"
        alt=""
        width="853"
        height="618"
    >
<?php endif; ?>
            </div>

            <div class="training-detail__layout">
                <section>
                    <h2>Tentang Pelatihan</h2>
                    <?php the_content(); ?>
                </section>

                <?php if ( $halaman_pendaftaran && 'publish' === $halaman_pendaftaran->post_status ) : ?>
                    <aside class="training-detail__registration">
                        <h2>Pendaftaran Pelatihan</h2>
                       <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <input type="hidden" name="page_id"
        value="<?php echo esc_attr( $halaman_pendaftaran->ID ); ?>">
    <input type="hidden" name="training_id"
        value="<?php echo esc_attr( get_the_ID() ); ?>">

    <label for="detail-participant-count">Jumlah Peserta</label>
    <input type="number" id="detail-participant-count"
        name="jumlah_peserta" min="1" step="1" placeholder="Contoh: 10" required>

    <button type="submit">Lanjutkan Pendaftaran</button>
</form>
                    </aside>
                <?php endif; ?>
            </div>
        </article>

        <?php
$rekomendasi = get_posts( [
    'post_type'      => 'pelatihan',
    'post_status'    => 'publish',
    'posts_per_page' => 3,
    'exclude'        => [ get_the_ID() ],
] );
?>

<?php if ( $rekomendasi ) : ?>
    <section class="training-recommendations" aria-labelledby="recommendation-title">
        <h2 id="recommendation-title">Pelatihan yang Mungkin Anda Butuhkan</h2>

        <div class="training-grid">
            <?php foreach ( $rekomendasi as $item ) : ?>
                <article class="training-card">
                    <?php if ( has_post_thumbnail( $item ) ) : ?>
                        <?php echo get_the_post_thumbnail( $item, 'medium' ); ?>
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
                            <a href="<?php echo esc_url( get_permalink( $item ) ); ?>">
                                <?php echo esc_html( get_the_title( $item ) ); ?>
                            </a>
                        </h3>
                        <p><?php echo esc_html( wp_trim_words( get_the_excerpt( $item ), 16 ) ); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>