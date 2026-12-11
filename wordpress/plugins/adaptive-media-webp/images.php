<?php
namespace AdaptiveMediaWebP;

defined( 'ABSPATH' ) || exit;

// Read container flags without decoding a full image just to detect animation or alpha.
function still_gif_features( $file ) {
	$handle = fopen( $file, 'rb' );
	if ( ! $handle ) {
		return null;
	}
	try {
		$header = fread( $handle, 13 );
		if ( strlen( $header ) !== 13 ) {
			return null;
		}
		$skip_palette = static function ( $flags ) use ( $handle ) {
			if ( $flags & 128 ) {
				fseek( $handle, 3 * ( 2 << ( $flags & 7 ) ), SEEK_CUR );
			}
		};
		$skip_palette( ord( $header[10] ) );
		$frames = 0;
		$alpha = false;
		while ( ! feof( $handle ) ) {
			$block = fread( $handle, 1 );
			if ( ';' === $block ) {
				return 1 === $frames ? array( 'alpha' => $alpha ) : null;
			}
			$control = false;
			if ( ',' === $block ) {
				$descriptor = fread( $handle, 9 );
				if ( ++$frames > 1 || strlen( $descriptor ) !== 9 ) {
					return null;
				}
				$skip_palette( ord( $descriptor[8] ) );
				fread( $handle, 1 ); // LZW code size.
			} elseif ( '!' === $block ) {
				$control = "\xF9" === fread( $handle, 1 );
			} else {
				return null;
			}
			while ( strlen( $size = fread( $handle, 1 ) ) && ord( $size ) ) {
				$data = fread( $handle, ord( $size ) );
				if ( strlen( $data ) !== ord( $size ) ) {
					return null;
				}
				$alpha = $alpha || ( $control && ( ord( $data[0] ) & 1 ) );
				$control = false;
			}
		}
	} finally {
		fclose( $handle );
	}
	return null;
}

function image_features( $file, $mime ) {
	if ( 'image/gif' === $mime ) {
		return still_gif_features( $file );
	}
	$head = file_get_contents( $file, false, null, 0, 40 );
	if ( 'image/jpeg' === $mime ) {
		return array( 'alpha' => false );
	}
	if ( 'image/webp' === $mime && strlen( $head ) >= 25 ) {
		$type = substr( $head, 12, 4 );
		if ( 'VP8X' === $type && ( ord( $head[20] ) & 2 ) ) {
			return null;
		}
		return array( 'alpha' => 'VP8 ' !== $type && ( 'VP8L' === $type ? ord( $head[24] ) & 16 : ord( $head[20] ) & 16 ) );
	}
	if ( 'image/png' === $mime && strlen( $head ) >= 26 ) {
		$alpha = in_array( ord( $head[25] ), array( 4, 6 ), true );
		$handle = fopen( $file, 'rb' );
		if ( ! $handle ) {
			return null;
		}
		try {
			fseek( $handle, 8 );
			while ( strlen( $header = fread( $handle, 8 ) ) === 8 ) {
				$chunk = unpack( 'Nlength/a4type', $header );
				if ( 'acTL' === $chunk['type'] ) {
					return null;
				}
				if ( 'IDAT' === $chunk['type'] ) {
					return array( 'alpha' => $alpha );
				}
				$alpha = $alpha || 'tRNS' === $chunk['type'];
				if ( 0 !== fseek( $handle, $chunk['length'] + 4, SEEK_CUR ) ) {
					break;
				}
			}
		} finally {
			fclose( $handle );
		}
	}
	if ( 'image/avif' === $mime && 'ftyp' === substr( $head, 4, 4 ) ) {
		$length = unpack( 'Nlength', $head )['length'];
		if ( $length < 16 || $length > 4096 ) {
			return null;
		}
		$brands = str_split( file_get_contents( $file, false, null, 8, $length - 8 ), 4 );
		if ( in_array( 'avis', $brands, true ) || in_array( 'msf1', $brands, true ) ) {
			return null;
		}
		$info = wp_get_avif_info( $file );
		return array( 'alpha' => ! in_array( $info['num_channels'], array( 1, 3 ), true ) );
	}
	return null;
}

