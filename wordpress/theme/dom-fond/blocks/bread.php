<?php
defined( 'ABSPATH' ) || exit;

$cards = array_values( $values['cards'] );
if ( ! $cards ) {
    return;
}
$paired = count( $cards ) === 2;
?>
<section class="bread" id="projects" <?php if ( $paired ) echo 'data-bread-scene'; ?> aria-label="Проекты фонда">
    <div class="bread-scene" data-reveal>
        <?php foreach ( $cards as $index => $card ) :
            $title_id = [ 'bread-title', 'spiritual-support-title' ][ $index ] ?? 'project-title-' . ( $index + 1 );
            $first_image  = $paired ? $cards[0]['image'] : $card['image'];
            $second_image = $paired ? $cards[1]['image'] : $card['image'];
            $background = dom_fond_background_properties( '--bread-image', $first_image );
            $overlay = dom_fond_background_properties( '--bread-second-image', $second_image );
            $video_title = $card['video_title'] ?: trim( preg_replace( '/\s+/u', ' ', dom_fond_plain_title( $card['title'] ) ) );
            ?>
            <article class="bread-card" style="<?php echo esc_attr( $background . ';' . $overlay ); ?>" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
                <div class="bread-picture" aria-hidden="true"></div>
                <div class="bread-content">
                    <div class="bread-copy section-title">
                        <h2 id="<?php echo esc_attr( $title_id ); ?>"><?php echo dom_fond_title( $card['title'], 'bread-mobile-break' ); ?></h2>
                        <p><?php echo dom_fond_lines( $card['description'], 'bread-mobile-break' ); ?></p>
                    </div>
                    <p class="bread-note"><?php echo dom_fond_lines( $card['note'] ); ?></p>
                </div>
                <button class="watch-button" type="button" data-project-video="<?php echo $index === 0 ? 'bread' : 'spiritual-support'; ?>"
                    data-video-src="<?php echo esc_url( $card['video'] ); ?>" data-video-title="<?php echo esc_attr( $video_title ); ?>"
                    aria-label="<?php echo esc_attr( trim( $card['button'] . ' ' . $video_title ) ); ?>" aria-haspopup="dialog" aria-controls="story-dialog"
                    <?php if ( ! $card['video'] ) echo 'disabled hidden'; ?>>
                    <span class="watch-label"><?php echo esc_html( $card['button'] ); ?> <span><img src="<?php echo esc_url( dom_fond_asset( 'src/assets/bread-arrow-back2.svg' ) ); ?>" alt="" width="24" height="24" /></span></span>
                </button>
            </article>
        <?php endforeach; ?>
    </div>
</section>
