<?php
defined( 'ABSPATH' ) || exit;
$cards = $values['cards'];
$positions = array(
    '--angle:-4deg; --slot:348.721',
    '--angle:2deg; --slot:336.065',
    '--angle:-2deg; --slot:336.065',
    '--angle:0deg; --slot:323',
);
?>
<section class="numbers light-section" aria-labelledby="numbers-title"<?php if ( $cards ) echo ' data-numbers'; ?><?php if ( count( $cards ) > 4 ) echo ' data-numbers-rail'; ?>>
    <div class="numbers-scene">
        <div class="section-title">
            <p class="eyebrow" data-reveal><?php echo esc_html( $values['eyebrow'] ); ?></p>
            <h2 data-reveal id="numbers-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
        </div>
        <?php if ( $values['image'] ) : ?>
            <div class="numbers-house"><img data-reveal loading="lazy" src="<?php echo esc_url( $values['image'] ); ?>" alt="" /></div>
        <?php endif; ?>
        <?php if ( $cards ) : ?>
            <div class="number-cards-viewport" role="region" aria-label="Показатели фонда">
                <ol class="number-cards" data-reveal-group>
                    <?php foreach ( $cards as $index => $card ) : ?>
                        <li style="<?php echo esc_attr( $positions[ $index % count( $positions ) ] ); ?>">
                            <div class="number-card" data-reveal>
                                <span><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
                                <div>
                                    <?php if ( '' !== $card['prefix'] ) : ?>
                                        <p class="number-prefix"><?php echo esc_html( $card['prefix'] ); ?></p>
                                    <?php endif; ?>
                                    <p class="number-value"><?php echo esc_html( $card['amount'] ); ?></p>
                                    <p class="body-copy"><?php echo dom_fond_lines( $card['copy'] ); ?></p>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        <?php endif; ?>
    </div>
</section>
