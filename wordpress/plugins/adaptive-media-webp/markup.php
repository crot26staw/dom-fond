<?php
namespace AdaptiveMediaWebP;

defined( 'ABSPATH' ) || exit;

function remember_url( $url, $id = 0 ) {
	static $ids = array();
	if ( $id ) {
		$ids[ $url ] = $id;
	}
	return $ids[ $url ] ?? 0;
}
add_filter( 'wp_get_attachment_url', static function ( $url, $id ) {
	remember_url( $url, $id );
	return $url;
}, 10, 2 );

function sources( $url, $hint = 0 ) {
	static $cache = array();
	$default = array( 'webp' => '', 'fallback' => $url );
	if ( ! is_string( $url ) || ! preg_match( '~\.(?:jpe?g|png|webp|avif|gif)$~iD', $url ) || strpbrk( $url, '?#' ) !== false ) {
		return $default;
	}
	$uploads = wp_get_upload_dir();
	$base = trailingslashit( $uploads['baseurl'] );
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		$url = wp_parse_url( home_url(), PHP_URL_SCHEME ) . '://' . wp_parse_url( home_url(), PHP_URL_HOST )
			. ( wp_parse_url( home_url(), PHP_URL_PORT ) ? ':' . wp_parse_url( home_url(), PHP_URL_PORT ) : '' ) . $url;
	}
	if ( 0 !== strpos( $url, $base ) || 0 === strpos( $url, $base . DIRECTORY . '/' ) ) {
		return $default;
	}
	$key = $hint . '|' . $url;
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$relative = rawurldecode( substr( $url, strlen( $base ) ) );
	$name = wp_basename( $relative );
	$id = $hint ?: remember_url( $url );
	if ( ! $id ) {
		$id = attachment_url_to_postid( $base . $relative );
		if ( ! $id ) {
			$full_url = preg_replace( '/-\d+x\d+(?=\.[^.]+$)/', '', $base . $relative );
			if ( $full_url !== $base . $relative ) {
				$id = attachment_url_to_postid( $full_url );
			}
			if ( ! $id ) {
				$id = attachment_url_to_postid( preg_replace( '/(\.[^.]+)$/', '-scaled$1', $full_url ) );
			}
			if ( ! $id ) {
				$id = attachment_url_to_postid( preg_replace( '/(\.[^.]+)$/', '-rotated$1', $full_url ) );
			}
		}
	}
	$meta = $id ? wp_get_attachment_metadata( $id ) : array();
	if ( empty( $meta['file'] ) || dirname( $meta['file'] ) !== dirname( $relative ) ) {
		return $cache[ $key ] = $default;
	}
	$entries = get_post_meta( $id, META, true );
	if ( $name === ( $meta['original_image'] ?? null ) && preg_match( '/-(?:scaled|rotated)\.[^.]+$/i', $meta['file'] ) ) {
		$name = wp_basename( $meta['file'] );
		$url = wp_get_attachment_url( $id );
	}
	$row = $entries[ $name ] ?? array();
	if ( ! $row || ! files_ready( directory_for( $id ), $row ) ) {
		return $cache[ $key ] = $default;
	}
	$prefix = $base . DIRECTORY . '/' . $id . '/';
	return $cache[ $key ] = array(
		'webp' => '@source' === $row['webp'] ? $url : ( $row['webp'] ? $prefix . $row['webp'] : '' ),
		'fallback' => $row['fallback'] ? $prefix . $row['fallback'] : $url,
		'id' => $id,
		'size' => $name === wp_basename( $meta['file'] ) ? 'full' : array_search( $name, wp_list_pluck( $meta['sizes'] ?? array(), 'file' ), true ),
	);
}

function filter_sources( $defaults, $url ) {
	return array_merge( $defaults, sources( $url ) );
}

final class Markup extends \WP_HTML_Tag_Processor {
	// Read-only scans keep the bookmark offsets relative to the original document.
	private function span() {
		$this->set_bookmark( 'media' );
		return $this->bookmarks['media'];
	}

	public static function render( $html ) {
		if ( ! is_string( $html ) || ( false === stripos( $html, '<img' ) && false === stripos( $html, 'poster=' ) ) ) {
			return $html;
		}
		$scan = new self( $html );
		$pieces = array();
		$end = 0;
		$picture = false;
		$managed = false;
		while ( $scan->next_tag( array( 'tag_closers' => 'visit' ) ) ) {
			$tag = $scan->get_tag();
			if ( 'PICTURE' === $tag ) {
				$picture = ! $scan->is_tag_closer();
				$managed = $picture && null !== $scan->get_attribute( 'data-amw' );
				continue;
			}
			if ( $managed || $scan->is_tag_closer() || ( 'IMG' !== $tag && 'VIDEO' !== $tag && ! ( $picture && 'SOURCE' === $tag ) ) ) {
				continue;
			}
			$span = $scan->span();
			$original = substr( $html, $span->start, $span->length );
			$replacement = $scan->replace_tag( $original, $tag, $picture );
			if ( $replacement !== $original ) {
				$pieces[] = substr( $html, $end, $span->start - $end ) . $replacement;
				$end = $span->start + $span->length;
			}
		}
		return $pieces ? implode( '', $pieces ) . substr( $html, $end ) : $html;
	}

