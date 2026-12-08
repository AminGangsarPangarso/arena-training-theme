<?php get_header(); ?>

<main>
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>

        <article>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
            <?php $halaman_pendaftaran = get_page_by_path( 'pendaftaran' ); ?>

<?php if ( $halaman_pendaftaran && 'publish' === $halaman_pendaftaran->post_status ) : ?>
    <a href="<?php echo esc_url( add_query_arg(
        'training_id',
        get_the_ID(),
        get_permalink( $halaman_pendaftaran )
    ) ); ?>">
        Daftar Pelatihan
    </a>
<?php endif; ?>
        </article>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>