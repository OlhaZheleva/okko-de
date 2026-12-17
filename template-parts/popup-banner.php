<?php
$banner = okko_popup_banner_data();
if ( ! $banner ) {
    return;
}
?>
<div class="popup-banner" data-popup-banner hidden>
    <div class="popup-banner__overlay" data-popup-banner-close></div>
    <div class="popup-banner__dialog" role="dialog" aria-modal="true" tabindex="-1" aria-label="<?php esc_attr_e( 'Announcement', 'okko' ); ?>">
        <button class="popup-banner__close" type="button" aria-label="<?php esc_attr_e( 'Close', 'okko' ); ?>" data-popup-banner-close>
            <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M3 3l10 10M13 3 3 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <?php if ( $banner['link'] ) : ?>
        <a class="popup-banner__media" href="<?php echo esc_url( $banner['link']['url'] ); ?>"<?php if ( $banner['link']['target'] ) : ?> target="<?php echo esc_attr( $banner['link']['target'] ); ?>"<?php endif; ?><?php if ( '_blank' === $banner['link']['target'] ) : ?> rel="noopener"<?php endif; ?>>
        <?php else : ?>
        <div class="popup-banner__media">
        <?php endif; ?>
            <picture>
                <source media="(max-width: 48.06em)" srcset="<?php echo esc_url( $banner['mobile']['url'] ); ?>" width="312" height="555">
                <img class="popup-banner__img" src="<?php echo esc_url( $banner['desktop']['url'] ); ?>" width="1066" height="600" alt="<?php echo esc_attr( $banner['desktop']['alt'] ); ?>" decoding="async">
            </picture>
        <?php if ( $banner['link'] ) : ?>
        </a>
        <?php else : ?>
        </div>
        <?php endif; ?>
    </div>
</div>