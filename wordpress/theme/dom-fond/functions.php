<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'html5', array( 'script', 'style' ) );
} );

require_once get_theme_file_path( 'inc/home.php' );
require_once get_theme_file_path( 'inc/legal.php' );
if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
    require_once get_theme_file_path( 'inc/seed.php' );
}

function dom_fond_entries() {
    static $entries;
    if ( ! isset( $entries ) ) {
        $file = get_theme_file_path( 'build/entries.json' );
        $entries = is_readable( $file ) ? json_decode( file_get_contents( $file ), true ) : array();
    }
    return $entries;
}

function dom_fond_entry() {
    if ( is_singular() && post_password_required() ) {
        return false; // Let the standard Loop render the password form before reading block fields.
    }
    if ( is_front_page() ) {
        return 'index';
    }
    if ( is_page() ) {
        $pages = get_option( 'dom_fond_pages', array() );
        return array_search( get_queried_object_id(), $pages, true );
    }
    return false;
}

// Scope the page policy to this theme's public landing and legal pages.
// WordPress emits its own inline modules through wp_get_inline_script_tag().
add_action( 'template_redirect', static function () {
    if ( ! dom_fond_entry() || is_user_logged_in() || is_preview() || is_customize_preview() || is_feed() || is_embed() ) {
        return;
    }
    $nonce = base64_encode( random_bytes( 18 ) );
    add_filter( 'wp_inline_script_attributes', static function ( $attributes ) use ( $nonce ) {
        $attributes['nonce'] = $nonce;
        return $attributes;
    } );
    header( "Content-Security-Policy: script-src 'self' 'nonce-$nonce' 'inline-speculation-rules'; worker-src 'self' blob:; base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'none'" );
    header( 'X-Frame-Options: SAMEORIGIN' );
    header( 'X-Content-Type-Options: nosniff' );
    header( 'Referrer-Policy: strict-origin-when-cross-origin' );
} );

add_action( 'wp_enqueue_scripts', function () {
    $entry = dom_fond_entries()[ dom_fond_entry() ] ?? null;
    if ( ! $entry ) {
        return;
    }
    foreach ( $entry['styles'] as $file ) {
        wp_enqueue_style( 'dom-' . basename( $file, '.css' ), get_theme_file_uri( 'build/' . $file ), array(), null );
    }
    foreach ( $entry['modules'] as $file ) {
        wp_enqueue_script_module( 'dom-' . basename( $file, '.js' ), get_theme_file_uri( 'build/' . $file ), array(), null );
    }
} );

function dom_fond_render_entry( $entry ) {
    if ( $entry === 'index' ) {
        require get_theme_file_path( 'home-layout.php' );
        return;
    }
    require get_theme_file_path( 'legal-layout.php' );
}