	private function replace_tag( $original, $tag, $picture ) {
		if ( 'VIDEO' === $tag ) {
			$poster = $this->get_attribute( 'poster' );
			$pair = sources( $poster );
			if ( ! $poster || $poster === $pair['fallback'] ) {
				return $original;
			}
			$video = new \WP_HTML_Tag_Processor( $original );
			$video->next_tag();
			$video->set_attribute( 'poster', $pair['fallback'] );
			return $video->get_updated_html();
		}
		// Lazy-loading plugins own the source selection for their placeholders.
		if ( $this->get_attribute( 'data-src' ) || $this->get_attribute( 'data-srcset' ) || $this->get_attribute( 'data-amw-source' ) ) {
			return $original;
		}
		$is_img = 'IMG' === $tag;
		$type = $this->get_attribute( 'type' );
		if ( ! $is_img && $type && ! in_array( $type, FORMATS, true ) ) {
			return $original;
		}
		$src = $this->get_attribute( 'src' );
		$hint = preg_match( '/\bwp-image-(\d+)\b/', (string) $this->get_attribute( 'class' ), $match ) ? (int) $match[1] : 0;
		$pair = sources( $src, $hint );
		$srcset = $this->get_attribute( 'srcset' );
		$sizes = $this->get_attribute( 'sizes' );
		// Standard WordPress markup already carries these. Raw theme images may not.
		if ( $is_img && ! $srcset && ! empty( $pair['size'] ) ) {
			$srcset = wp_get_attachment_image_srcset( $pair['id'], $pair['size'] );
			if ( $srcset && ! $sizes ) {
				$width = $this->get_attribute( 'width' );
				$sizes = ctype_digit( (string) $width ) && (int) $width > 0
					? '(max-width: ' . $width . 'px) 100vw, ' . $width . 'px'
					: '100vw';
			}
		}
		$set = $srcset ?: $src;
		if ( ! is_string( $set ) || ! $set || false !== stripos( $set, 'data:' ) ) {
			return $original;
		}
		$modern = $fallback = array();
		$changed = $use_webp = false;
		foreach ( $srcset ? explode( ',', $set ) : array( $set ) as $candidate ) {
			if ( ! preg_match( '/^\s*(\S+?)(\s+(?:\d+w|[\d.]+x))?\s*$/D', $candidate, $parts ) ) {
				return $original;
			}
			$variant = sources( $parts[1], $pair['id'] ?? $hint );
			$descriptor = $parts[2] ?? '';
			$changed = $changed || $variant['fallback'] !== $parts[1];
			$use_webp = $use_webp || ! empty( $variant['webp'] );
			// A size that is already smaller as JPEG/PNG keeps that URL in both sets.
			$modern[] = ( $variant['webp'] ?: $variant['fallback'] ) . $descriptor;
			$fallback[] = $variant['fallback'] . $descriptor;
		}
		if ( ! $changed && ! $use_webp && empty( $pair['id'] ) ) {
			return $original;
		}
		$copy = new \WP_HTML_Tag_Processor( $original );
		$copy->next_tag();
		if ( $picture && $use_webp ) {
			$copy->set_attribute( 'data-amw-source', '1' );
		}
		if ( $is_img && $src && $pair['fallback'] !== $src ) {
			$copy->set_attribute( 'src', $pair['fallback'] );
		}
		if ( $srcset ) {
			$copy->set_attribute( 'srcset', implode( ', ', $fallback ) );
			if ( $sizes ) {
				$copy->set_attribute( 'sizes', $sizes );
			}
		}
		if ( ! $is_img && $changed && $type ) {
			// Variants in one responsive set can have different fallback formats.
			$copy->remove_attribute( 'type' );
		}
		$result = $copy->get_updated_html();
		if ( ! $use_webp ) {
			return $result;
		}
		$source = new \WP_HTML_Tag_Processor( $is_img ? '<source>' : $original );
		$source->next_tag();
		$source->set_attribute( 'type', 'image/webp' );
		$source->set_attribute( 'srcset', implode( ', ', $modern ) );
		$source->set_attribute( 'data-amw-source', '1' );
		if ( $sizes ) {
			$source->set_attribute( 'sizes', $sizes );
		}
		$result = $source->get_updated_html() . $result;
		return $picture ? $result : '<picture data-amw style="display:contents">' . $result . '</picture>';
	}
}
