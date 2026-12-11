<?php
defined( 'ABSPATH' ) || exit;

function dom_fond_blocks() {
    static $blocks;
    if ( ! isset( $blocks ) ) {
        $blocks = array();
        $order = array( 'header', 'hero', 'programs', 'stories', 'founder', 'about', 'numbers', 'capital', 'transparency', 'bread', 'donation', 'social', 'faq', 'footer', 'donate_dialog', 'help_dialog' );
        foreach ( $order as $slug ) {
            $blocks[ $slug ] = require get_theme_file_path( "blocks/$slug.fields.php" );
        }
    }
    return $blocks;
}

function dom_fond_media_files() {
    static $files;
    if ( ! isset( $files ) ) {
        $manifest = get_theme_file_path( 'build/theme-media.json' );
        $files = is_readable( $manifest ) ? json_decode( file_get_contents( $manifest ), true ) : array();
    }
    return $files;
}

function dom_fond_asset( $source ) {
    $file = dom_fond_media_files()[ $source ] ?? '';
    return $file ? get_theme_file_uri( 'build/' . $file ) : '';
}

function dom_fond_line_breaks( $html, $break_class = '' ) {
    $break = $break_class ? '<br class="' . esc_attr( $break_class ) . '">' : '<br>';
    return preg_replace( '/\R/u', $break, $html );
}

function dom_fond_lines( $text, $break_class = '' ) {
    return dom_fond_line_breaks( esc_html( $text ), $break_class );
}

// Each pair belongs to one source line. A lone asterisk stays literal.
const DOM_FOND_TITLE_ACCENT = '/\*([^\s*](?:[^*\r\n]*?[^\s*])?)\*/u';

function dom_fond_title( $text, $break_class = '' ) {
    $html = preg_replace( DOM_FOND_TITLE_ACCENT, '<span class="title-accent">$1</span>', esc_html( $text ) );
    return dom_fond_line_breaks( $html, $break_class );
}

function dom_fond_plain_title( $text ) {
    return preg_replace( DOM_FOND_TITLE_ACCENT, '$1', $text );
}

function dom_fond_field( $name, $spec ) {
    $type = $spec['type'];
    $field = \Carbon_Fields\Field::make( in_array( $type, array( 'url', 'email' ), true ) ? 'text' : $type, $name, $spec['label'] );
    if ( $type === 'complex' ) {
        $children = array();
        $caption = '';
        foreach ( $spec['fields'] as $key => $child ) {
            $subfield = dom_fond_field( $key, $child );
            if ( isset( $child['default'] ) && in_array( $child['type'], array( 'text', 'textarea', 'url' ), true ) ) {
                $subfield->set_default_value( $child['default'] );
            }
            $children[] = $subfield;
            if ( ! $caption && in_array( $child['type'], array( 'text', 'textarea' ), true ) ) {
                $caption = $key;
            }
        }
        $field->add_fields( $children )->set_collapsed( true );
        if ( $caption ) {
            $field->set_header_template( '<%- ' . $caption . ' || "Новый элемент" %>' );
        }
        if ( isset( $spec['min'] ) ) {
            $field->set_min( $spec['min'] );
        }
        if ( isset( $spec['max'] ) ) {
            $field->set_max( $spec['max'] );
        }
    } elseif ( $type === 'textarea' ) {
        $field->set_rows( 3 );
    } elseif ( $type === 'email' ) {
        $field->set_attribute( 'type', 'email' );
    } elseif ( $type === 'file' && isset( $spec['mime'] ) ) {
        $field->set_type( $spec['mime'] );
    }
    if ( isset( $spec['help'] ) ) {
        $field->set_help_text( $spec['help'] );
    }
    if ( ! empty( $spec['title_accent'] ) ) {
        $field->set_help_text( 'Чтобы выделить слово или фразу рукописным шрифтом, оберните текст в звёздочки. Например, *Дом*, который оберегает каждого.' );
    }
    return $field;
}

add_action( 'carbon_fields_register_fields', function () {
    $front = (int) get_option( 'page_on_front' );
    if ( ! $front ) {
        return;
    }
    $container = \Carbon_Fields\Container::make( 'post_meta', 'dom_front_blocks', 'Блоки главной страницы' )
        ->where( 'post_type', '=', 'page' )
        ->where( 'post_id', '=', $front )
        ->set_classes( 'dom-front-editor' )
        ->set_layout( 'tabbed-vertical' );
    foreach ( dom_fond_blocks() as $slug => $block ) {
        $fields = array();
        foreach ( $block['fields'] as $key => $spec ) {
            $fields[] = dom_fond_field( "dom_{$slug}_{$key}", $spec );
        }
        $container->add_tab( $block['label'], $fields );
    }
} );

// The homepage has one editing surface. Other pages keep their usual editor.
add_action( 'load-post.php', function () {
    $id = absint( $_GET['post'] ?? 0 );
    if ( $id && $id === (int) get_option( 'page_on_front' ) && function_exists( 'carbon_get_post_meta' ) ) {
        if ( current_user_can( 'edit_post', $id ) ) {
            try {
                dom_fond_seed_home( $id );
            } catch ( RuntimeException $error ) {
                wp_die( esc_html( $error->getMessage() ), 'Импорт полей главной' );
            }
        }
        remove_post_type_support( 'page', 'editor' );
        add_action( 'admin_enqueue_scripts', static function () {
            wp_enqueue_style( 'dom-front-editor', get_theme_file_uri( 'editor.css' ), array(), filemtime( get_theme_file_path( 'editor.css' ) ) );
        } );
    }
} );

