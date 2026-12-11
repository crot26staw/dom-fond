<?php
defined( 'ABSPATH' ) || exit;
the_post();
$is_policy = $entry === 'privacy-policy';
$title = get_the_title();
$content = get_the_content();
// Keep the previous public text during a theme-only upgrade until the first edit.
if ( $content === '' && ! is_preview() && ! get_post_meta( get_the_ID(), '_dom_legal_imported', true ) ) {
    $content = dom_fond_legal_defaults()[ $entry ] ?? '';
}
$content = apply_filters( 'the_content', $content );
$contents = array();
if ( $is_policy ) {
    list( $content, $contents ) = dom_fond_policy_contents( $content );
}
?>
<div class="page-viewport">
    <div class="page-scroll" role="region" aria-label="Страница фонда" tabindex="0">
        <main class="landing" data-landing>
            <?php dom_fond_render_block( 'header' ); ?>
            <section class="legal-page" aria-labelledby="document-title">
                <header class="legal-heading">
                    <a href="<?php echo esc_url( dom_fond_home_link( 'faq' ) ); ?>">Есть вопросы?<br>Найдите ответы здесь</a>
                    <h1 id="document-title"><?php
                    if ( $is_policy && str_contains( $title, ' ' ) ) {
                        list( $first, $rest ) = explode( ' ', $title, 2 );
                        echo esc_html( $first ) . ' <span>' . esc_html( $rest ) . '</span>';
                    } else {
                        echo esc_html( $title );
                    }
                    ?></h1>
                </header>
                <div class="legal-layout<?php echo $is_policy ? '' : ' legal-layout-pending'; ?>">
                    <?php if ( $contents ) : ?>
                        <nav class="legal-contents" aria-label="Содержание политики">
                            <?php foreach ( $contents as $id => $label ) : ?>
                                <a href="#<?php echo esc_attr( rawurlencode( (string) $id ) ); ?>"<?php if ( $id === array_key_first( $contents ) ) echo ' aria-current="location"'; ?>><?php echo esc_html( $label ); ?></a>
                            <?php endforeach; ?>
                        </nav>
                    <?php endif; ?>
                    <div class="<?php echo $is_policy ? 'legal-text' : 'legal-document-body'; ?>"><?php echo $content; ?></div>
                </div>
            </section>
        </main>
        <?php dom_fond_render_block( 'footer' ); ?>
    </div>
</div>
<?php
dom_fond_render_block( 'donate_dialog' );
dom_fond_render_block( 'help_dialog' );
