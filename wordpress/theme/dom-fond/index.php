<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
wp_body_open();
$entry = dom_fond_entry();
if ( isset( dom_fond_entries()[ $entry ] ) ) {
    dom_fond_render_entry( $entry );
} elseif ( is_404() ) {
    ?>
    <main><h1>Страница не найдена</h1><a href="<?php echo esc_url( home_url( '/' ) ); ?>">На главную</a></main>
    <?php
} else {
    while ( have_posts() ) {
        the_post();
        the_title( '<h1>', '</h1>' );
        the_content();
    }
}
wp_footer();
?>
</body>
</html>
