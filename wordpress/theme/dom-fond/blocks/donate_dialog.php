<?php
defined( 'ABSPATH' ) || exit;

$positive_amount = [ 'options' => [ 'min_range' => 1 ] ];
$start_amount = filter_var( $values['start_amount'], FILTER_VALIDATE_INT, $positive_amount );
$back_icon = dom_fond_asset( 'src/assets/donate-dialog-flowbite-arrow-left-outline.svg' );
?>
<dialog class="story-dialog" id="story-dialog" aria-label="Видео" data-lenis-prevent>
    <button class="story-close" type="button" aria-label="Закрыть видео" autofocus>
        <img src="<?php echo esc_url( $back_icon ); ?>" alt="" width="44" height="44" />
    </button>
    <video data-reveal controls playsinline preload="none"></video>
    <p class="story-video-error" hidden><?php echo esc_html( $values['video_error'] ); ?></p>
</dialog>
<dialog class="landing landing-dialog" id="action-dialog" aria-labelledby="dialog-title" data-lenis-prevent>
    <?php if ( $values['background'] ) : ?>
        <video class="scene-image form-background-video" src="<?php echo esc_url( $values['background'] ); ?>"
            <?php if ( $values['background_poster'] ) : ?>poster="<?php echo esc_url( $values['background_poster'] ); ?>"<?php endif; ?>
            preload="none" muted loop playsinline aria-hidden="true" tabindex="-1"></video>
    <?php elseif ( $values['background_poster'] ) : ?>
        <img class="scene-image" src="<?php echo esc_url( $values['background_poster'] ); ?>" alt="" />
    <?php endif; ?>
    <img class="scene-image" src="<?php echo esc_url( dom_fond_asset( 'src/assets/donate-dialog-pop-up1.webp' ) ); ?>" alt="" />
    <div class="dialog-veil" aria-hidden="true"></div>
    <a class="dialog-brand" data-reveal href="<?php echo esc_url( dom_fond_home_link( 'top' ) ); ?>" aria-label="Фонд ДОМ — начало страницы">
        <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/header-logo.svg' ) ); ?>" alt="" width="178" height="44" />
    </a>
    <div class="dialog-caption" data-reveal data-donate-caption>
        <strong><?php echo dom_fond_lines( $values['caption'] ); ?></strong>
        <div>
            <?php foreach ( preg_split( '/\R/u', $values['caption_lines'], -1, PREG_SPLIT_NO_EMPTY ) as $line ) : ?>
                <p><?php echo esc_html( $line ); ?></p>
            <?php endforeach; ?>
        </div>
    </div>
    <?php if ( $values['video'] ) : ?>
        <button class="dialog-poster" data-reveal type="button" data-video="donation"
            data-video-src="<?php echo esc_url( $values['video'] ); ?>" data-video-title="<?php echo esc_attr( $values['video_title'] ); ?>"
            aria-label="<?php echo esc_attr( 'Воспроизвести: ' . $values['video_title'] ); ?>" aria-haspopup="dialog" aria-controls="story-dialog">
            <?php if ( $values['poster'] ) : ?><img class="scene-image" src="<?php echo esc_url( $values['poster'] ); ?>" alt="" /><?php endif; ?>
            <span><img src="<?php echo esc_url( dom_fond_asset( 'src/assets/donate-dialog-play-arrow.svg' ) ); ?>" alt="" width="24" height="24" /></span>
        </button>
    <?php endif; ?>
    <div class="dialog-layout">
        <button class="dialog-back" type="button" data-dialog-close aria-label="Закрыть окно">
            <img src="<?php echo esc_url( $back_icon ); ?>" alt="" width="44" height="44" />
        </button>
        <div data-reveal data-dialog-panel></div>
    </div>
</dialog>
<template id="donate">
    <form method="dialog" class="dialog-form" data-static-form>
        <div class="dialog-form-top">
            <h2 id="dialog-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
            <div class="dialog-fields">
                <input class="dialog-field" name="email" type="email" aria-label="<?php echo esc_attr( $values['email_label'] ); ?>" placeholder="<?php echo esc_attr( $values['email_label'] ); ?>" autocomplete="email" required />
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
                <div class="donation-impact">
                    <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/donate-dialog-group.svg' ) ); ?>" alt="" width="28" height="28" />
                    <div><p><?php echo esc_html( $values['impact_value'] ); ?></p><p class="body-copy"><?php echo dom_fond_lines( $values['impact_text'] ); ?></p></div>
                </div>
            </div>
        </div>
        <div class="dialog-form-bottom">
            <div class="dialog-consents">
                <label><input type="checkbox" name="privacy-consent" required /><?php echo dom_fond_lines( $values['privacy'] ); ?></label>
                <label><input type="checkbox" name="adult" required /><?php echo esc_html( $values['adult'] ); ?></label>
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
                <p class="form-message" role="status" hidden><?php echo esc_html( $values['unavailable'] ); ?></p>
            </div>
        </div>
    </form>
</template>
