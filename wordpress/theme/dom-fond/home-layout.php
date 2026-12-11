<?php defined( 'ABSPATH' ) || exit; ?>
<div class="page-viewport">
    <div class="page-scroll" role="region" aria-label="Страница фонда" tabindex="0">
        <main class="landing" data-landing id="top">
            <span class="viewport-measure" aria-hidden="true"></span>
            <?php
            foreach ( dom_fond_blocks() as $slug => $block ) {
                if ( $slug === 'footer' ) {
                    break;
                }
                dom_fond_render_block( $slug );
            }
            ?>
        </main>
        <?php dom_fond_render_block( 'footer' ); ?>
    </div>
</div>
<?php
dom_fond_render_block( 'donate_dialog' );
dom_fond_render_block( 'help_dialog' );
