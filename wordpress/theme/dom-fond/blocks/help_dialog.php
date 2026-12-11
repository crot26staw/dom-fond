<?php defined( 'ABSPATH' ) || exit; ?>
<template id="request-help">
    <form method="dialog" class="dialog-form" data-static-form>
        <div class="dialog-form-top">
            <div class="dialog-help-title">
                <h2 id="dialog-title"><?php echo dom_fond_title( $values['title'] ); ?></h2>
                <p class="body-copy"><?php echo dom_fond_lines( $values['description'] ); ?></p>
            </div>
            <div class="dialog-fields">
                <input class="dialog-field" type="text" name="name" placeholder="<?php echo esc_attr( $values['name_label'] ); ?>" aria-label="<?php echo esc_attr( $values['name_label'] ); ?>" autocomplete="name" required />
                <input class="dialog-field" type="tel" name="phone" placeholder="<?php echo esc_attr( $values['phone_label'] ); ?>" aria-label="<?php echo esc_attr( $values['phone_label'] ); ?>" autocomplete="tel" required />
                <textarea class="dialog-field" name="message" placeholder="<?php echo esc_attr( $values['message_label'] ); ?>" aria-label="<?php echo esc_attr( $values['message_label'] ); ?>" required></textarea>
            </div>
        </div>
        <div class="dialog-form-bottom">
            <div class="dialog-consents">
                <label><input type="checkbox" name="privacy-consent" required /><?php echo dom_fond_lines( $values['privacy'] ); ?></label>
            </div>
            <div class="dialog-submit">
                <button class="pill pill-accent" type="submit"><?php echo esc_html( $values['submit'] ); ?></button>
                <p class="form-message" role="status" hidden><?php echo esc_html( $values['unavailable'] ); ?></p>
            </div>
        </div>
    </form>
</template>
