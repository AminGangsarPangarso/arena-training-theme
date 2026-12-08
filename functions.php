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