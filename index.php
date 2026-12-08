<?php get_header(); ?>

<main>
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : ?>
            <?php the_post(); ?>

            <article>
                <h2>
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <h1>Halaman tidak ditemukan</h1>
        <p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke katalog</a></p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>