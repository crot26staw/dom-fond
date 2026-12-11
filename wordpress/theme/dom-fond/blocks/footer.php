<?php
defined( 'ABSPATH' ) || exit;
require_once __DIR__ . '/shared-links.php';
$header = dom_fond_block_values( 'header' );
$email = is_email( $values['email'] );
$pages = get_option( 'dom_fond_pages', array() );
?>
<footer class="landing landing-footer scene" aria-label="Контакты и реквизиты фонда">
    <?php if ( $values['background'] ) : ?>
        <img class="scene-image footer-backdrop" loading="lazy" src="<?php echo esc_url( $values['background'] ); ?>" alt="">
    <?php endif; ?>
    <div class="footer-grid">
        <div class="footer-brand" data-reveal>
            <a class="footer-logo" href="<?php echo esc_url( dom_fond_home_link( 'top' ) ); ?>" aria-label="Фонд ДОМ — начало страницы">
                <span class="footer-window" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                <img class="footer-logo-right" src="<?php echo esc_url( dom_fond_asset( 'src/assets/footer-vector.svg' ) ); ?>" alt="">
                <img class="footer-logo-left" src="<?php echo esc_url( dom_fond_asset( 'src/assets/footer-vector1.svg' ) ); ?>" alt="">
                <img class="footer-wordmark" src="<?php echo esc_url( dom_fond_asset( 'src/assets/footer-vector2.svg' ) ); ?>" alt="">
            </a>
            <p><?php echo dom_fond_lines( $values['organization'] ); ?></p>
        </div>
        <nav class="footer-nav" data-reveal aria-label="О фонде">
            <span><?php echo esc_html( $values['nav_title'] ); ?></span>
            <?php dom_fond_menu_links( $header['navigation'] ); ?>
        </nav>
        <div class="footer-nav" data-reveal>
            <span><?php echo esc_html( $values['support_title'] ); ?></span>
            <?php foreach ( array( $values['donate_link'], $values['support_link'] ) as $label ) : ?>
                <?php if ( $label !== '' ) : ?>
                    <button type="button" data-dialog="donate"><?php echo esc_html( $label ); ?></button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <address class="footer-nav" data-reveal>
            <span><?php echo esc_html( $values['contacts_title'] ); ?></span>
            <?php if ( $email ) : ?>
                <a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
            <?php endif; ?>
            <?php if ( $values['telegram_label'] !== '' && esc_url( $values['telegram_url'] ) ) : ?>
                <a href="<?php echo esc_url( $values['telegram_url'] ); ?>"><?php echo esc_html( $values['telegram_label'] ); ?></a>
            <?php endif; ?>
            <p><?php echo dom_fond_lines( $values['address'] ); ?></p>
        </address>
        <div class="footer-actions">
            <?php if ( $header['donate_button'] !== '' ) : ?>
                <button class="pill pill-accent" data-reveal type="button" data-dialog="donate"><?php echo esc_html( $header['donate_button'] ); ?></button>
            <?php endif; ?>
            <div class="footer-social-block">
                <div class="footer-social" data-reveal><?php dom_fond_contact_icons( $values ); ?></div>
                <?php if ( $values['instagram_note'] !== '' ) : ?>
                    <p class="footer-instagram-note" data-reveal><?php echo esc_html( $values['instagram_note'] ); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="footer-bank" data-reveal><p><?php echo dom_fond_lines( $values['bank'] ); ?></p></div>
        <div class="footer-correspondent" data-reveal><p><?php echo dom_fond_lines( $values['correspondent'] ); ?></p></div>
        <div class="footer-company" data-reveal><p><?php echo dom_fond_lines( $values['registration'] ); ?></p></div>
        <div class="footer-legal" data-reveal>
            <?php foreach ( array( 'personal-data', 'offer', 'user-agreement', 'privacy-policy' ) as $document ) :
                $id = $pages[ $document ] ?? 0;
                if ( ! $id || get_post_status( $id ) !== 'publish' ) {
                    continue;
                }
                ?>
                <a href="<?php echo esc_url( get_permalink( $id ) ); ?>" <?php if ( $document === 'privacy-policy' ) echo 'data-privacy-policy'; ?>><?php echo esc_html( get_the_title( $id ) ); ?></a>
            <?php endforeach; ?>
            <span class="studio-credit" role="img" aria-label="Разработано в alta"></span>
        </div>
    </div>
</footer>
