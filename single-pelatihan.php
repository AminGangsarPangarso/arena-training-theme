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
                        <a href="<?php echo esc_url( add_query_arg(
                            'training_id',
                            get_the_ID(),
                            get_permalink( $halaman_pendaftaran )
                        ) ); ?>">
                            Daftar Pelatihan
                        </a>
                    </aside>
                <?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>