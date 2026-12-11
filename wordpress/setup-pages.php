<?php
// Runs once through WP-CLI when provisioning the local site.
defined( 'WP_CLI' ) && WP_CLI || exit;
$documents = array(
    'privacy-policy' => 'Политика конфиденциальности',
    'personal-data'  => 'Политика обработки персональных данных',
    'offer'          => 'Договор оферты',
    'user-agreement' => 'Пользовательское соглашение',
);
$pages = array();
foreach ( array( 'home' => 'Главная' ) + $documents as $slug => $title ) {
    $existing = get_page_by_path( $slug );
    if ( $existing && $existing->post_status === 'publish' ) {
        $pages[ $slug ] = (int) $existing->ID;
        continue;
    }
    $id = wp_insert_post( array(
        'ID'          => $existing ? $existing->ID : 0,
        'post_name'   => $slug,
        'post_title'  => $title,
        'post_type'   => 'page',
        'post_status' => 'publish',
    ), true );
    if ( is_wp_error( $id ) ) {
        WP_CLI::error( $id->get_error_message() );
    }
    $pages[ $slug ] = $id;
}
update_option( 'page_on_front', $pages['home'] );
update_option( 'show_on_front', 'page' );
update_option( 'wp_page_for_privacy_policy', $pages['privacy-policy'] );
update_option( 'blog_public', '0' );
unset( $pages['home'] );
update_option( 'dom_fond_pages', $pages );
