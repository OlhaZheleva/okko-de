<?php

function okko_popup_banner_field( $name ) {
    if ( ! function_exists( 'get_field' ) ) {
        return null;
    }

    $language = okko_language_code();
    $field = 'en' === $language ? $name : $name . '_' . $language;
    $value = get_field( $field, 'option' );

    return empty( $value ) ? null : $value;
}

function okko_popup_banner_data() {
    static $loaded = false;
    static $banner = null;

    if ( $loaded ) {
        return $banner;
    }
    $loaded = true;

    if ( ! function_exists( 'get_field' ) || ! get_field( 'popup_banner_enabled', 'option' ) ) {
        return null;
    }

    $hide_after = get_field( 'popup_banner_hide_after', 'option' );
    if ( $hide_after && wp_date( 'Y-m-d' ) > $hide_after ) {
        return null;
    }

    $desktop = okko_popup_banner_field( 'popup_banner_image_desktop' );
    if ( ! is_array( $desktop ) || empty( $desktop['url'] ) ) {
        return null;
    }

    $mobile = okko_popup_banner_field( 'popup_banner_image_mobile' );
    $link = okko_popup_banner_field( 'popup_banner_link' );

    $banner = array(
        'desktop' => array(
            'url' => $desktop['url'],
            'alt' => ! empty( $desktop['alt'] ) ? $desktop['alt'] : __( 'Announcement', 'okko' ),
        ),
        'mobile' => array(
            'url' => is_array( $mobile ) && ! empty( $mobile['url'] ) ? $mobile['url'] : $desktop['url'],
        ),
        'link' => is_array( $link ) && ! empty( $link['url'] ) ? array(
            'url' => $link['url'],
            'target' => ! empty( $link['target'] ) ? $link['target'] : '',
        ) : null,
    );

    return $banner;
}