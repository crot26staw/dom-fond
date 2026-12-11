<?php
defined( 'ABSPATH' ) || exit;

function dom_fond_legal_defaults() {
    static $defaults;
    if ( ! isset( $defaults ) ) {
        $file = get_theme_file_path( 'build/legal-defaults.json' );
        $defaults = is_readable( $file ) ? json_decode( file_get_contents( $file ), true ) : array();
    }
    return $defaults;
}

// Seed each existing page once. An existing editor draft takes precedence,
// and a deliberately emptied document stays empty on subsequent deployments.
function dom_fond_seed_document( $id, $slug ) {
    $post = get_post( $id );
    if ( ! $post || $post->post_type !== 'page' ) {
        return new WP_Error( 'dom_missing_document', 'Не найдена страница документа ' . $slug );
    }
    if ( get_post_meta( $id, '_dom_legal_imported', true ) ) {
        return true;
    }
    if ( trim( $post->post_content ) === '' ) {
        $content = dom_fond_legal_defaults()[ $slug ] ?? '';
        if ( $content === '' ) {
            return new WP_Error( 'dom_missing_source', 'В сборке отсутствует исходный текст ' . $slug );
        }
        $result = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $content ) ), true );
        if ( is_wp_error( $result ) ) {
            return $result;
        }
    }
    update_post_meta( $id, '_dom_legal_imported', 1 );
    return true;
}

// A theme-only FTP upgrade can initialize a document from its edit screen.
add_action( 'load-post.php', function () {
    $id = absint( $_GET['post'] ?? 0 );
    $slug = array_search( $id, get_option( 'dom_fond_pages', array() ), true );
    if ( $slug && current_user_can( 'edit_post', $id ) ) {
        $result = dom_fond_seed_document( $id, $slug );
        if ( is_wp_error( $result ) ) {
            wp_die( esc_html( $result->get_error_message() ) );
        }
    }
} );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    WP_CLI::add_command( 'dom-fond seed-legal', function () {
        foreach ( get_option( 'dom_fond_pages', array() ) as $slug => $id ) {
            $result = dom_fond_seed_document( $id, $slug );
            if ( is_wp_error( $result ) ) {
                WP_CLI::error( $result->get_error_message() );
            }
        }
        WP_CLI::success( 'Юридические страницы готовы к редактированию.' );
    } );
}

// Use rendered heading text (including links and emphasis), and retain the
// original section anchors even when the editor renames or moves a group.
function dom_fond_policy_contents( $html ) {
    $scan = new WP_HTML_Tag_Processor( $html );
    $reserved = array();
    $used = array();
    while ( $scan->next_tag() ) {
        $id = $scan->get_attribute( 'id' );
        if ( is_string( $id ) ) {
            $reserved[ $id ] = true;
            if ( ! in_array( $scan->get_tag(), array( 'SECTION', 'H2' ), true ) ) {
                $used[ $id ] = true;
            }
        }
    }

    $tags = new WP_HTML_Tag_Processor( $html );
    $links = array();
    $section_id = '';
    $sequence = 0;
    while ( $tags->next_tag( array( 'tag_closers' => 'visit' ) ) ) {
        $tag = $tags->get_tag();
        if ( $tag === 'SECTION' ) {
            $section_id = $tags->is_tag_closer() ? '' : (string) $tags->get_attribute( 'id' );
            // Duplicating a group in the editor can also duplicate its anchor.
            if ( $section_id !== '' && isset( $used[ $section_id ] ) ) {
                $tags->remove_attribute( 'id' );
                $section_id = '';
            }
            if ( $section_id !== '' ) {
                $tags->set_attribute( 'tabindex', '-1' );
                $used[ $section_id ] = true;
            }
        }
        if ( $tag !== 'H2' || $tags->is_tag_closer() ) {
            continue;
        }
        $id = (string) $tags->get_attribute( 'id' );
        if ( $id === '' && $section_id !== '' ) {
            $id = $section_id;
        } elseif ( $id === '' || isset( $used[ $id ] ) ) {
            do {
                $id = 'legal-section-' . ++$sequence;
            } while ( isset( $reserved[ $id ] ) );
            $tags->set_attribute( 'id', $id );
        }
        if ( $id !== $section_id ) {
            $tags->set_attribute( 'tabindex', '-1' );
        }
        $section_id = '';
        $used[ $id ] = true;
        $label = '';
        while ( $tags->next_token() ) {
            if ( $tags->get_tag() === 'H2' && $tags->is_tag_closer() ) {
                break;
            }
            if ( $tags->get_token_type() === '#text' ) {
                $label .= $tags->get_modifiable_text();
            } elseif ( $tags->get_tag() === 'BR' ) {
                $label .= ' ';
            }
        }
        if ( trim( $label ) !== '' ) {
            $links[ $id ] = trim( $label );
        }
    }
    return array( $tags->get_updated_html(), $links );
}
