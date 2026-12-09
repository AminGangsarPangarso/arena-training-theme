<?php get_header(); ?>

<main class="training-detail">
<?php while ( have_posts() ) :
    the_post();
    $id = get_the_ID();
    $registration = get_page_by_path( 'pendaftaran' );
    $registration_url = $registration && 'publish' === $registration->post_status
        ? add_query_arg( 'training_id', $id, get_permalink( $registration ) )
        : '';
    $date = get_post_meta( $id, 'tanggal', true );
    $location = get_post_meta( $id, 'lokasi', true );
    $certificate = get_post_meta( $id, 'sertifikat', true );
    $summary = [
        'calendar-days' => $date,
        'book-open' => get_post_meta( $id, 'metode', true ),
        'map-pin' => $location,
    ];
    $sections = [
        'kurikulum' => [ 'Kurikulum', 'Modul yang Dipelajari' ],
        'persyaratan' => [ 'Persyaratan', 'Persyaratan Peserta' ],
        'fasilitas' => [ 'Fasilitas', 'Fasilitas' ],
        'training_method' => [ 'Training Method', 'Training Method' ],
    ];
    $section_items = [];
    foreach ( $sections as $key => $labels ) {
        $section_items[ $key ] = preg_split( '/\R/', trim( (string) get_post_meta( $id, $key, true ) ), -1, PREG_SPLIT_NO_EMPTY );
    }
    ?>
    <article>
        <div class="training-detail__hero site-container">
            <div>
                <h1><?php the_title(); ?></h1>
                <?php if ( $certificate ) : ?>
                    <p class="training-detail__certificate"><?php arena_training_icon( 'circle-check-big' ); ?> <?php echo esc_html( $certificate ); ?></p>
                <?php endif; ?>
                <?php if ( $registration_url ) : ?>
                    <a class="training-button" href="#daftar-pelatihan">Daftar Pelatihan Sekarang</a>
                <?php endif; ?>
            </div>
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large', [ 'class' => 'training-detail__image' ] ); ?>
            <?php else : ?>
                <img class="training-detail__image" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/training-photo.jpg' ) ); ?>" alt="" width="853" height="618">
            <?php endif; ?>
        </div>

        <?php if ( array_filter( $summary ) ) : ?>
            <div class="training-detail__summary">
                <ul class="site-container">
                    <?php foreach ( array_filter( $summary ) as $icon => $value ) : ?>
                        <li><?php arena_training_icon( $icon ); ?> <?php echo esc_html( $value ); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="training-detail__tabs">
            <nav class="site-container" aria-label="Bagian detail pelatihan">
                <a href="#overview" aria-current="location">Overview</a>
                <?php foreach ( $sections as $key => [ $tab, $heading ] ) : ?>
                    <?php if ( $section_items[ $key ] ) : ?><a href="#<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $tab ); ?></a><?php endif; ?>
                <?php endforeach; ?>
                <?php if ( $date ) : ?><a href="#jadwal">Jadwal</a><?php endif; ?>
            </nav>
        </div>

        <div class="training-detail__layout site-container">
            <div class="training-detail__sections">
                <section id="overview">
                    <h2>Tentang Pelatihan</h2>
                    <?php the_content(); ?>
                </section>
                <?php foreach ( $sections as $key => [ $tab, $heading ] ) :
                    if ( ! $section_items[ $key ] ) {
                        continue;
                    }
                    ?>
                    <section id="<?php echo esc_attr( $key ); ?>">
                        <h2><?php echo esc_html( $heading ); ?></h2>
                        <?php if ( 'kurikulum' === $key ) : ?>
                            <details class="training-detail__module" open>
                                <summary>Materi Pelatihan <?php arena_training_icon( 'chevron-down' ); ?></summary>
                        <?php endif; ?>
                        <ul class="training-detail__list">
                            <?php foreach ( $section_items[ $key ] as $item ) : ?>
                                <li><?php arena_training_icon( 'badge-check' ); ?> <?php echo esc_html( $item ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if ( 'kurikulum' === $key ) : ?></details><?php endif; ?>
                    </section>
                <?php endforeach; ?>
                <?php if ( $date ) : ?>
                    <section id="jadwal">
                        <h2>Jadwal Pelatihan Tersedia</h2>
                        <table class="training-detail__schedule">
                            <thead><tr><th scope="col">Tanggal</th><th scope="col">Tempat</th><th scope="col">Kota</th></tr></thead>
                            <tbody><tr><td><?php echo esc_html( $date ); ?></td><td><?php echo esc_html( get_post_meta( $id, 'tempat', true ) ?: '–' ); ?></td><td><?php echo esc_html( $location ?: '–' ); ?></td></tr></tbody>
                        </table>
                    </section>
                <?php endif; ?>
            </div>

            <?php if ( $registration_url ) : ?>
                <aside class="training-detail__registration" id="daftar-pelatihan" aria-label="Pendaftaran Pelatihan">
                    <form method="post" action="<?php echo esc_url( $registration_url ); ?>" data-validate novalidate>
                        <label>Nama Lengkap <span class="required-mark" aria-hidden="true">*</span>
                            <input name="contact_name" autocomplete="name" placeholder="Masukkan nama lengkap Anda" required>
                        </label>
                        <label>Nama Perusahaan <span class="required-mark" aria-hidden="true">*</span>
                            <input name="company_name" autocomplete="organization" placeholder="Masukkan nama perusahaan" required>
                        </label>
                        <label>Email <span class="required-mark" aria-hidden="true">*</span>
                            <input name="contact_email" type="email" autocomplete="email" placeholder="Masukkan email Anda" required>
                        </label>
                        <label>No. HP <span class="required-mark" aria-hidden="true">*</span>
                            <input name="contact_phone" type="tel" autocomplete="tel" placeholder="Masukkan nomor HP Anda" required>
                        </label>
                        <label>Judul Pelatihan <span class="required-mark" aria-hidden="true">*</span>
                            <input name="training_title" value="<?php echo esc_attr( get_the_title() ); ?>" readonly required>
                        </label>
                        <label>Jumlah Peserta <span class="required-mark" aria-hidden="true">*</span>
                            <input name="participant_count" type="number" min="1" step="1" inputmode="numeric" value="1" required>
                        </label>
                        <label>Pesan <span class="optional-mark">(opsional)</span>
                            <textarea name="message" rows="2" placeholder="Tulis pesan Anda"></textarea>
                        </label>
                        <button class="training-button" type="submit">Daftar Pelatihan Sekarang</button>
                    </form>
                </aside>
            <?php endif; ?>
        </div>
    </article>

    <?php
    $recommendations = get_posts( [
        'post_type' => 'pelatihan',
        'post_status' => 'publish',
        'posts_per_page' => 3,
        'exclude' => [ $id ],
    ] );
    if ( $recommendations ) :
        ?>
        <section class="training-recommendations" aria-labelledby="recommendation-title">
            <div class="site-container">
                <h2 id="recommendation-title">Pelatihan yang Mungkin Anda Butuhkan</h2>
                <div class="training-grid">
                    <?php foreach ( $recommendations as $item ) :
                        get_template_part( 'training-card', null, [ 'training_id' => $item->ID ] );
                    endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php endwhile; ?>
</main>

<script>
(() => {
    const tabs = document.querySelectorAll('.training-detail__tabs a');
    const update = () => {
        const active = [...tabs].find((tab) => tab.hash === window.location.hash) || tabs[0];
        tabs.forEach((tab) => tab.removeAttribute('aria-current'));
        active?.setAttribute('aria-current', 'location');
    };

    update();
    window.addEventListener('hashchange', update);
})();
</script>

<?php get_footer(); ?>