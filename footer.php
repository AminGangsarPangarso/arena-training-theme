<?php
$footer_home = home_url( '/' );
$footer_registration = get_page_by_path( 'pendaftaran' );
?>

<footer class="site-footer">
    <div class="site-footer__inner">
        <div class="site-footer__brand">
            <a href="<?php echo esc_url( $footer_home ); ?>">
                <img
                    class="site-footer__logo"
                    src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-white.png' ) ); ?>"
                    alt="Fresh Consultant"
                    width="256"
                    height="132"
                >
            </a>

            <p><strong>PT Fresh Galang Mandiri</strong></p>

            <div class="site-footer__credentials">
                <div>
                    <p>Terdaftar di</p>
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/alpk3.png' ) ); ?>"
                        alt="ALPK3 Indonesia" width="285" height="100">
                </div>

                <div>
                    <p>Tersertifikasi</p>
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/iso-9001.png' ) ); ?>"
                        alt="ISO 9001" width="101" height="100">
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/iso-45001.png' ) ); ?>"
                        alt="ISO 45001" width="101" height="100">
                </div>
            </div>
        </div>

        <nav class="site-footer__links" aria-label="Navigasi footer">
            <h2>Navigasi</h2>
            <a href="<?php echo esc_url( $footer_home ); ?>">Beranda</a>
            <a href="<?php echo esc_url( $footer_home . '#cari-pelatihan' ); ?>">Pelatihan</a>

            <?php if ( $footer_registration && 'publish' === $footer_registration->post_status ) : ?>
                <a href="<?php echo esc_url( get_permalink( $footer_registration ) ); ?>">Pendaftaran</a>
            <?php endif; ?>
        </nav>

        <p class="site-footer__copyright">
            &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> PT Fresh Galang Mandiri
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>