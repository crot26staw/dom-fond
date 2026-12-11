<?php defined( 'ABSPATH' ) || exit; ?>
<section class="faq light-section" id="faq" aria-labelledby="faq-title">
    <div class="section-title">
        <p class="eyebrow" data-reveal><?php echo esc_html( $values['eyebrow'] ); ?></p>
        <h2 data-reveal id="faq-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
    </div>
    <div class="faq-list">
        <?php foreach ( $values['items'] as $index => $item ) : ?>
            <details class="faq-item" data-reveal name="dom-faq"<?php if ( $index === 0 ) echo ' open'; ?>>
                <summary><?php echo esc_html( $item['question'] ); ?><span aria-hidden="true"></span></summary>
                <p class="body-copy"><?php echo dom_fond_lines( $item['answer'] ); ?></p>
            </details>
        <?php endforeach; ?>
    </div>
</section>
