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
        'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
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
    wp_enqueue_style( 'arena-training', get_stylesheet_uri() );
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
    ];

    foreach ( $fields as $name => $value ) {
        if ( isset( $_POST[ $name ] ) && is_string( $_POST[ $name ] ) ) {
            $fields[ $name ] = sanitize_text_field( wp_unslash( $_POST[ $name ] ) );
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

    $ringkasan = implode( "\n", [
        'Judul Pelatihan: ' . $fields['training_title'],
        'Jumlah Peserta: ' . $jumlah_peserta,
        'Nama Perusahaan: ' . $fields['company_name'],
        'Nama PIC: ' . $fields['contact_name'],
        'Email PIC: ' . $fields['contact_email'],
    ] );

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