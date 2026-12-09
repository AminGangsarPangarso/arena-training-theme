<?php

function arena_training_register_content() {
    register_post_type( 'pelatihan', [
        'labels' => [
            'name'          => 'Pelatihan',
            'singular_name' => 'Pelatihan',
            'add_new_item'  => 'Tambah Pelatihan',
            'edit_item'     => 'Edit Pelatihan',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'has_archive'  => true,
        'rewrite'      => [ 'slug' => 'pelatihan' ],
    ] );

    register_taxonomy( 'jenis_pelatihan', [ 'pelatihan' ], [
        'labels' => [
            'name'          => 'Jenis Pelatihan',
            'singular_name' => 'Jenis Pelatihan',
        ],
        'public'            => true,
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
    ] );
}

add_action( 'init', 'arena_training_register_content' );

function arena_training_setup() {
    add_theme_support( 'post-thumbnails' );
}

function arena_training_enqueue_styles() {
    wp_enqueue_style( 'arena-training', get_stylesheet_uri(), [], filemtime( get_stylesheet_directory() . '/style.css' ) );

    arena_training_enqueue_script( 'arena-training-navigation', 'assets/js/navigation.js' );
    arena_training_enqueue_script( 'arena-training-animations', 'assets/js/animations.js' );

    // Validasi form hanya dimuat di halaman yang memiliki form pendaftaran.
    if ( is_singular( 'pelatihan' ) || is_page_template( 'page-pendaftaran.php' ) ) {
        arena_training_enqueue_script( 'arena-training-form-validation', 'assets/js/form-validation.js' );
    }
}

function arena_training_enqueue_script( $handle, $path ) {
    $file = get_theme_file_path( $path );

    if ( ! file_exists( $file ) ) {
        return;
    }

    wp_enqueue_script( $handle, get_theme_file_uri( $path ), [], filemtime( $file ), [
        'in_footer' => true,
        'strategy'  => 'defer',
    ] );
}

function arena_training_icon_markup( $name ) {
    return '<span class="training-icon" aria-hidden="true">'
        . file_get_contents( get_theme_file_path( 'assets/icons/' . $name . '.svg' ) )
        . '</span>';
}

function arena_training_icon( $name ) {
    echo arena_training_icon_markup( $name );
}

function arena_training_page_link( $slug, $label, $fallback = '' ) {
    $page = get_page_by_path( $slug );
    $url = $page && 'publish' === $page->post_status ? get_permalink( $page ) : $fallback;

    if ( $url ) {
        printf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $label ) );
    }
}

function arena_training_query_text( $key ) {
    return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] )
        ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) )
        : '';
}

function arena_training_filter_options( $key ) {
    global $wpdb;

    return $wpdb->get_col( $wpdb->prepare(
        "SELECT DISTINCT meta.meta_value
        FROM {$wpdb->postmeta} AS meta
        INNER JOIN {$wpdb->posts} AS post ON post.ID = meta.post_id
        WHERE post.post_type = 'pelatihan' AND post.post_status = 'publish'
            AND meta.meta_key = %s AND meta.meta_value <> ''
        ORDER BY meta.meta_value",
        $key
    ) );
}

add_action( 'wp_enqueue_scripts', 'arena_training_enqueue_styles' );
add_action( 'after_setup_theme', 'arena_training_setup' );

function arena_training_register_registrations() {
    register_post_type( 'pendaftaran', [
        'labels' => [
            'name'          => 'Pendaftaran',
            'singular_name' => 'Pendaftaran',
            'menu_name'     => 'Pendaftaran',
        ],
        'public'    => false,
        'show_ui'   => true,
        'menu_icon' => 'dashicons-clipboard',
        'supports' => [ 'title', 'editor' ],
    ] );
}

add_action( 'init', 'arena_training_register_registrations' );


/**
 * Kembalikan pengunjung ke halaman pendaftaran dengan kode error.
 * Isian disimpan sementara (10 menit) di transient agar form terisi kembali
 * tanpa menaruh data pribadi di URL.
 */
function arena_training_registration_fail( $url, $code, $fields = [] ) {
    $args = [ 'pendaftaran_gagal' => $code ];

    if ( $fields ) {
        $token = wp_generate_password( 20, false );
        set_transient( 'arena_training_draft_' . $token, $fields, 10 * MINUTE_IN_SECONDS );
        $args['draft'] = $token;
    }

    wp_safe_redirect( add_query_arg( $args, $url ), 303 );
    exit;
}