function encode( $file, $directory, $stem, $extension, $quality, $limit = null ) {
	$mime = 'jpg' === $extension ? 'image/jpeg' : 'image/' . $extension;
	$editor = wp_get_image_editor( $file, array( 'output_mime_type' => $mime ) );
	if ( is_wp_error( $editor ) ) {
		return false;
	}
	// Core selects the output quality again when switching formats.
	$use_quality = static function () use ( $quality ) { return $quality; };
	$temp = $directory . '/' . wp_generate_uuid4() . '.' . $extension;
	add_filter( 'wp_editor_set_quality', $use_quality, PHP_INT_MAX );
	try {
		$editor->set_quality( $quality );
		$saved = $editor->save( $temp, $mime );
		if ( is_wp_error( $saved ) ) {
			return false;
		}
		$temp = $saved['path'];
		$bytes = wp_filesize( $temp );
		if ( ! $bytes || $mime !== wp_get_image_mime( $temp ) ) {
			return false;
		}
		if ( null !== $limit && $bytes >= $limit ) {
			return '';
		}
		$name = $stem . '.' . $extension;
		return rename( $temp, $directory . '/' . $name ) ? $name : false;
	} finally {
		remove_filter( 'wp_editor_set_quality', $use_quality, PHP_INT_MAX );
		if ( is_file( $temp ) ) {
			wp_delete_file_from_directory( $temp, $directory );
		}
	}
}

function prepare_size( $file, $directory, $signature, $webp_quality, $full ) {
	$mime = wp_get_image_mime( $file );
	$features = image_features( $file, $mime );
	if ( ! $features ) {
		return array();
	}
	$stem = substr( $signature, 0, 32 );
	$bytes = wp_filesize( $file );
	$needs_fallback = in_array( $mime, array( 'image/webp', 'image/avif', 'image/gif' ), true );
	$fallback = '';
	// WordPress has already compressed JPEG thumbnails. Avoid a second JPEG pass.
	if ( $needs_fallback || ( 'image/png' === $mime && ! $features['alpha'] ) || ( 'image/jpeg' === $mime && $full ) ) {
		$extension = $features['alpha'] ? 'png' : 'jpg';
		$limit = $needs_fallback && 'image/gif' !== $mime ? null : $bytes;
		$fallback = encode( $file, $directory, $stem, $extension, 86, $limit );
		if ( false === $fallback ) {
			return false;
		}
	}
	$fallback_bytes = $fallback ? wp_filesize( $directory . '/' . $fallback ) : $bytes;
	if ( 'image/webp' === $mime && $bytes < $fallback_bytes ) {
		$webp = '@source';
	} else {
		$webp = encode( $file, $directory, $stem, 'webp', $webp_quality, $fallback_bytes );
		if ( false === $webp ) {
			return false;
		}
	}
	return array( 'hash' => $signature, 'webp' => $webp, 'fallback' => $fallback );
}

function directory_for( $id, $create = false ) {
	$uploads = realpath( wp_get_upload_dir()['basedir'] );
	if ( false === $uploads ) {
		return false;
	}
	$base = $uploads . '/' . DIRECTORY;
	$directory = $base . '/' . absint( $id );
	if ( is_link( $base ) || is_link( $directory ) || is_link( $directory . '/.lock' ) ) {
		return false;
	}
	return is_dir( $directory ) || ( $create && wp_mkdir_p( $directory ) ) ? $directory : false;
}

// Metadata may refer to a missing, offloaded or out-of-tree file. Never decode it.
function upload_file( $path, $root ) {
	if ( ! $root || ! is_string( $path ) || '' === $path || false !== strpos( $path, "\0" ) ) {
		return false;
	}
	$file = realpath( $path );
	if ( false === $file || 0 !== strpos( wp_normalize_path( $file ), trailingslashit( wp_normalize_path( $root ) ) ) ) {
		return false;
	}
	return is_file( $file ) ? $file : false;
}

function within_image_budget( $file ) {
	if ( wp_filesize( $file ) > 32 * MB_IN_BYTES ) {
		return false;
	}
	$size = wp_getimagesize( $file );
	return $size && $size[0] > 0 && $size[1] > 0 && $size[0] * $size[1] <= 40000000;
}

