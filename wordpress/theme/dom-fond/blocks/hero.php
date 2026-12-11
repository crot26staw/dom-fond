<?php defined( 'ABSPATH' ) || exit; ?>
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-scene scene">
        <div class="hero-camera" data-reveal>
            <picture>
                <source media="(max-width: 599px)" srcset="<?php echo esc_url( dom_fond_asset( 'src/assets/hero-scroll-poster-mobile.webp' ) ); ?>">
                <img class="scene-image hero-poster" src="<?php echo esc_url( dom_fond_asset( 'src/assets/hero-scroll-poster.webp' ) ); ?>" alt="" fetchpriority="high">
            </picture>
            <picture>
                <source media="(max-width: 599px)" srcset="<?php echo esc_url( dom_fond_asset( 'src/assets/hero-window-mobile.webp' ) ); ?>">
                <img class="scene-image hero-window-still" src="<?php echo esc_url( dom_fond_asset( 'src/assets/hero-window.webp' ) ); ?>" alt="">
            </picture>
            <video class="scene-image hero-film hero-video" preload="auto" muted playsinline aria-hidden="true"></video>
            <canvas class="scene-image hero-film hero-frames" aria-hidden="true"></canvas>
        </div>
        <div class="hero-window" aria-hidden="true"><div class="room-view hero-window-room"></div></div>
        <div class="hero-title">
            <div class="hero-copy">
                <h1 class="hero-text-heading" data-reveal id="hero-title"><?php echo dom_fond_title( $values['title'] ); ?></h1>
                <p data-reveal><?php echo esc_html( $values['subtitle'] ); ?></p>
            </div>
            <div class="hero-actions">
                <button class="pill pill-accent" data-reveal type="button" data-dialog="donate"><?php echo esc_html( $values['donate_button'] ); ?></button>
                <button class="pill pill-white" data-reveal type="button" data-dialog="request-help"><?php echo esc_html( $values['help_button'] ); ?></button>
            </div>
        </div>
    </div>
    <div class="hero-intro" data-hero-intro aria-hidden="true">
        <div class="intro-logo">
            <img class="intro-hand intro-hand-left" src="<?php echo esc_url( dom_fond_asset( 'src/assets/preloader-hand-right.svg' ) ); ?>" width="51" height="83" alt="">
            <img class="intro-hand intro-hand-right" src="<?php echo esc_url( dom_fond_asset( 'src/assets/preloader-hand-right.svg' ) ); ?>" width="51" height="83" alt="">
            <img class="intro-house" src="<?php echo esc_url( dom_fond_asset( 'src/assets/preloader-wordmark.svg' ) ); ?>" width="368" height="75" alt="">
            <img class="intro-wordmark" src="<?php echo esc_url( dom_fond_asset( 'src/assets/preloader-wordmark.svg' ) ); ?>" width="368" height="75" alt="">
            <span class="intro-window"><i></i><i></i><i></i><i></i></span>
        </div>
        <p class="intro-sound" data-reveal>
            <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/preloader-headphones.svg' ) ); ?>" width="20" height="21" alt="">
            <span><?php echo dom_fond_lines( $values['sound_hint'] ); ?></span>
        </p>
    </div>
</section>
