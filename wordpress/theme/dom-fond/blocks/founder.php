<?php defined( 'ABSPATH' ) || exit; ?>
<section class="founder scene" id="foundation" aria-labelledby="founder-title">
    <?php if ( $values['background'] ) : ?>
        <img class="scene-image" loading="lazy" src="<?php echo esc_url( $values['background'] ); ?>" alt="">
    <?php endif; ?>
    <div class="founder-copy">
        <p class="founder-intro" data-reveal><?php echo dom_fond_lines( $values['intro'] ); ?><?php if ( $values['detail'] ) : ?><span class="founder-detail"> <?php echo dom_fond_lines( $values['detail'] ); ?></span><?php endif; ?></p>
        <div class="section-title">
            <p class="eyebrow" data-reveal><?php echo esc_html( $values['eyebrow'] ); ?></p>
            <h2 data-reveal id="founder-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
        </div>
    </div>
    <?php if ( $values['portrait'] ) : ?>
        <img class="founder-portrait" data-reveal loading="lazy" src="<?php echo esc_url( $values['portrait'] ); ?>" alt="">
    <?php endif; ?>
    <blockquote data-reveal><?php echo dom_fond_lines( $values['quote'] ); ?></blockquote>
</section>
