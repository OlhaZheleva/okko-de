<?php
/**
 * Template Name: Roadside Assistance Page
 */
get_header();
?>

<main class="page">
	<div data-att-roadside="" class="roadside">
		<?php if ( okko_section_is_visible( 'show_hero' ) ) : ?>
		<section data-att-hero="" class="hero hero--top">
			<?php
			$contact_phone = okko_language_field( 'contact_phone', '+49 160 97322294', 'option' );
			$contact_phone_number = preg_replace( '/\s+/', '', $contact_phone );
			$hero_desktop_image = okko_img( 'hero_desktop_image', get_template_directory_uri() . '/assets/img/hero/roadside-assistance.webp', __( 'Mechanic in uniform repairing a truck with tools', 'okko' ) );
			$hero_mobile_image = okko_img( 'hero_mobile_image', get_template_directory_uri() . '/assets/img/hero/roadside-assistance-mb.webp', __( 'Mechanic in uniform repairing a truck with tools', 'okko' ) );
			?>
			<div class="hero__frame">
				<picture class="hero__picture">
					<source srcset="<?php echo esc_url( $hero_desktop_image['url'] ); ?>" media="(min-width: 48.061em)"
						width="1702" height="924" type="<?php echo esc_attr( $hero_desktop_image['id'] ? get_post_mime_type( $hero_desktop_image['id'] ) : 'image/webp' ); ?>">
					<img class="hero__image ibg" src="<?php echo esc_url( $hero_mobile_image['url'] ); ?>" width="516"
						height="1176" alt="<?php echo esc_attr( $hero_mobile_image['alt'] ); ?>" fetchpriority="high">
				</picture>
				<div class="hero__container">
					<div class="hero__card card card--sm">
						<h1 class="hero__title title"><?php echo esc_html( okko_text( 'hero_title', __( 'Broken down on the road?', 'okko' ) ) ); ?></h1>
						<p class="hero__text text text--muted">
							<?php echo nl2br( esc_html( okko_text( 'hero_text', __( 'We’ll come to you with the necessary equipment and carry out the repair on-site. It’s faster and cheaper than towing the truck to the workshop.', 'okko' ) ) ) ); ?>
						</p>
						<div class="hero__actions">
							<a class="hero__button btn btn--yellow btn--full" href="tel:<?php echo esc_attr( $contact_phone_number ); ?>"
								aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'okko' ), $contact_phone ) ); ?>">
								<span>
									<span class="hero__button-word"><?php echo esc_html( okko_text( 'hero_call_label', __( 'Call', 'okko' ) ) ); ?></span>
									<?php echo esc_html( $contact_phone ); ?>
								</span>
							</a>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php endif; ?>
		<?php if ( okko_section_is_visible( 'show_help' ) ) : ?>
		<section data-att-help="" class="help">
			<div class="help__container">
				<div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
					class="help__head reveal">
					<h2 class="title"><?php echo esc_html( okko_text( 'help_title', __( 'How we help', 'okko' ) ) ); ?></h2>
					<span class="section-label">
						<span class="icon-circle">
							<svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
								<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-handshake' ); ?>"></use>
							</svg>
						</span>
						<span class="section-label__text"><?php echo esc_html( okko_text( 'help_label', __( 'Two options', 'okko' ) ) ); ?></span>
					</span>
				</div>
				<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
					class="help__list reveal">
					<?php if ( have_rows( 'help_items' ) ) : ?>
						<?php $help_index = 0; ?>
						<?php while ( have_rows( 'help_items' ) ) : the_row(); ?>
							<?php
							$help_fallbacks = [
								[ 'badge' => __( 'Main option', 'okko' ), 'badge_style' => '', 'title' => __( 'Repair directly on the road', 'okko' ), 'text' => __( 'A mobile technician arrives with tools and diagnostic equipment and carries out the repair on-site. The truck can continue its journey.', 'okko' ), 'note' => __( 'Most issues with the electrical system, pneumatics, engine, or minor mechanical faults can be fixed without towing.', 'okko' ) ],
								[ 'badge' => __( 'If on-site repair isn’t possible', 'okko' ), 'badge_style' => 'dark', 'title' => __( 'Towing arrangements', 'okko' ), 'text' => __( 'If the repair cannot be completed on-site, we’ll arrange for the truck to be towed to our workshop in Perl.', 'okko' ), 'note' => __( 'While the truck is being repaired, the driver can wait comfortably in our rest area.', 'okko' ) ],
							];
							$help_fallback = $help_fallbacks[ $help_index ] ?? [ 'badge' => '', 'badge_style' => '', 'title' => '', 'text' => '', 'note' => '' ];
							$help_badge = get_sub_field( 'badge' ) ?: $help_fallback['badge'];
							$help_badge_style = get_sub_field( 'badge_style' ) ?: $help_fallback['badge_style'];
							$help_title = get_sub_field( 'title' ) ?: $help_fallback['title'];
							$help_text = get_sub_field( 'text' ) ?: $help_fallback['text'];
							$help_note = get_sub_field( 'note' ) ?: $help_fallback['note'];
							?>
							<li class="help__card card">
								<span class="badge<?php echo 'dark' === $help_badge_style ? ' badge--dark' : ''; ?>"><?php echo esc_html( $help_badge ); ?></span>
								<div class="help__body">
									<h3 class="help__card-title title title--third"><?php echo esc_html( $help_title ); ?></h3>
									<p class="text text--muted"><?php echo nl2br( esc_html( $help_text ) ); ?></p>
								</div>
								<p class="help__note text text--muted"><?php echo nl2br( esc_html( $help_note ) ); ?></p>
							</li>
							<?php $help_index++; ?>
						<?php endwhile; ?>
					<?php else : ?>
					<li class="help__card card">
						<span class="badge"><?php esc_html_e( 'Main option', 'okko' ); ?></span>
						<div class="help__body">
							<h3 class="help__card-title title title--third"><?php esc_html_e( 'Repair directly on the road', 'okko' ); ?></h3>
							<p class="text text--muted">
								<?php esc_html_e( 'A mobile technician arrives with tools and diagnostic equipment and carries out the repair on-site. The truck can continue its journey.', 'okko' ); ?>
							</p>
						</div>
						<p class="help__note text text--muted">
							<?php esc_html_e( 'Most issues with the electrical system, pneumatics, engine, or minor mechanical faults can be fixed without towing.', 'okko' ); ?>
						</p>
					</li>
					<li class="help__card card">
						<span class="badge badge--dark"><?php esc_html_e( 'If on-site repair isn’t possible', 'okko' ); ?></span>
						<div class="help__body">
							<h3 class="help__card-title title title--third"><?php esc_html_e( 'Towing arrangements', 'okko' ); ?></h3>
							<p class="text text--muted">
								<?php esc_html_e( 'If the repair cannot be completed on-site, we’ll arrange for the truck to be towed to our workshop in Perl.', 'okko' ); ?>
							</p>
						</div>
						<p class="help__note text text--muted">
							<?php esc_html_e( 'While the truck is being repaired, the driver can wait comfortably in our rest area.', 'okko' ); ?>
						</p>
					</li>
					<?php endif; ?>
				</ul>
			</div>
		</section>
		<?php endif; ?>
		<?php if ( okko_section_is_visible( 'show_coverage' ) ) : ?>
		<section data-att-coverage="" class="coverage">
			<div class="coverage__container">
				<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
					class="coverage__title title reveal"><?php echo esc_html( okko_text( 'coverage_title', __( 'Where we provide roadside assistance', 'okko' ) ) ); ?></h2>
				<div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
					class="coverage__body reveal">
					<div class="coverage__area card">
						<p class="title title--second"><?php echo esc_html( okko_text( 'coverage_area_title', __( 'Where we provide roadside assistance', 'okko' ) ) ); ?></p>
						<ul class="coverage__list">
							<?php if ( have_rows( 'coverage_places' ) ) : ?>
								<?php while ( have_rows( 'coverage_places' ) ) : the_row(); ?>
									<li class="coverage__place">
										<span class="coverage__pin">
											<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
												<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
											</svg>
										</span>
										<span class="text text--muted"><?php echo esc_html( get_sub_field( 'text' ) ); ?></span>
									</li>
								<?php endwhile; ?>
							<?php else : ?>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Perl and surrounding areas', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Trier and surrounding area', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted">Saarland</span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'A8 motorway', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'A64 motorway', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Luxembourg', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'France', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Switzerland', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Belgium', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Netherlands', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Spain', 'okko' ); ?></span>
							</li>
							<li class="coverage__place">
								<span class="coverage__pin">
									<svg class="icon" width="11" height="14" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Italy', 'okko' ); ?></span>
							</li>
							<?php endif; ?>
						</ul>
					</div>
					<?php
					$contact_phone = okko_language_field( 'contact_phone', '+49 160 97322294', 'option' );
					$contact_phone_number = preg_replace( '/\s+/', '', $contact_phone );
					?>
					<a class="coverage__call card" href="tel:<?php echo esc_attr( $contact_phone_number ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'okko' ), $contact_phone ) ); ?>">
						<span class="badge"><?php echo esc_html( okko_text( 'coverage_hotline_badge', __( '24/7 hotline', 'okko' ) ) ); ?></span>
						<span class="coverage__number title title--third"><?php echo esc_html( $contact_phone ); ?></span>
						<span class="text text--muted"><?php echo nl2br( esc_html( okko_text( 'coverage_hotline_text', __( 'Call us as soon as you realize you can’t continue driving.', 'okko' ) ) ) ); ?></span>
					</a>
				</div>
			</div>
		</section>
		<?php endif; ?>
		<?php if ( okko_section_is_visible( 'show_vehicles' ) ) : ?>
		<section data-att-vehicles="" class="vehicles vehicles--wide">
			<div class="vehicles__container">
				<div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
					class="vehicles__head reveal">
					<h2 class="vehicles__title title"><?php echo esc_html( okko_text( 'vehicles_title', __( 'Most common breakdowns on the road', 'okko' ) ) ); ?></h2>
				</div>
				<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
					class="vehicles__list reveal">
					<?php
					$vehicle_fallbacks = [
						[ 'title' => __( 'Electronics repair and programming', 'okko' ), 'text' => __( 'Control units, CPC, EBS, Actros keys, wiring, chip tuning', 'okko' ), 'button' => __( 'Learn more', 'okko' ) ],
						[ 'title' => __( 'Pneumatics', 'okko' ), 'text' => __( 'Truck and trailer pneumatic systems', 'okko' ), 'button' => __( 'Learn more', 'okko' ) ],
						[ 'title' => __( 'Tire service and tires', 'okko' ), 'text' => __( 'Truck and trailer tire replacement, tire repair and balancing', 'okko' ), 'button' => __( 'Learn more', 'okko' ) ],
						[ 'title' => __( 'Brake repair', 'okko' ), 'text' => __( 'Truck and trailer braking systems', 'okko' ), 'button' => __( 'Learn more', 'okko' ) ],
					];
					?>
					<?php if ( have_rows( 'vehicle_items' ) ) : ?>
						<?php $vehicle_index = 0; ?>
						<?php while ( have_rows( 'vehicle_items' ) ) : the_row(); ?>
							<?php
							$vehicle_fallback = $vehicle_fallbacks[ $vehicle_index ] ?? [ 'title' => '', 'text' => '', 'button' => __( 'Learn more', 'okko' ) ];
							$vehicle_title = get_sub_field( 'title' ) ?: $vehicle_fallback['title'];
							$vehicle_text = get_sub_field( 'text' ) ?: $vehicle_fallback['text'];
							$vehicle_link = get_sub_field( 'link' );
							$vehicle_url = is_array( $vehicle_link ) && ! empty( $vehicle_link['url'] ) ? $vehicle_link['url'] : okko_static_url( 'services.html' );
							$vehicle_button = get_sub_field( 'button_label' ) ?: ( is_array( $vehicle_link ) && ! empty( $vehicle_link['title'] ) ? $vehicle_link['title'] : $vehicle_fallback['button'] );
							?>
							<li class="vehicles__card card card--hover-dark">
								<div class="vehicles__body">
									<h3 class="title title--third"><?php echo esc_html( $vehicle_title ); ?></h3>
									<p class="text text--muted"><?php echo nl2br( esc_html( $vehicle_text ) ); ?></p>
								</div>
								<a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( $vehicle_url ); ?>" aria-label="<?php echo esc_attr( $vehicle_button . ': ' . $vehicle_title ); ?>">
									<svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
										<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-question' ); ?>"></use>
									</svg>
									<span><?php echo esc_html( $vehicle_button ); ?></span>
								</a>
							</li>
							<?php $vehicle_index++; ?>
						<?php endwhile; ?>
					<?php else : ?>
					<li class="vehicles__card card card--hover-dark">
						<div class="vehicles__body">
							<h3 class="title title--third"><?php esc_html_e( 'Electronics repair and programming', 'okko' ); ?></h3>
							<p class="text text--muted"><?php esc_html_e( 'Control units, CPC, EBS, Actros keys, wiring, chip tuning', 'okko' ); ?></p>
						</div>
						<a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'electronics.html' ) ); ?>"
							aria-label="<?php esc_attr_e( 'Learn more: Electronics repair and programming', 'okko' ); ?>">
							<svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
								<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-question' ); ?>"></use>
							</svg>
							<span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
						</a>
					</li>
					<li class="vehicles__card card card--hover-dark">
						<div class="vehicles__body">
							<h3 class="title title--third"><?php esc_html_e( 'Pneumatics', 'okko' ); ?></h3>
							<p class="text text--muted"><?php esc_html_e( 'Truck and trailer pneumatic systems', 'okko' ); ?></p>
						</div>
						<a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'pneumatics.html' ) ); ?>"
							aria-label="<?php esc_attr_e( 'Learn more: Pneumatics', 'okko' ); ?>">
							<svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
								<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-question' ); ?>"></use>
							</svg>
							<span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
						</a>
					</li>
					<li class="vehicles__card card card--hover-dark">
						<div class="vehicles__body">
							<h3 class="title title--third"><?php esc_html_e( 'Tire service and tires', 'okko' ); ?></h3>
							<p class="text text--muted"><?php esc_html_e( 'Truck and trailer tire replacement, tire repair and balancing', 'okko' ); ?>
							</p>
						</div>
						<a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'tires.html' ) ); ?>"
							aria-label="<?php esc_attr_e( 'Learn more: Tire service and tires', 'okko' ); ?>">
							<svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
								<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-question' ); ?>"></use>
							</svg>
							<span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
						</a>
					</li>
					<li class="vehicles__card card card--hover-dark">
						<div class="vehicles__body">
							<h3 class="title title--third"><?php esc_html_e( 'Brake repair', 'okko' ); ?></h3>
							<p class="text text--muted"><?php esc_html_e( 'Truck and trailer braking systems', 'okko' ); ?></p>
						</div>
						<a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'brakes.html' ) ); ?>"
							aria-label="<?php esc_attr_e( 'Learn more: Brake repair', 'okko' ); ?>">
							<svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
								<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-question' ); ?>"></use>
							</svg>
							<span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
						</a>
					</li>
					<?php endif; ?>
				</ul>
			</div>
		</section>
		<?php endif; ?>
		<?php if ( okko_section_is_visible( 'show_instructions' ) ) : ?>
		<section data-att-instructions="" class="instructions">
			<?php
			$instructions_desktop_image = okko_img( 'instructions_desktop_image', get_template_directory_uri() . '/assets/img/roadside/before-arrive.webp', __( 'Mechanic in a blue cap tightening a wheel on a blue truck', 'okko' ) );
			$instructions_mobile_image = okko_img( 'instructions_mobile_image', get_template_directory_uri() . '/assets/img/roadside/before-arrive-mb.webp', __( 'Mechanic in a blue cap tightening a wheel on a blue truck', 'okko' ) );
			$instructions_image_alt = okko_text( 'instructions_image_alt', __( 'Mechanic in a blue cap tightening a wheel on a blue truck', 'okko' ) );
			?>
			<picture class="instructions__picture">
				<source srcset="<?php echo esc_url( $instructions_desktop_image['url'] ); ?>" media="(min-width: 51.311em)" width="1074"
					height="1224" type="<?php echo esc_attr( $instructions_desktop_image['id'] ? get_post_mime_type( $instructions_desktop_image['id'] ) : 'image/webp' ); ?>">
				<img class="instructions__image" src="<?php echo esc_url( $instructions_mobile_image['url'] ); ?>" width="540"
					height="708" alt="<?php echo esc_attr( $instructions_image_alt ); ?>" loading="lazy">
			</picture>
			<div class="instructions__container">
				<div class="instructions__content">
					<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="instructions__title title reveal"><?php echo esc_html( okko_text( 'instructions_title', __( 'Before we arrive', 'okko' ) ) ); ?></h2>
					<ol data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="instructions__list reveal">
						<?php if ( have_rows( 'instruction_items' ) ) : ?>
							<?php $instruction_index = 1; ?>
							<?php while ( have_rows( 'instruction_items' ) ) : the_row(); ?>
								<li class="instructions__card card">
									<span class="badge" aria-hidden="true"><?php echo esc_html( $instruction_index ); ?></span>
									<p class="title title--third"><?php echo nl2br( esc_html( get_sub_field( 'text' ) ) ); ?></p>
								</li>
								<?php $instruction_index++; ?>
							<?php endwhile; ?>
						<?php else : ?>
						<li class="instructions__card card">
							<span class="badge" aria-hidden="true">1</span>
							<p class="title title--third"><?php esc_html_e( 'Set up a warning triangle and turn on your hazard lights.', 'okko' ); ?></p>
						</li>
						<li class="instructions__card card">
							<span class="badge" aria-hidden="true">2</span>
							<p class="title title--third"><?php esc_html_e( 'Have the following details ready: make, model, license plate number.', 'okko' ); ?></p>
						</li>
						<li class="instructions__card card">
							<span class="badge" aria-hidden="true">3</span>
							<p class="title title--third">
								<?php esc_html_e( 'Tell us your exact location — motorway, direction of travel, kilometer marker, or nearest exit.', 'okko' ); ?>
							</p>
						</li>
						<li class="instructions__card card">
							<span class="badge" aria-hidden="true">4</span>
							<p class="title title--third">
								<?php esc_html_e( 'Describe what happened: which warning lights are on, any unusual sounds, and when the problem started.', 'okko' ); ?>
							</p>
						</li>
						<?php endif; ?>
					</ol>
				</div>
			</div>
		</section>
		<?php endif; ?>
		<?php if ( okko_section_is_visible( 'show_faq' ) ) : ?>
		<section data-att-faq="" class="faq faq--center">
			<div class="faq__container">
				<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
					class="faq__title title reveal"><?php echo esc_html( okko_text( 'faq_title', __( 'Frequently Asked Questions', 'okko' ) ) ); ?></h2>
				<div data-att-spollers="" data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
					class="faq__list reveal">
					<?php if ( have_rows( 'faq_items' ) ) : ?>
						<?php $faq_index = 0; ?>
						<?php while ( have_rows( 'faq_items' ) ) : the_row(); ?>
							<details class="faq__item"<?php if ( 0 === $faq_index ) : ?> data-att-spollers-open="" open<?php endif; ?>>
								<summary class="faq__question">
									<h3 class="faq__question-text title title--third"><?php echo esc_html( get_sub_field( 'question' ) ); ?></h3>
									<span class="faq__toggle" aria-hidden="true"></span>
								</summary>
								<div class="faq__answer text text--muted"><?php echo nl2br( esc_html( get_sub_field( 'answer' ) ) ); ?></div>
							</details>
							<?php $faq_index++; ?>
						<?php endwhile; ?>
					<?php else : ?>
					<details class="faq__item" data-att-spollers-open="" open>
						<summary class="faq__question">
							<h3 class="faq__question-text title title--third"><?php esc_html_e( 'How long will it take you to arrive?', 'okko' ); ?></h3>
							<span class="faq__toggle" aria-hidden="true"></span>
						</summary>
						<div class="faq__answer text text--muted">
							<?php esc_html_e( 'It depends on where you are and what’s wrong with the vehicle. We’ll give you an estimated arrival time over the phone.', 'okko' ); ?>
						</div>
					</details>
					<details class="faq__item">
						<summary class="faq__question">
							<h3 class="faq__question-text title title--third"><?php esc_html_e( 'How much does the call-out cost?', 'okko' ); ?></h3>
							<span class="faq__toggle" aria-hidden="true"></span>
						</summary>
						<div class="faq__answer text text--muted">
							<?php esc_html_e( 'We’ll tell you the cost over the phone before we come out. No unexpected charges on-site.', 'okko' ); ?>
						</div>
					</details>
					<details class="faq__item">
						<summary class="faq__question">
							<h3 class="faq__question-text title title--third"><?php esc_html_e( 'Do you work at night and on weekends?', 'okko' ); ?></h3>
							<span class="faq__toggle" aria-hidden="true"></span>
						</summary>
						<div class="faq__answer text text--muted"><?php esc_html_e( 'Yes. Our phone line is available 24/7, seven days a week.', 'okko' ); ?></div>
					</details>
					<details class="faq__item">
						<summary class="faq__question">
							<h3 class="faq__question-text title title--third"><?php esc_html_e( 'What if a spare part is needed?', 'okko' ); ?></h3>
							<span class="faq__toggle" aria-hidden="true"></span>
						</summary>
						<div class="faq__answer text text--muted">
							<?php esc_html_e( 'Our technician carries the most commonly needed parts. If a specific part is required, we’ll let you know how quickly we can get it.', 'okko' ); ?>
						</div>
					</details>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>
		<?php if ( okko_section_is_visible( 'show_request' ) ) : ?>
		<section data-att-request="" class="request request--wide">
			<div class="request__container">
				<div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
					class="request__head reveal">
					<span class="section-label">
						<span class="icon-circle">
							<svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
								<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-contact-us' ); ?>"></use>
							</svg>
						</span>
						<span class="section-label__text"><?php echo esc_html( okko_text( 'request_label', __( 'Contacts', 'okko' ) ) ); ?></span>
					</span>
					<h2 class="title"><?php echo esc_html( okko_text( 'request_title', __( 'Call us or submit a request', 'okko' ) ) ); ?></h2>
				</div>
				<?php get_template_part( 'template-parts/request-card', null, array( 'request_type' => 'roadside' ) ); ?>
			</div>
		</section>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
?>