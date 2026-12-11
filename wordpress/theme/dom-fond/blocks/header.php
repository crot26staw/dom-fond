<?php
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/shared-links.php';
$footer = dom_fond_block_values( 'footer' );
$email = is_email( $footer['email'] );
?>
<?php if ( $values['music'] ) : ?>
    <audio id="background-music" src="<?php echo esc_url( $values['music'] ); ?>" preload="none"></audio>
<?php endif; ?>
<header class="landing-header">
    <nav class="landing-nav" data-reveal-group aria-label="Главная навигация">
        <?php dom_fond_menu_links( $values['navigation'], true ); ?>
    </nav>
    <a class="landing-logo" data-reveal href="<?php echo esc_url( dom_fond_home_link( 'top' ) ); ?>" aria-label="Фонд ДОМ — начало страницы">
        <?php if ( $values['logo'] || $values['logo_compact'] ) : ?>
            <picture>
                <?php if ( $values['logo_compact'] ) : ?>
                    <source media="(max-width: 1199px)" srcset="<?php echo esc_url( $values['logo_compact'] ); ?>" width="130" height="32">
                <?php endif; ?>
                <img src="<?php echo esc_url( $values['logo'] ?: $values['logo_compact'] ); ?>" alt="" width="178" height="44">
            </picture>
        <?php else : ?>
            <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
        <?php endif; ?>
    </a>
    <div class="landing-actions" data-reveal-group>
        <?php if ( $values['music'] ) : ?>
            <button class="pill pill-sound" data-reveal type="button" aria-label="Фоновая музыка" aria-controls="background-music" aria-pressed="false">
                <img class="sound-off" src="<?php echo esc_url( dom_fond_asset( 'src/assets/music-off.svg' ) ); ?>" alt="" width="24" height="18">
                <img class="sound-on" src="<?php echo esc_url( dom_fond_asset( 'src/assets/music.svg' ) ); ?>" alt="" width="24" height="18">
            </button>
        <?php endif; ?>
        <?php if ( $values['help_button'] !== '' ) : ?>
            <button class="pill pill-white" data-reveal type="button" data-dialog="request-help"><?php echo esc_html( $values['help_button'] ); ?></button>
        <?php endif; ?>
        <?php if ( $values['donate_button'] !== '' ) : ?>
            <button class="pill pill-accent" data-reveal type="button" data-dialog="donate"><?php echo esc_html( $values['donate_button'] ); ?></button>
        <?php endif; ?>
        <details class="landing-menu" data-lenis-prevent>
            <summary data-reveal aria-label="Меню"><img src="<?php echo esc_url( dom_fond_asset( 'src/assets/program-menu.svg' ) ); ?>" alt="" width="24" height="24"></summary>
            <nav class="compact-menu" aria-label="Навигация по фонду">
                <div class="compact-menu-links"><?php dom_fond_menu_links( $values['navigation'] ); ?></div>
                <div class="compact-menu-contact">
                    <?php if ( $email ) : ?>
                        <a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
                    <?php endif; ?>
                    <div class="footer-social"><?php dom_fond_contact_icons( $footer ); ?></div>
                </div>
                <div class="compact-menu-actions">
                    <?php if ( $values['help_button'] !== '' ) : ?>
                        <button class="pill pill-white" type="button" data-dialog="request-help"><?php echo esc_html( $values['help_button'] ); ?></button>
                    <?php endif; ?>
                    <?php if ( $values['donate_button'] !== '' ) : ?>
                        <button class="pill pill-accent" type="button" data-dialog="donate"><?php echo esc_html( $values['donate_button'] ); ?></button>
                    <?php endif; ?>
                </div>
            </nav>
        </details>
    </div>
</header>
