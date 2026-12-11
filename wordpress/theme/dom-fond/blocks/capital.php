<?php defined( 'ABSPATH' ) || exit; ?>
<section class="capital light-section" id="endowment" aria-labelledby="capital-title">
    <?php if ( $values['image'] || $values['image_small'] ) : ?>
        <picture class="capital-art" data-reveal>
            <?php if ( $values['image_small'] ) : ?>
                <source media="(max-width: 1199px)" srcset="<?php echo esc_url( $values['image_small'] ); ?>" />
            <?php endif; ?>
            <img loading="lazy" src="<?php echo esc_url( $values['image'] ?: $values['image_small'] ); ?>" alt="" />
        </picture>
    <?php endif; ?>
    <div class="section-title">
        <h2 data-reveal id="capital-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
        <p class="body-copy" data-reveal><?php echo dom_fond_lines( $values['description'] ); ?></p>
    </div>
    <div class="capital-total">
        <p class="capital-value" data-capital-value><span class="capital-value-source"><?php echo esc_html( $values['amount'] ); ?></span></p>
        <p class="capital-label" data-reveal><?php echo esc_html( $values['caption'] ); ?></p>
        <p class="capital-note" data-reveal><?php echo dom_fond_lines( $values['note'] ); ?></p>
    </div>
    <?php if ( '' !== $values['cta'] ) : ?>
        <button class="pill pill-accent" data-reveal type="button" data-dialog="donate"><?php echo esc_html( $values['cta'] ); ?></button>
    <?php endif; ?>
</section>
