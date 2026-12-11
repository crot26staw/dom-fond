<?php defined( 'ABSPATH' ) || exit; ?>
<section class="transparency" id="transparency" aria-labelledby="transparency-title">
    <?php if ( $values['image'] ) : ?>
        <img class="scene-image" loading="lazy" src="<?php echo esc_url( $values['image'] ); ?>" alt="" />
    <?php endif; ?>
    <div class="section-title">
        <h2 data-reveal id="transparency-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
        <p class="body-copy" data-reveal><?php echo dom_fond_lines( $values['description'] ); ?></p>
    </div>
    <?php if ( $values['cards'] ) : ?>
        <ol class="transparency-cards">
            <?php foreach ( $values['cards'] as $index => $card ) : ?>
                <li data-reveal>
                    <span><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
                    <div><h3><?php echo dom_fond_lines( $card['title'] ); ?></h3><p class="body-copy"><?php echo dom_fond_lines( $card['copy'] ); ?></p></div>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
    <?php if ( $values['documents'] ) : ?>
        <div class="documents">
            <h3 data-reveal><?php echo esc_html( $values['documents_title'] ); ?></h3>
            <div class="document-list" data-reveal-group data-document-list>
                <?php foreach ( $values['documents'] as $document ) : ?>
                    <?php
                    $file = esc_url( $document['file'] );
                    $tag  = $file ? 'a' : 'div';
                    ?>
                    <<?php echo $tag; ?> class="document-row" data-reveal
                        <?php if ( $file ) : ?>href="<?php echo $file; ?>" download<?php endif; ?>
                        <?php if ( $document['preview'] ) : ?>data-preview-title="<?php echo esc_attr( $document['preview'] ); ?>"<?php endif; ?>>
                        <div><h4><?php echo esc_html( $document['title'] ); ?></h4><p><?php echo esc_html( $document['date'] ); ?></p></div>
                        <span class="document-file"><?php echo esc_html( $document['details'] ); ?></span>
                    </<?php echo $tag; ?>>
                <?php endforeach; ?>
                <div class="document-preview" aria-hidden="true" hidden>
                    <img src="<?php echo esc_url( dom_fond_asset( 'src/assets/transparency-image1271224814.webp' ) ); ?>" alt="" width="100" height="100" />
                    <div class="document-preview-copy">
                        <div class="document-preview-titles"><strong data-current><?php echo esc_html( $values['documents'][0]['title'] ); ?></strong></div>
                        <p class="body-copy"><?php echo esc_html( $values['preview_caption'] ); ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
