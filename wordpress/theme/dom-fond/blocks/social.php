<?php
defined( 'ABSPATH' ) || exit;

$background = dom_fond_background_properties( 'background-image', $values['background'] ); ?>
<section class="social" id="social" aria-labelledby="social-title" style="<?php echo esc_attr( $background ); ?>">
    <div class="section-title">
        <h2 data-reveal id="social-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
        <p class="body-copy" data-reveal><?php echo dom_fond_lines( $values['description'] ); ?></p>
    </div>
    <ul class="social-list">
        <?php foreach ( $values['profiles'] as $profile ) :
            $url = esc_url( $profile['url'], [ 'https', 'http' ] );
            $icon = $profile['icon'] ?: $profile['compact_icon'];
            ?>
            <li data-reveal>
                <a<?php if ( $url ) : ?> href="<?php echo $url; ?>"<?php endif; ?>>
                    <div><strong><?php echo esc_html( $profile['name'] ); ?></strong><span><?php echo esc_html( $profile['handle'] ); ?></span></div>
                    <?php if ( $icon ) : ?>
                        <picture>
                            <?php if ( $profile['compact_icon'] ) : ?>
                                <source media="(max-width: 1199px)" srcset="<?php echo esc_url( $profile['compact_icon'] ); ?>" />
                            <?php endif; ?>
                            <img src="<?php echo esc_url( $icon ); ?>" alt="" width="56" height="56" />
                        </picture>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
