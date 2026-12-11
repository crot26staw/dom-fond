<?php
defined( 'ABSPATH' ) || exit;

$positive_amount = [ 'options' => [ 'min_range' => 1 ] ];
$start_amount = filter_var( $values['start_amount'], FILTER_VALIDATE_INT, $positive_amount );
?>
<section class="donation" id="donation" data-donation-scene aria-labelledby="donation-intro-title">
    <div class="donation-scene">
        <div class="donation-intro light-section">
            <div class="section-title">
                <h2 data-reveal id="donation-intro-title"><?php echo dom_fond_title( $values['intro'] ); ?></h2>
            </div>
            <div class="donation-poster" data-reveal>
                <?php if ( $values['poster'] ) : ?>
                    <img loading="lazy" sizes="min(294px, 100vw)" src="<?php echo esc_url( $values['poster'] ); ?>" alt="" />
                <?php endif; ?>
                <?php if ( $values['video'] ) : ?>
                    <button type="button" data-video="donation" data-video-src="<?php echo esc_url( $values['video'] ); ?>"
                        data-video-title="<?php echo esc_attr( $values['video_title'] ); ?>" aria-label="<?php echo esc_attr( 'Воспроизвести: ' . $values['video_title'] ); ?>"
                        aria-haspopup="dialog" aria-controls="story-dialog">
                        <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/donation-play-arrow.svg' ) ); ?>" alt="" width="24" height="24" />
                    </button>
                <?php endif; ?>
            </div>
            <button class="donation-skip pill pill-accent" type="button" data-donation-skip><?php echo esc_html( $values['skip_label'] ); ?></button>
        </div>
        <div class="donation-backdrop" aria-hidden="true">
            <?php if ( $values['background'] ) : ?>
                <video class="scene-image form-background-video" src="<?php echo esc_url( $values['background'] ); ?>"
                    <?php if ( $values['backdrop'] ) : ?>poster="<?php echo esc_url( $values['backdrop'] ); ?>"<?php endif; ?>
                    preload="none" muted loop playsinline tabindex="-1"></video>
            <?php elseif ( $values['backdrop'] ) : ?>
                <img class="scene-image" src="<?php echo esc_url( $values['backdrop'] ); ?>" loading="lazy" alt="" />
            <?php endif; ?>
        </div>
        <div class="donation-panel">
            <form method="dialog" class="donation-form" data-reveal aria-labelledby="donation-form-title" data-static-form>
                <div class="donation-form-copy">
                    <p class="eyebrow"><?php echo esc_html( $values['eyebrow'] ); ?></p>
                    <h3 id="donation-form-title"><?php echo dom_fond_title( $values['title'] ); ?></h3>
                    <p class="body-copy"><?php echo dom_fond_lines( $values['description'] ); ?></p>
                </div>
                <div class="donation-form-controls">
                    <div class="donation-form-fields">
                        <fieldset class="donation-frequency" aria-label="Регулярность пожертвования">
                            <div class="frequency-options">
                                <label><input name="frequency" type="radio" value="once" checked /><?php echo esc_html( $values['once'] ); ?></label>
                                <label><input name="frequency" type="radio" value="monthly" /><?php echo esc_html( $values['monthly'] ); ?></label>
                            </div>
                        </fieldset>
                        <div class="donation-amount">
                            <div><input class="dialog-field" name="amount" value="<?php echo esc_attr( (string) $start_amount ); ?>" type="number" min="1" inputmode="numeric" aria-label="Сумма в рублях" required /><span>₽</span></div>
                            <div class="amount-presets" role="group" aria-label="Предлагаемые суммы">
                                <?php foreach ( $values['presets'] as $preset ) :
                                    $amount = filter_var( $preset['amount'], FILTER_VALIDATE_INT, $positive_amount );
                                    if ( $amount === false ) continue;
                                    ?>
                                    <button type="button" data-amount="<?php echo esc_attr( $amount ); ?>" aria-pressed="<?php echo $amount === $start_amount ? 'true' : 'false'; ?>"><?php echo esc_html( $preset['label'] ?: (string) $amount ); ?></button>
                                <?php endforeach; ?>
                                <button type="button" data-amount="" aria-pressed="<?php echo $start_amount === false ? 'true' : 'false'; ?>"><?php echo esc_html( $values['other'] ); ?></button>
                            </div>
                        </div>
                    </div>
                    <div class="dialog-submit">
                        <button class="pill pill-accent" type="submit"><?php echo esc_html( $values['submit'] ); ?></button>
                        <div class="payment-icons">
                            <span><?php echo esc_html( $values['payment_note'] ); ?></span>
                            <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/donate-dialog-group2.svg' ) ); ?>" alt="Mastercard" width="20" />
                            <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/donate-dialog-cib-visa.svg' ) ); ?>" alt="Visa" width="37" />
                            <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/donate-dialog-thesvg-mir.svg' ) ); ?>" alt="Мир" width="41" />
                            <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/donate-dialog-group4.svg' ) ); ?>" alt="СБП" width="38" />
                        </div>
                        <p class="form-message" role="status" hidden>Оплата пока недоступна.</p>
                    </div>
                </div>
                <div class="donation-hearts" aria-hidden="true">
                    <img class="donation-heart-large" src="<?php echo esc_url( dom_fond_asset( 'src/assets/donation-heart-large.svg' ) ); ?>" alt="" width="94" height="156" />
                    <img class="donation-heart-left" src="<?php echo esc_url( dom_fond_asset( 'src/assets/donation-heart-left.svg' ) ); ?>" alt="" width="23" height="39" />
                    <img class="donation-heart-upper" src="<?php echo esc_url( dom_fond_asset( 'src/assets/donation-heart-upper.svg' ) ); ?>" alt="" width="23" height="39" />
                </div>
            </form>
        </div>
    </div>
</section>
