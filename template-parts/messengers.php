<?php
$variant = isset( $args['variant'] ) && in_array( $args['variant'], array( 'header', 'menu', 'footer' ), true )
    ? $args['variant']
    : 'menu';
$variant_classes = 'messengers--' . $variant;
if ( 'menu' === $variant ) {
    $variant_classes .= ' messengers--header';
}
$messenger_links = okko_messenger_links();

if ( empty( $messenger_links['whatsapp'] ) && empty( $messenger_links['viber'] ) ) {
    return;
}

$messenger_icon_dir = get_template_directory() . '/assets/img/svg/messengers/';
$whatsapp_icon = is_readable( $messenger_icon_dir . 'whatsapp.svg' ) ? file_get_contents( $messenger_icon_dir . 'whatsapp.svg' ) : '';
$viber_icon = is_readable( $messenger_icon_dir . 'viber.svg' ) ? file_get_contents( $messenger_icon_dir . 'viber.svg' ) : '';
$whatsapp_icon = $whatsapp_icon ? preg_replace( '#<metadata\b[^>]*>.*?</metadata>#s', '', $whatsapp_icon ) : '';
$viber_icon = $viber_icon ? preg_replace( '#<metadata\b[^>]*>.*?</metadata>#s', '', $viber_icon ) : '';
$whatsapp_icon = $whatsapp_icon ? preg_replace( '/<svg\b/', '<svg class="messengers__icon" aria-hidden="true" focusable="false"', $whatsapp_icon, 1 ) : '';
$viber_icon = $viber_icon ? preg_replace( '/<svg\b/', '<svg class="messengers__icon" aria-hidden="true" focusable="false"', $viber_icon, 1 ) : '';
?>
<div class="messengers <?php echo esc_attr( $variant_classes ); ?>">
    <?php if ( ! empty( $messenger_links['whatsapp'] ) ) : ?>
        <a class="messengers__link messengers__link--whatsapp" href="<?php echo esc_url( $messenger_links['whatsapp'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( __( 'Write to us on %s', 'okko' ), 'WhatsApp' ) ); ?>">
            <?php echo $whatsapp_icon; ?>
            <span class="messengers__text">WhatsApp</span>
        </a>
    <?php endif; ?>
    <?php if ( ! empty( $messenger_links['viber'] ) ) : ?>
        <a class="messengers__link messengers__link--viber" href="<?php echo esc_url( $messenger_links['viber'], array( 'viber' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Write to us on %s', 'okko' ), 'Viber' ) ); ?>">
            <?php echo $viber_icon; ?>
            <span class="messengers__text">Viber</span>
        </a>
    <?php endif; ?>
</div>