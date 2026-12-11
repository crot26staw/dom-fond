<?php defined( 'ABSPATH' ) || exit; ?>
<section class="programs" id="programs" aria-labelledby="programs-title">
    <div class="programs-scene scene">
        <div class="room-view programs-room" aria-hidden="true"></div>
        <div class="programs-curtain" aria-hidden="true">
            <img class="scene-image programs-backdrop" src="<?php echo esc_url( dom_fond_asset( 'src/assets/programs.webp' ) ); ?>" alt="">
        </div>
        <div class="programs-title">
            <p class="eyebrow"><?php echo esc_html( $values['eyebrow'] ); ?></p>
            <h2 id="programs-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
        </div>
        <p class="programs-intro"><?php echo dom_fond_lines( $values['intro'] ); ?></p>
        <?php if ( $values['cards'] ) : ?>
            <div class="programs-gallery" data-programs-gallery role="region" aria-label="Галерея программ" tabindex="0">
                <div class="programs-cards" data-reveal-group>
                    <?php foreach ( $values['cards'] as $index => $card ) : ?>
                        <article class="program-card<?php if ( $index === 2 ) echo ' program-card-special-needs'; ?>" data-reveal>
                            <div class="program-card-media">
                                <?php if ( $card['image'] || $card['image_mobile'] ) : ?>
                                    <picture>
                                        <?php if ( $card['image_mobile'] ) : ?>
                                            <source media="(max-width: 599px)" srcset="<?php echo esc_url( $card['image_mobile'] ); ?>">
                                        <?php endif; ?>
                                        <img sizes="(max-width: 599px) min(310px, 100vw - 56px), (max-width: 1199px) min(460px, 75vw), 680px" src="<?php echo esc_url( $card['image'] ?: $card['image_mobile'] ); ?>" alt="">
                                    </picture>
                                <?php endif; ?>
                            </div>
                            <div class="program-copy">
                                <h3><?php echo esc_html( $card['title'] ); ?></h3>
                                <p><?php echo dom_fond_lines( $card['description'] ); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
