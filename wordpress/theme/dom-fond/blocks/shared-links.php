<?php
defined( 'ABSPATH' ) || exit;

function dom_fond_menu_links( $items, $pills = false ) {
    foreach ( $items as $item ) {
        $target = trim( $item['target'] );
        if ( str_starts_with( $target, '#' ) ) {
            $target = dom_fond_home_link( substr( $target, 1 ) );
        } elseif ( str_starts_with( $target, '/' ) && ! str_starts_with( $target, '//' ) ) {
            $target = home_url( $target );
        }
        $href = esc_url( $target );
        if ( $href && $item['label'] !== '' ) {
            ?>
            <a <?php if ( $pills ) echo 'class="pill pill-outline" data-reveal'; ?> href="<?php echo $href; ?>"><?php echo esc_html( $item['label'] ); ?></a>
            <?php
        }
    }
}

function dom_fond_contact_icons( $footer ) {
    $icons = array(
        array( 'ВКонтакте', dom_fond_asset( 'src/assets/footer-icn-vk.svg' ), $footer['vk_url'] ),
        array( 'Instagram', dom_fond_asset( 'src/assets/footer-icn-inst.svg' ), $footer['instagram_url'] ),
        array( 'Telegram', dom_fond_asset( 'src/assets/footer-icn-telegram.svg' ), $footer['telegram_url'] ),
    );
    foreach ( $icons as list( $name, $icon, $url ) ) {
        $href = esc_url( $url );
        if ( $href ) {
            ?><a href="<?php echo $href; ?>"><?php
        }
        ?><img src="<?php echo esc_url( $icon ); ?>" alt="<?php echo esc_attr( $name ); ?>" width="44" height="44"><?php
        if ( $href ) {
            ?></a><?php
        }
    }
}
