<?php
$id = $args['training_id'];
$method = get_post_meta( $id, 'metode', true );
$date = get_post_meta( $id, 'tanggal', true );
$details = implode( ' | ', array_filter( [ get_post_meta( $id, 'kategori', true ), get_post_meta( $id, 'lokasi', true ) ] ) );
?>
<article class="training-card">
    <div class="training-card__media">
        <?php if ( has_post_thumbnail( $id ) ) : ?>
            <?php echo get_the_post_thumbnail( $id, 'medium', [ 'loading' => 'lazy' ] ); ?>
        <?php else : ?>
            <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/training-thumb.jpg' ) ); ?>" alt="" width="400" height="400" loading="lazy">
        <?php endif; ?>
        <?php if ( $method ) : ?><span class="training-card__badge"><?php echo esc_html( $method ); ?></span><?php endif; ?>
    </div>
    <div class="training-card__body">
        <h3><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
        <?php if ( $details ) : ?><p><?php echo esc_html( $details ); ?></p><?php endif; ?>
        <?php if ( $date ) : ?><p class="training-card__date"><?php arena_training_icon( 'calendar' ); ?> <?php echo esc_html( $date ); ?></p><?php endif; ?>
        <?php if ( ! $details && ! $date ) : ?><p><?php echo esc_html( wp_trim_words( get_the_excerpt( $id ), 16 ) ); ?></p><?php endif; ?>
    </div>
</article>
