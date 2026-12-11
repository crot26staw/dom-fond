<?php
defined( 'ABSPATH' ) || exit;
$photos = array_values( array_filter( array_column( $values['gallery'], 'photo' ) ) );
$count = count( $photos );
$columns = max( 4, (int) ceil( $count / 3 ) );
?>
<section class="stories" aria-labelledby="stories-title">
    <div class="stories-scene scene">
        <?php if ( $photos ) : ?>
            <div class="stories-gallery" data-reveal aria-hidden="true">
                <?php for ( $row = 0; $row < 3; $row++ ) : ?>
                    <div>
                        <?php for ( $column = 0; $column < $columns; $column++ ) : ?>
                            <img loading="lazy" sizes="(max-width: 599px) 64px, 124px" src="<?php echo esc_url( $photos[ ( $row * $columns + $column ) % $count ] ); ?>" alt="">
                        <?php endfor; ?>
                    </div>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
        <div class="stories-title">
            <p class="eyebrow" data-reveal><span class="stories-desktop-label"><?php echo esc_html( $values['eyebrow'] ); ?></span><span class="stories-mobile-label"><?php echo esc_html( $values['eyebrow_mobile'] ); ?></span></p>
            <h2 data-reveal id="stories-title"><?php echo dom_fond_title( $values['title'], 'stories-mobile-break' ); ?></h2>
        </div>
        <?php if ( $values['cards'] ) : ?>
            <div class="story-cards" data-reveal>
                <?php foreach ( $values['cards'] as $card ) :
                    $name = trim( preg_replace( '/\s+/u', ' ', $card['title'] ) );
                    ?>
                    <article class="story-card">
                        <div class="story-card-face">
                            <?php if ( $card['poster'] ) : ?>
                                <img class="story-poster" loading="lazy" sizes="(max-width: 599px) min(320px, 100vw - 48px), min(550px, 100vw - 48px)" src="<?php echo esc_url( $card['poster'] ); ?>" alt="">
                            <?php endif; ?>
                            <div class="story-caption">
                                <h3><?php echo dom_fond_lines( $card['title'] ); ?></h3>
                                <p><?php echo dom_fond_lines( $card['description'] ); ?></p>
                            </div>
                            <?php if ( $card['video'] ) : ?>
                                <button class="story-play" type="button" data-story-play data-video-src="<?php echo esc_url( $card['video'] ); ?>" data-video-title="<?php echo esc_attr( 'Видео — ' . $name ); ?>" aria-label="<?php echo esc_attr( $card['video_label'] ?: 'Смотреть видео — ' . $name ); ?>" aria-haspopup="dialog" aria-controls="story-dialog">
                                    <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/stories-play.svg' ) ); ?>" alt="" width="24" height="24">
                                </button>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