function dom_fond_media_value( $value, $type ) {
    if ( ! $value ) {
        return '';
    }
    if ( ! is_numeric( $value ) ) {
        return dom_fond_asset( $value ); // Initial bundled media before import.
    }
    return wp_get_attachment_url( (int) $value ) ?: '';
}

// Older installations imported three portraits with opacity baked into their pixels.
// Serve the matching opaque artwork without changing the gallery or its attachments.
function dom_fond_story_photo_value( $value, $type ) {
    $url = dom_fond_media_value( $value, $type );
    if ( ! is_numeric( $value ) ) {
        return $url;
    }
    $originals = array(
        'src/assets/stories-rectangle39989.webp' => array( 'ab307d49e0e6082741724093270bcfad0c7c49d6530202bbb9436b13a8bdb185', 'src/assets/stories-gallery-glasses.webp' ),
        'src/assets/stories-rectangle39993.webp' => array( 'a5015eeb8664f781c93e59e703642112089e2bab209c001cbcce93e65f884413', 'src/assets/stories-gallery-pink.webp' ),
        'src/assets/stories-rectangle39992.webp' => array( '1256b6b582e3d99b47fb244da6a87b59163973cd711f8fe5a95744429c7deaf5', 'src/assets/stories-gallery-floral.webp' ),
    );
    $original = $originals[ get_post_meta( (int) $value, '_dom_fond_source', true ) ] ?? null;
    if ( $original ) {
        $file = get_attached_file( (int) $value );
        if ( $file && is_readable( $file ) && hash_file( 'sha256', $file ) === $original[0] ) {
            return dom_fond_asset( $original[1] ) ?: $url;
        }
    }
    return $url;
}

function dom_fond_background_properties( $property, $url ) {
    if ( ! $url ) {
        return $property . ':none';
    }
    $sources = apply_filters( 'adaptive_media_webp_sources', array( 'webp' => '', 'fallback' => $url ), $url );
    $css_url = static function ( $value ) {
        return 'url("' . str_replace( array( '"', '\\', "\n", "\r" ), array( '%22', '%5C', '%0A', '%0D' ), esc_url_raw( $value ) ) . '")';
    };
    $fallback = $css_url( $sources['fallback'] );
    $css = $property . ':' . $fallback;
    if ( $sources['webp'] ) {
        $modern = $property === 'background-image' ? $property : $property . '-modern';
        $css .= ';' . $modern . ':image-set(' . $css_url( $sources['webp'] ) . ' type("image/webp"), ' . $fallback . ')';
    }
    return $css;
}

add_filter( 'carbon_fields_attachment_metadata', function ( $metadata, $id ) {
    if ( get_post_mime_type( $id ) === 'image/svg+xml' && get_post_meta( $id, '_dom_fond_source', true ) ) {
        $metadata['file_type'] = 'image';
        $metadata['thumb_url'] = $metadata['file_url'];
    }
    return $metadata;
}, 10, 2 );

// Apply the same schema to imported defaults and values saved by the editor.
function dom_fond_map_value( $spec, $value, $media_callback ) {
    if ( in_array( $spec['type'], array( 'image', 'file' ), true ) ) {
        return call_user_func( $media_callback, $value, $spec['type'] );
    }
    if ( $spec['type'] !== 'complex' ) {
        // Browsers submit textarea newlines as CRLF; keep the imported and
        // edited versions identical for both text output and data attributes.
        return $spec['type'] === 'textarea' ? str_replace( array( "\r\n", "\r" ), "\n", (string) $value ) : (string) $value;
    }
    $rows = array();
    foreach ( (array) $value as $row ) {
        $item = array();
        foreach ( $spec['fields'] as $key => $child ) {
            $item[ $key ] = dom_fond_map_value( $child, $row[ $key ] ?? ( $child['default'] ?? '' ), $media_callback );
        }
        $rows[] = $item;
    }
    return $rows;
}

function dom_fond_block_values( $slug ) {
    static $cache = array();
    if ( isset( $cache[ $slug ] ) ) {
        return $cache[ $slug ];
    }
    $id = (int) get_option( 'page_on_front' );
    $initialized = (array) get_post_meta( $id, '_dom_fond_initialized_fields', true );
    $values = array();
    foreach ( dom_fond_blocks()[ $slug ]['fields'] as $key => $spec ) {
        $name = "dom_{$slug}_{$key}";
        $value = $spec['default'] ?? ( $spec['type'] === 'complex' ? array() : '' );
        if ( isset( $initialized[ $name ] ) && function_exists( 'carbon_get_post_meta' ) ) {
            $value = carbon_get_post_meta( $id, $name );
        }
        $media = $slug === 'stories' && $key === 'gallery' ? 'dom_fond_story_photo_value' : 'dom_fond_media_value';
        $values[ $key ] = dom_fond_map_value( $spec, $value, $media );
    }
    $cache[ $slug ] = $values;
    return $values;
}

function dom_fond_render_block( $slug ) {
    $values = dom_fond_block_values( $slug );
    require get_theme_file_path( "blocks/$slug.php" );
}

function dom_fond_home_link( $anchor ) {
    return ( is_front_page() ? '' : home_url( '/' ) ) . '#' . $anchor;
}