function arena_training_save_registration() {
    $halaman = get_page_by_path( 'pendaftaran' );

    if ( ! $halaman || 'publish' !== $halaman->post_status ) {
        wp_die( 'Halaman pendaftaran belum tersedia.', '', [ 'response' => 503 ] );
    }

    $url   = get_permalink( $halaman );
    $nonce = isset( $_POST['registration_nonce'] ) && is_string( $_POST['registration_nonce'] )
        ? wp_unslash( $_POST['registration_nonce'] )
        : '';

    if ( ! wp_verify_nonce( $nonce, 'arena_training_register' ) ) {
        arena_training_registration_fail( $url, 'kedaluwarsa' );
    }

    // Honeypot terisi berarti kemungkinan besar bot. Tampilkan sukses tanpa menyimpan data.
    if ( ! empty( $_POST['website'] ) ) {
        wp_safe_redirect( add_query_arg( 'pendaftaran_berhasil', '1', $url ), 303 );
        exit;
    }

    $fields = [
        'training_title'    => '',
        'participant_count' => '',
        'company_name'      => '',
        'contact_name'      => '',
        'contact_email'     => '',
        'contact_phone'     => '',
        'message'           => '',
    ];

    foreach ( $fields as $name => $value ) {
        if ( isset( $_POST[ $name ] ) && is_string( $_POST[ $name ] ) ) {
            $input = wp_unslash( $_POST[ $name ] );
            $fields[ $name ] = 'message' === $name ? sanitize_textarea_field( $input ) : sanitize_text_field( $input );
        }
    }

    $jumlah_peserta = filter_var( $fields['participant_count'], FILTER_VALIDATE_INT, [
        'options' => [ 'min_range' => 1 ],
    ] );

    // No. HP Indonesia: 08..., 628..., atau +628..., spasi dan tanda "-" diabaikan.
    $fields['contact_phone'] = preg_replace( '/[\s\-]/', '', $fields['contact_phone'] );
    $no_hp_valid = (bool) preg_match( '/^(\+62|62|0)8\d{7,12}$/', $fields['contact_phone'] );

    if ( '' === $fields['training_title'] || '' === $fields['company_name']
        || '' === $fields['contact_name'] || ! is_email( $fields['contact_email'] )
        || ! $no_hp_valid
        || false === $jumlah_peserta ) {
        arena_training_registration_fail( $url, 'validasi', $fields );
    }

    $ringkasan = implode( "\n", array_filter( [
        'Judul Pelatihan: ' . $fields['training_title'],
        'Jumlah Peserta: ' . $jumlah_peserta,
        'Nama Perusahaan: ' . $fields['company_name'],
        'Nama PIC: ' . $fields['contact_name'],
        'Email PIC: ' . $fields['contact_email'],
        'No. HP: ' . $fields['contact_phone'],
        '' !== $fields['message'] ? 'Pesan: ' . $fields['message'] : '',
    ] ) );

    $pendaftaran_id = wp_insert_post( wp_slash( [
        'post_type'    => 'pendaftaran',
        'post_status'  => 'private',
        'post_title'   => $fields['training_title'],
        'post_content' => $ringkasan,
    ] ), true );

    if ( is_wp_error( $pendaftaran_id ) || ! $pendaftaran_id ) {
        arena_training_registration_fail( $url, 'simpan', $fields );
    }

    arena_training_notify_admin( $pendaftaran_id, $fields, $ringkasan );

    wp_safe_redirect( add_query_arg( 'pendaftaran_berhasil', '1', $url ), 303 );
    exit;
}

/**
 * Kirim email pemberitahuan pendaftaran baru ke email admin situs.
 * Kegagalan pengiriman email tidak membatalkan pendaftaran karena data sudah tersimpan.
 */
