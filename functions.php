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


function arena_training_save_registration() {
    $nonce = isset( $_POST['registration_nonce'] ) && is_string( $_POST['registration_nonce'] )
        ? wp_unslash( $_POST['registration_nonce'] )
        : '';

    if ( ! wp_verify_nonce( $nonce, 'arena_training_register' ) ) {
        wp_die( 'Form sudah kedaluwarsa. Buka ulang halaman pendaftaran dan coba lagi.', '', [
            'response'  => 403,
            'back_link' => true,
        ] );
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

    if ( '' === $fields['training_title'] || '' === $fields['company_name']
        || '' === $fields['contact_name'] || ! is_email( $fields['contact_email'] )
        || false === $jumlah_peserta ) {
        wp_die( 'Periksa kembali data pendaftaran. Semua kolom wajib diisi, email harus valid, dan jumlah peserta minimal 1.', '', [
            'response'  => 400,
            'back_link' => true,
        ] );
    }

    $halaman = get_page_by_path( 'pendaftaran' );

    if ( ! $halaman || 'publish' !== $halaman->post_status ) {
        wp_die( 'Halaman pendaftaran belum tersedia.', '', [ 'response' => 503 ] );
    }

    $ringkasan = implode( "\n", array_filter( [
        'Judul Pelatihan: ' . $fields['training_title'],
        'Jumlah Peserta: ' . $jumlah_peserta,
        'Nama Perusahaan: ' . $fields['company_name'],
        'Nama PIC: ' . $fields['contact_name'],
        'Email PIC: ' . $fields['contact_email'],
        '' !== $fields['contact_phone'] ? 'No. HP: ' . $fields['contact_phone'] : '',
        '' !== $fields['message'] ? 'Pesan: ' . $fields['message'] : '',
    ] ) );

    $pendaftaran_id = wp_insert_post( wp_slash( [
        'post_type'    => 'pendaftaran',
        'post_status'  => 'private',
        'post_title'   => $fields['training_title'],
        'post_content' => $ringkasan,
    ] ), true );

    if ( is_wp_error( $pendaftaran_id ) || ! $pendaftaran_id ) {
        wp_die( 'Pendaftaran gagal disimpan. Silakan coba lagi.', '', [
            'response'  => 500,
            'back_link' => true,
        ] );
    }

    wp_safe_redirect( add_query_arg( 'pendaftaran_berhasil', '1', get_permalink( $halaman ) ), 303 );
    exit;
}

add_action( 'admin_post_arena_training_register', 'arena_training_save_registration' );
add_action( 'admin_post_nopriv_arena_training_register', 'arena_training_save_registration' );
