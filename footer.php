<footer class="site-footer" id="kontak">
    <div class="site-container site-footer__inner">
        <div class="site-footer__brand">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <img class="site-footer__logo" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-white.png' ) ); ?>" alt="Fresh Consultant" width="256" height="132">
            </a>
            <strong>PT FRESH GALANG MANDIRI</strong>
            <address>No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</address>
            <div class="site-footer__credentials">
                <div>
                    <p>Terdaftar di</p>
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/alpk3.png' ) ); ?>" alt="ALPK3 Indonesia" width="285" height="100">
                </div>
                <div>
                    <p>Tersertifikasi</p>
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/iso-9001.png' ) ); ?>" alt="ISO 9001" width="101" height="100">
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/iso-45001.png' ) ); ?>" alt="ISO 45001" width="101" height="100">
                </div>
            </div>
        </div>
        <nav class="site-footer__links" aria-label="Navigasi footer">
            <h2>Navigasi</h2>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
            <?php arena_training_page_link( 'tentang-kami', 'Tentang Kami' ); ?>
            <?php arena_training_page_link( 'kontak', 'Kontak', '#kontak' ); ?>
            <?php arena_training_page_link( 'artikel', 'Artikel' ); ?>
            <?php arena_training_page_link( 'aktivitas', 'Aktivitas' ); ?>
        </nav>
        <div class="site-footer__contact">
            <h2>Butuh bantuan?</h2>
            <a href="tel:+622744221986"><span class="site-footer__icon"><?php arena_training_icon( 'phone-call' ); ?></span><span>Kontak<br>(0274) 422-1986</span></a>
            <a href="mailto:fresh_consultant@yahoo.com"><span class="site-footer__icon"><?php arena_training_icon( 'mail' ); ?></span><span>Email<br>fresh_consultant@yahoo.com</span></a>
        </div>
        <div class="site-footer__bottom">
            <p>Copyright <?php echo esc_html( wp_date( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</p>
            <div class="site-footer__social">
                <?php foreach ( [ 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'tiktok' => 'TikTok' ] as $icon => $label ) : ?>
                    <span class="site-footer__icon" role="img" aria-label="<?php echo esc_attr( $label ); ?>"><?php arena_training_icon( $icon ); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
