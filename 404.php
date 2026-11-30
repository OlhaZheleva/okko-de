<?php
/**
 * 404: сторінку не знайдено.
 */
get_header();

$notfound_phone = okko_language_field( 'contact_phone', '+49 160 97322294', 'option' );
$notfound_phone_number = preg_replace( '/[^0-9+]/', '', $notfound_phone );
$notfound_services_url = okko_template_page_url( 'templates/page-services.php', '/services/' );
$notfound_sprite = get_template_directory_uri() . '/assets/img/spritemap.svg';
?>
<main class="page">
	<section data-att-notfound="" class="notfound">
		<div class="notfound__container">
			<div class="notfound__card card">
				<p class="notfound__code" aria-hidden="true">404</p>
				<h1 class="notfound__title title"><?php esc_html_e( 'Page not found', 'okko' ); ?></h1>
				<p class="notfound__text text text--muted"><?php esc_html_e( 'The page may have been moved or deleted, or the address was typed incorrectly.', 'okko' ); ?></p>
				<div class="notfound__actions">
					<a class="notfound__button btn btn--blue" href="<?php echo esc_url( okko_home_url() ); ?>">
						<span><?php esc_html_e( 'Go to homepage', 'okko' ); ?></span>
						<svg class="icon" width="21" height="6" aria-hidden="true" focusable="false"><use href="<?php echo esc_url( $notfound_sprite . '#sprite-arrow' ); ?>"></use></svg>
					</a>
					<a class="notfound__button notfound__button--ghost btn" href="<?php echo esc_url( $notfound_services_url ); ?>">
						<?php esc_html_e( 'All services', 'okko' ); ?>
					</a>
				</div>
			</div>
			<div class="notfound__call card card--dark">
				<p class="notfound__call-title title title--third"><?php esc_html_e( 'Broken down on the road?', 'okko' ); ?></p>
				<p class="text text--muted"><?php esc_html_e( 'Not all drivers fill out forms from the cab. Give us a call — we’re available 24/7.', 'okko' ); ?></p>
				<a class="notfound__call-button btn btn--yellow btn--full" href="<?php echo esc_attr( 'tel:' . $notfound_phone_number ); ?>"
					aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'okko' ), $notfound_phone ) ); ?>">
					<svg class="icon" width="20" height="20" aria-hidden="true" focusable="false"><use href="<?php echo esc_url( $notfound_sprite . '#sprite-phone' ); ?>"></use></svg>
					<span><?php echo esc_html( $notfound_phone ); ?></span>
				</a>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
