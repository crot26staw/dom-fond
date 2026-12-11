<?php
defined( 'ABSPATH' ) || exit;
$steps = $values['steps'];
?>
<section class="about light-section" aria-labelledby="about-title"<?php if ( $steps ) echo ' data-about'; ?>>
    <div class="about-scene">
        <div class="section-title">
            <p class="eyebrow" data-reveal><?php echo esc_html( $values['eyebrow'] ); ?></p>
            <h2 data-reveal id="about-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
        </div>
        <?php if ( $steps ) : ?>
            <div class="about-layout">
                <div class="about-steps" role="group" aria-label="Как работает целевой капитал">
                    <?php foreach ( $steps as $index => $step ) : ?>
                        <button data-reveal type="button" aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="about-details"><?php echo esc_html( $step['title'] ); ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="about-art" data-reveal aria-hidden="true">
                    <div class="about-ring"></div>
                    <div class="about-ring about-ring-progress"></div>
                    <?php foreach ( $steps as $index => $step ) : ?>
                        <?php if ( $step['image'] ) : ?>
                            <img class="about-illustration" data-step-art src="<?php echo esc_url( $step['image'] ); ?>" alt=""<?php if ( $index ) echo ' aria-hidden="true"'; ?> />
                        <?php else : ?>
                            <span class="about-illustration" data-step-art<?php if ( $index ) echo ' aria-hidden="true"'; ?>></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <div class="about-details" data-reveal id="about-details" aria-live="polite" aria-atomic="true">
                    <?php foreach ( $steps as $index => $step ) : ?>
                        <div class="about-panel" data-step-copy<?php if ( $index ) echo ' aria-hidden="true"'; ?>>
                            <p class="about-step-title"><?php echo esc_html( $step['title'] ); ?></p>
                            <p class="body-copy"><?php echo dom_fond_lines( $step['copy'] ); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
