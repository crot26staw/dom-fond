<?php
defined( 'ABSPATH' ) || exit;

function dom_fond_import_asset( $source, $type ) {
    static $imported = array();
    if ( ! $source ) {
        return '';
    }
    if ( isset( $imported[ $source ] ) ) {
        return $imported[ $source ];
    }
    $existing = get_posts( array(
        'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1,
        'meta_key' => '_dom_fond_source', 'meta_value' => $source, 'fields' => 'ids',
    ) );
    if ( $existing ) {
        $imported[ $source ] = $existing[0];
        return $existing[0];
    }
    $asset = dom_fond_media_files()[ $source ] ?? '';
    if ( ! $asset || ! is_readable( get_theme_file_path( 'build/' . $asset ) ) ) {
        throw new RuntimeException( 'В сборке отсутствует ' . $source );
    }
    $filename = wp_basename( $source );
    $mime = wp_check_filetype( $filename )['type'];
    if ( ! $mime && pathinfo( $filename, PATHINFO_EXTENSION ) === 'svg' ) {
        $mime = 'image/svg+xml'; // Only a trusted, bundled template asset can reach here.
    }
    if ( ! $mime ) {
        throw new RuntimeException( 'Неизвестный формат ' . $source );
    }
    $allow_bundled_svg = static function ( $mimes ) {
        $mimes['svg'] = 'image/svg+xml';
        return $mimes;
    };
    if ( $mime === 'image/svg+xml' ) {
        add_filter( 'upload_mimes', $allow_bundled_svg );
    }
    $upload = wp_upload_bits( $filename, null, file_get_contents( get_theme_file_path( 'build/' . $asset ) ) );
    remove_filter( 'upload_mimes', $allow_bundled_svg );
    if ( $upload['error'] ) {
        throw new RuntimeException( $filename . ' — ' . $upload['error'] );
    }
    $attachment = wp_insert_attachment( array(
        'post_mime_type' => $mime, 'post_title' => pathinfo( $filename, PATHINFO_FILENAME ),
        'post_status' => 'inherit', 'meta_input' => array( '_dom_fond_source' => $source ),
    ), $upload['file'], 0, true );
    if ( is_wp_error( $attachment ) ) {
        throw new RuntimeException( $attachment->get_error_message() );
    }
    wp_update_attachment_metadata( $attachment, wp_generate_attachment_metadata( $attachment, $upload['file'] ) );
    $imported[ $source ] = $attachment;
    return $attachment;
}

function dom_fond_seed_home( $front ) {
    global $wpdb;
    if ( ! $front || ! function_exists( 'carbon_set_post_meta' ) ) {
        throw new RuntimeException( 'Назначьте главную страницу и активируйте Carbon Fields.' );
    }
    // Run this one-time migration only from the authorized editor or WP-CLI.
    if ( ! get_post_meta( $front, '_dom_fond_hero_accent_migrated', true ) ) {
        $key = '_dom_hero_title';
        $marked = '*Дом*, который оберегает каждого';
        $old = dom_fond_plain_title( $marked );
        if ( get_post_meta( $front, $key, true ) === $old ) {
            update_post_meta( $front, $key, $marked, $old );
        }
        add_post_meta( $front, '_dom_fond_hero_accent_migrated', 1, true );
    }
    $fields = array();
    foreach ( dom_fond_blocks() as $slug => $block ) {
        foreach ( $block['fields'] as $key => $spec ) {
            $fields[ "dom_{$slug}_{$key}" ] = $spec;
        }
    }
    $marker = '_dom_fond_initialized_fields';
    $initialized = get_post_meta( $front, $marker, true ) ?: array();
    if ( ! array_diff_key( $fields, $initialized ) ) {
        return 0;
    }
    require_once ABSPATH . 'wp-admin/includes/image.php';
    // The editor and WP-CLI may both be opened during an upgrade.
    $lock = 'dom_fond_seed_' . md5( DB_NAME . $wpdb->prefix . $front );
    if ( ! (int) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 15)', $lock ) ) ) {
        throw new RuntimeException( 'Идёт импорт главной страницы. Обновите редактор после его завершения.' );
    }
    $count = 0;
    try {
        wp_cache_delete( $front, 'post_meta' );
        $initialized = get_post_meta( $front, $marker, true ) ?: array();
        $stored = array();
        foreach ( array_keys( get_post_meta( $front ) ) as $meta_key ) {
            // Carbon uses _field for scalar values and _field|... for collection members.
            $stored[ strtok( $meta_key, '|' ) ] = true;
        }
        foreach ( array_diff_key( $fields, $initialized ) as $name => $spec ) {
            if ( ! isset( $stored[ '_' . $name ] ) ) {
                $value = $spec['default'] ?? ( $spec['type'] === 'complex' ? array() : '' );
                if ( $name === 'dom_footer_email' ) {
                    $value = get_option( '_dom_contact_email' ) ?: $value;
                }
                carbon_set_post_meta( $front, $name, dom_fond_map_value( $spec, $value, 'dom_fond_import_asset' ) );
                ++$count;
            }
            $initialized[ $name ] = true;
            update_post_meta( $front, $marker, $initialized );
        }
    } finally {
        $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
    }
    return $count;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    WP_CLI::add_command( 'dom-fond seed', function () {
        try {
            $count = dom_fond_seed_home( (int) get_option( 'page_on_front' ) );
            WP_CLI::success( "Добавлено полей: $count." );
        } catch ( RuntimeException $error ) {
            WP_CLI::error( $error->getMessage() );
        }
    } );
}