function optimize( $id, $force = false ) {
	if ( ! in_array( get_post_mime_type( $id ), FORMATS, true ) ) {
		return 'skip';
	}
	$directory = directory_for( $id, true );
	if ( ! $directory ) {
		return 'error';
	}
	$lock = fopen( $directory . '/.lock', 'c' );
	if ( ! $lock ) {
		return 'error';
	}
	try {
		if ( ! flock( $lock, LOCK_EX ) ) {
			return 'error';
		}
		$meta = wp_get_attachment_metadata( $id, true );
		$root = realpath( wp_get_upload_dir()['basedir'] );
		$file = upload_file( get_attached_file( $id, true ), $root );
		if ( ! $file || empty( $meta['file'] ) ) {
			delete_post_meta( $id, META );
			return 'skip';
		}
		$original = upload_file( wp_get_original_image_path( $id, true ) ?: $file, dirname( $file ) );
		if ( ! $original || ! within_image_budget( $original ) || ! image_features( $original, wp_get_image_mime( $original ) ) ) {
			delete_post_meta( $id, META );
			return 'skip';
		}
		$full = wp_basename( $file );
		$names = array_unique( array_merge( array( $full ), array_column( $meta['sizes'] ?? array(), 'file' ) ) );
		$old = (array) get_post_meta( $id, META, true );
		$entries = array();
		$failed = false;
		$quality = max( 1, min( 100, (int) apply_filters( 'adaptive_media_webp_quality', 84, $id ) ) );
		foreach ( $names as $name ) {
			if ( wp_basename( $name ) !== $name ) {
				continue;
			}
			$path = upload_file( dirname( $file ) . '/' . $name, dirname( $file ) );
			if ( ! $path ) {
				$failed = true;
				continue;
			}
			if ( $path !== $original && ! within_image_budget( $path ) ) {
				continue;
			}
			$signature = hash( 'sha256', 'v1:' . $quality . ':' . $name . ':' . hash_file( 'sha256', $path ) );
			$entry = $old[ $name ] ?? array();
			if ( $force || ( $entry['hash'] ?? '' ) !== $signature || ! files_ready( $directory, $entry ) ) {
				$entry = prepare_size( $path, $directory, $signature, $quality, $full === $name );
			}
			if ( false === $entry ) {
				$failed = true;
			} elseif ( $entry ) {
				$entries[ $name ] = $entry;
			}
		}
		update_post_meta( $id, META, $entries );
		return $failed ? 'error' : 'ready';
	} finally {
		fclose( $lock );
	}
}

function files_ready( $directory, $entry ) {
	if ( ! $directory || ! is_array( $entry ) || ! isset( $entry['hash'], $entry['webp'], $entry['fallback'] )
		|| ! is_string( $entry['hash'] ) || ! preg_match( '/^[a-f0-9]{64}$/D', $entry['hash'] ) ) {
		return false;
	}
	$stem = substr( $entry['hash'], 0, 32 );
	if ( ! in_array( $entry['webp'], array( '', '@source', $stem . '.webp' ), true )
		|| ! in_array( $entry['fallback'], array( '', $stem . '.jpg', $stem . '.png' ), true ) ) {
		return false;
	}
	foreach ( array( $entry['webp'], $entry['fallback'] ) as $name ) {
		if ( $name && '@source' !== $name && ( is_link( $directory . '/' . $name ) || ! is_file( $directory . '/' . $name ) ) ) {
			return false;
		}
	}
	return true;
}

function delete_variants( $id ) {
	$directory = directory_for( $id );
	if ( ! $directory ) {
		return;
	}
	$lock = fopen( $directory . '/.lock', 'c' );
	if ( ! $lock || ! flock( $lock, LOCK_EX ) ) {
		return;
	}
	foreach ( glob( $directory . '/*' ) ?: array() as $file ) {
		if ( is_file( $file ) && preg_match( '/^(?:[a-f0-9]{32}|[a-f0-9-]{36})\.(?:webp|jpg|png)$/D', basename( $file ) ) ) {
			wp_delete_file_from_directory( $file, $directory );
		}
	}
	wp_delete_file_from_directory( $directory . '/.lock', $directory );
	fclose( $lock );
	if ( count( scandir( $directory ) ) === 2 ) {
		rmdir( $directory );
	}
}