function arena_training_notify_admin( $pendaftaran_id, $fields, $ringkasan ) {
    $subjek = sprintf( '[%s] Pendaftaran baru: %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $fields['training_title'] );
    $isi    = "Ada pendaftaran pelatihan baru.\n\n" . $ringkasan
        . "\n\nLihat di WP Admin: " . admin_url( 'post.php?post=' . absint( $pendaftaran_id ) . '&action=edit' );
    $header = [ 'Reply-To: ' . $fields['contact_name'] . ' <' . $fields['contact_email'] . '>' ];

    wp_mail( get_option( 'admin_email' ), $subjek, $isi, $header );
}

add_action( 'admin_post_arena_training_register', 'arena_training_save_registration' );
add_action( 'admin_post_nopriv_arena_training_register', 'arena_training_save_registration' );

/**
 * Kolom detail pelatihan yang dibaca oleh training-card.php dan single-pelatihan.php.
 * Format: key => [ label, tipe, placeholder ]. Tipe "list" diisi satu item per baris.
 */
function arena_training_meta_fields() {
    return [
        'kategori'        => [ 'Kategori', 'text', 'Contoh: K3 Umum' ],
        'metode'          => [ 'Metode', 'text', 'Offline, Online, atau Hybrid' ],
        'lokasi'          => [ 'Kota', 'text', 'Contoh: Jakarta' ],
        'tempat'          => [ 'Tempat', 'text', 'Contoh: Hotel Grand Cempaka, Jakarta Pusat' ],
        'tanggal'         => [ 'Tanggal', 'text', 'Contoh: 12 – 14 Januari 2027' ],
        'sertifikat'      => [ 'Keterangan Sertifikat', 'text', 'Contoh: Sertifikat Kemnaker RI' ],
        'kurikulum'       => [ 'Modul yang Dipelajari', 'list', 'Satu modul per baris' ],
        'persyaratan'     => [ 'Persyaratan Peserta', 'list', 'Satu persyaratan per baris' ],
        'fasilitas'       => [ 'Fasilitas', 'list', 'Satu fasilitas per baris' ],
        'training_method' => [ 'Training Method', 'list', 'Satu metode per baris' ],
    ];
}

function arena_training_add_meta_box() {
    add_meta_box( 'arena-training-detail', 'Detail Pelatihan', 'arena_training_render_meta_box', 'pelatihan', 'normal', 'high' );
}

add_action( 'add_meta_boxes_pelatihan', 'arena_training_add_meta_box' );

function arena_training_render_meta_box( $post ) {
    wp_nonce_field( 'arena_training_save_meta', 'arena_training_meta_nonce' );

    echo '<p>Kolom daftar diisi satu item per baris. Kolom yang kosong tidak ditampilkan di halaman detail.</p>';

    foreach ( arena_training_meta_fields() as $key => [ $label, $type, $placeholder ] ) {
        $id    = 'arena-training-' . $key;
        $value = get_post_meta( $post->ID, $key, true );

        printf( '<p><label for="%s"><strong>%s</strong></label><br>', esc_attr( $id ), esc_html( $label ) );

        if ( 'list' === $type ) {
            printf(
                '<textarea class="widefat" id="%s" name="arena_training_meta[%s]" rows="5" placeholder="%s">%s</textarea>',
                esc_attr( $id ), esc_attr( $key ), esc_attr( $placeholder ), esc_textarea( $value )
            );
        } else {
            printf(
                '<input class="widefat" type="text" id="%s" name="arena_training_meta[%s]" value="%s" placeholder="%s">',
                esc_attr( $id ), esc_attr( $key ), esc_attr( $value ), esc_attr( $placeholder )
            );
        }

        echo '</p>';
    }
}

function arena_training_save_meta( $post_id ) {
    $nonce = isset( $_POST['arena_training_meta_nonce'] ) && is_string( $_POST['arena_training_meta_nonce'] )
        ? wp_unslash( $_POST['arena_training_meta_nonce'] )
        : '';

    if ( ! wp_verify_nonce( $nonce, 'arena_training_save_meta' )
        || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
        || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $input = isset( $_POST['arena_training_meta'] ) && is_array( $_POST['arena_training_meta'] )
        ? wp_unslash( $_POST['arena_training_meta'] )
        : [];

    foreach ( arena_training_meta_fields() as $key => [ $label, $type ] ) {
        $raw   = isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? $input[ $key ] : '';
        $value = 'list' === $type ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );

        if ( '' === trim( $value ) ) {
            delete_post_meta( $post_id, $key );
        } else {
            update_post_meta( $post_id, $key, $value );
        }
    }
}

add_action( 'save_post_pelatihan', 'arena_training_save_meta' );

// Sembunyikan key di atas dari panel Custom Fields bawaan agar tidak diedit dari dua tempat.
function arena_training_protect_meta( $protected, $meta_key, $meta_type ) {
    return 'post' === $meta_type && array_key_exists( $meta_key, arena_training_meta_fields() ) ? true : $protected;
}

add_filter( 'is_protected_meta', 'arena_training_protect_meta', 10, 3 );