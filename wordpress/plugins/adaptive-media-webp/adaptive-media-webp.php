<?php
/**
 * Plugin Name: Adaptive Media WebP
 * Description: Оптимизирует изображения медиатеки и подбирает WebP, JPEG или PNG для браузера посетителя.
 * Version: 1.0.1
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */

namespace AdaptiveMediaWebP;

defined( 'ABSPATH' ) || exit;

const META = '_adaptive_media_webp_v1';
const DIRECTORY = 'adaptive-media-webp';
const FORMATS = array( 'image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif' );

require_once __DIR__ . '/images.php';
require_once __DIR__ . '/markup.php';

// Core writes metadata after every thumbnail and after edits. Process the final set once.
function queue_attachment( $meta_id, $id, $key ) {
	if ( '_wp_attachment_metadata' !== $key || ! in_array( get_post_mime_type( $id ), FORMATS, true ) ) {
		return;
	}
	static $pending = null;
	if ( null === $pending ) {
		$pending = array();
		add_action( 'shutdown', static function () use ( &$pending ) {
			foreach ( array_keys( $pending ) as $id ) {
				optimize( $id );
			}
		}, 5 );
	}
	$pending[ $id ] = true;
}
add_action( 'added_post_meta', __NAMESPACE__ . '\\queue_attachment', 10, 3 );
add_action( 'updated_post_meta', __NAMESPACE__ . '\\queue_attachment', 10, 3 );
add_filter( 'wp_generate_attachment_metadata', static function ( $metadata, $id ) {
	queue_attachment( 0, $id, '_wp_attachment_metadata' );
	return $metadata;
}, 10, 2 );
add_action( 'delete_attachment', __NAMESPACE__ . '\\delete_variants' );
add_filter( 'adaptive_media_webp_sources', __NAMESPACE__ . '\\filter_sources', 10, 2 );

if ( function_exists( 'wp_start_template_enhancement_output_buffer' ) ) {
	add_filter( 'wp_template_enhancement_output_buffer', array( Markup::class, 'render' ) );
} else {
	add_filter( 'the_content', array( Markup::class, 'render' ), 20 );
	add_filter( 'wp_get_attachment_image', array( Markup::class, 'render' ), 20 );
}

add_filter( 'bulk_actions-upload', static function ( $actions ) {
	$actions['adaptive_media_webp'] = 'Подготовить WebP и резервные копии';
	return $actions;
} );
add_filter( 'handle_bulk_actions-upload', static function ( $url, $action, $ids ) {
	if ( 'adaptive_media_webp' !== $action ) {
		return $url;
	}
	$counts = array( 'ready' => 0, 'skip' => 0, 'error' => 0 );
	foreach ( $ids as $id ) {
		if ( current_user_can( 'edit_post', $id ) ) {
			++$counts[ optimize( $id ) ];
		}
	}
	return add_query_arg( 'amw_result', implode( '-', $counts ), $url );
}, 10, 3 );
add_action( 'admin_notices', static function () {
	$screen = get_current_screen();
	if ( $screen && 'upload' === $screen->id && isset( $_GET['amw_result'] ) && is_string( $_GET['amw_result'] ) &&
		preg_match( '/^(\d+)-(\d+)-(\d+)$/D', $_GET['amw_result'], $counts ) ) {
		printf( '<div class="notice notice-info is-dismissible"><p>Adaptive Media WebP. Готово — %d, пропущено — %d, ошибок — %d.</p></div>', $counts[1], $counts[2], $counts[3] );
	}
	if ( $screen && in_array( $screen->id, array( 'plugins', 'upload' ), true ) && ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		echo '<div class="notice notice-warning"><p>Adaptive Media WebP. Для конвертации включите поддержку WebP в расширении PHP Imagick или GD.</p></div>';
	}
} );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	\WP_CLI::add_command( 'adaptive-media optimize', static function ( $args, $options ) {
		global $wpdb;
		$counts = array( 'ready' => 0, 'skip' => 0, 'error' => 0 );
		$last = 0;
		do {
			$ids = $args ?: $wpdb->get_col( $wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND ID > %d AND post_mime_type IN ('image/jpeg','image/png','image/webp','image/avif','image/gif') ORDER BY ID LIMIT 50", $last
			) );
			foreach ( $ids as $id ) {
				$last = (int) $id;
				$status = optimize( $last, isset( $options['force'] ) );
				++$counts[ $status ];
				if ( 'error' === $status ) {
					\WP_CLI::warning( "Не удалось обработать изображение #$last." );
				}
			}
		} while ( ! $args && count( $ids ) === 50 );
		$message = sprintf( 'Готово — %d, пропущено — %d, ошибок — %d.', ...array_values( $counts ) );
		if ( $counts['error'] ) {
			\WP_CLI::error( $message );
		}
		\WP_CLI::success( $message );
	}, array( 'synopsis' => '[<id>...] [--force]' ) );
}
