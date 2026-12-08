<?php
/**
 * Template Name: Services Page
 */
get_header();
?>
<main class="page">
	<div data-att-services="" class="services">
		<?php if ( okko_section_is_visible( 'show_hero' ) ) : ?>
		<section data-att-hero="" class="hero hero--compact">
			<?php
			$contact_phone = okko_language_field( 'contact_phone', '+49 160 97322294', 'option' );
			$contact_phone_number = preg_replace( '/\s+/', '', $contact_phone );
			$hero_desktop_image = okko_img( 'hero_desktop_image', get_template_directory_uri() . '/assets/img/hero/all-services.webp', __( 'Mechanic in work overalls repairing a truck with tools in the workshop', 'okko' ) );
			$hero_mobile_image = okko_img( 'hero_mobile_image', get_template_directory_uri() . '/assets/img/hero/all-services-mb.webp', __( 'Mechanic in work overalls repairing a truck with tools in the workshop', 'okko' ) );
			?>
			<div class="hero__frame">
				<picture class="hero__picture">
					<source srcset="<?php echo esc_url( $hero_desktop_image['url'] ); ?>" media="(min-width: 48.061em)" width="2100"
						height="1140" type="<?php echo esc_attr( $hero_desktop_image['id'] ? get_post_mime_type( $hero_desktop_image['id'] ) : 'image/webp' ); ?>">
					<img class="hero__image ibg" src="<?php echo esc_url( $hero_mobile_image['url'] ); ?>" width="516" height="1176"
						alt="<?php echo esc_attr( $hero_mobile_image['alt'] ); ?>"
						fetchpriority="high">
				</picture>
				<div class="hero__container">
					<div class="hero__card card card--sm">
						<h1 class="hero__title title"><?php echo esc_html( okko_text( 'hero_title', __( 'Services', 'okko' ) ) ); ?></h1>
						<p class="hero__text text text--muted">
							<?php echo nl2br( esc_html( okko_text( 'hero_text', __( 'Repairs for trucks, trailers, and car transporters — from routine maintenance to complex electronics.', 'okko' ) ) ) ); ?>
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
		<?php if ( okko_section_is_visible( 'show_catalog' ) ) : ?>
		<section data-att-catalog="" class="catalog">
			<div class="catalog__container">
				<?php if ( have_rows( 'catalog_groups' ) ) : ?>
					<?php while ( have_rows( 'catalog_groups' ) ) : the_row(); ?>
						<div class="catalog__group">
							<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
								class="catalog__title title reveal"><?php echo esc_html( get_sub_field( 'title' ) ); ?></h2>
							<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
								class="catalog__list reveal">
								<?php if ( have_rows( 'services' ) ) : ?>
									<?php while ( have_rows( 'services' ) ) : the_row(); ?>
										<?php
										$service_title = get_sub_field( 'title' );
										$service_link = get_sub_field( 'link' );
										$service_url = is_array( $service_link ) && ! empty( $service_link['url'] ) ? $service_link['url'] : okko_static_url( 'services.html' );
										$service_aria_label = is_array( $service_link ) && ! empty( $service_link['title'] ) ? $service_link['title'] : $service_title;
										?>
										<li class="catalog__item">
											<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( $service_url ); ?>" aria-label="<?php echo esc_attr( $service_aria_label ); ?>">
												<h3 class="title title--third"><?php echo esc_html( $service_title ); ?></h3>
												<p class="text"><?php echo nl2br( esc_html( get_sub_field( 'text' ) ) ); ?></p>
											</a>
										</li>
									<?php endwhile; ?>
								<?php endif; ?>
							</ul>
						</div>
					<?php endwhile; ?>
				<?php else : ?>
				<div class="catalog__group">
					<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__title title reveal"><?php esc_html_e( 'Electronics and Diagnostics', 'okko' ); ?></h2>
					<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__list reveal">
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'electronics.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Electronics Repair and Programming', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Electronics Repair and Programming', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Control units, CPC, EBS, Actros keys, wiring, chip tuning.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'diagnostics.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Computer Diagnostics', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Computer Diagnostics', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Fault code reading and troubleshooting of electronic control units.', 'okko' ); ?></p>
							</a>
						</li>
					</ul>
				</div>
				<div class="catalog__group">
					<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__title title reveal"><?php esc_html_e( 'Mechanics', 'okko' ); ?></h2>
					<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__list reveal">
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'engine.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Engine Repair', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Engine Repair', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Routine maintenance, filters, injectors, timing belt, cylinder head.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'brakes.html' ) ); ?>" aria-label="<?php esc_attr_e( 'Brake Repair', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Brake Repair', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Truck and trailer braking systems.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'suspension.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Suspension Diagnostics and Repair', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Suspension Diagnostics and Repair', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Suspension, axles, steering.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'transmission.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Gearboxes, Clutches and Transmissions', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Gearboxes, Clutches and Transmissions', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Gearbox, clutch, driveshaft, transfer case.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'pneumatics.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Pneumatics', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Pneumatics', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Truck and trailer pneumatic systems.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'hydraulics.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Hydraulics', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Hydraulics', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Hydraulic systems, hoses, cylinders, pumps.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'cooling.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Cooling System', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Cooling System', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Radiators, pumps, thermostats, hoses.', 'okko' ); ?></p>
							</a>
						</li>
					</ul>
				</div>
				<div class="catalog__group">
					<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__title title reveal"><?php esc_html_e( 'Bodywork', 'okko' ); ?></h2>
					<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__list reveal">
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'accident.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Bodywork and Accident Repair', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Bodywork and Accident Repair', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Cab, frame, accident damage repair.', 'okko' ); ?></p>
							</a>
						</li>
					</ul>
				</div>
				<div class="catalog__group">
					<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__title title reveal"><?php esc_html_e( 'Tires, Trailers and Car Transporters', 'okko' ); ?></h2>
					<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__list reveal">
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'tires.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Tire Service and Tires', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Tire Service and Tires', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Replacement, repair and balancing — trucks and trailers.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'trailers.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Trailer and Semi-Trailer Repair', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Trailer and Semi-Trailer Repair', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Schmitz, Krone, Kögel, Schwarzmüller and others.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'carriers.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Car Transporter Body Repair', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Car Transporter Body Repair', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Rolfo, Kässbohrer, Lohr — body hydraulics and mechanics.', 'okko' ); ?></p>
							</a>
						</li>
					</ul>
				</div>
				<div class="catalog__group">
					<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__title title reveal"><?php esc_html_e( 'Additional Technical Services', 'okko' ); ?></h2>
					<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__list reveal">
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'tachograph.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Tachographs', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Tachographs', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Tachograph inspection and servicing.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'aircon.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'Air Conditioning Recharge', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Air Conditioning Recharge', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Air conditioning system servicing and refrigerant recharge.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'welding.html' ) ); ?>" aria-label="<?php esc_attr_e( 'Welding', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Welding', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Frames, mounts and metal structures.', 'okko' ); ?></p>
							</a>
						</li>
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'glass.html' ) ); ?>" aria-label="<?php esc_attr_e( 'Glass', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'Glass', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Windshield and side window replacement.', 'okko' ); ?></p>
							</a>
						</li>
					</ul>
				</div>
				<div class="catalog__group">
					<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__title title reveal"><?php esc_html_e( 'Vehicle Inspection', 'okko' ); ?></h2>
					<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__list reveal">
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'inspection.html' ) ); ?>"
								aria-label="<?php esc_attr_e( 'TÜV/HU Inspection Preparation', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( 'TÜV/HU Inspection Preparation', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'Inspection and correction of any issues before the vehicle inspection.', 'okko' ); ?>
								</p>
							</a>
						</li>
					</ul>
				</div>
				<div class="catalog__group">
					<h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__title title reveal"><?php esc_html_e( 'Roadside Assistance', 'okko' ); ?></h2>
					<ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="catalog__list reveal">
						<li class="catalog__item">
							<a class="catalog__card card card--hover-blue" href="<?php echo esc_url( okko_static_url( 'roadside.html' ) ); ?>"
								aria-label="<?php esc_attr_e( '24/7 Roadside Assistance', 'okko' ); ?>">
								<h3 class="title title--third"><?php esc_html_e( '24/7 Roadside Assistance', 'okko' ); ?></h3>
								<p class="text"><?php esc_html_e( 'We come to you and carry out repairs directly on the road. Available 24/7.', 'okko' ); ?></p>
							</a>
						</li>
					</ul>
				</div>
				<?php endif; ?>
			</div>
		</section>
		<?php endif; ?>
		<div data-att-assist="" class="assist">
			<section data-att-request="" class="request request--wide">
				<div class="request__container">
					<?php get_template_part( 'template-parts/request-card' ); ?>
				</div>
			</section>
			<?php if ( okko_section_is_visible( 'show_breakdown' ) ) : ?>
			<section data-att-breakdown="" class="breakdown breakdown--wide breakdown--dark breakdown--card">
				<div class="breakdown__container">
					<div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="breakdown__intro reveal">
						<h2 class="breakdown__title title"><?php echo esc_html( okko_text( 'breakdown_title', __( 'Broken down on the road?', 'okko' ) ) ); ?></h2>
						<span class="breakdown__label section-label">
							<span class="icon-circle">
								<svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
														<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-settings' ); ?>"></use>
								</svg>
							</span>
							<span class="section-label__text"><?php echo esc_html( okko_text( 'breakdown_label', __( 'We’ll fix it on-site', 'okko' ) ) ); ?></span>
						</span>
						<p class="breakdown__text text">
							<?php echo nl2br( esc_html( okko_text( 'breakdown_text', __( 'We provide roadside assistance on the A8, A64, around Perl, Trier, and Saarland. In most cases, we repair the vehicle on-site — no towing required.', 'okko' ) ) ) ); ?>
						</p>
						<div class="breakdown__actions">
							<?php $breakdown_info_link = okko_link( 'breakdown_info_link', okko_static_url( 'roadside.html' ), __( 'How it works', 'okko' ) ); ?>
							<a class="breakdown__button btn btn--blue" href="<?php echo esc_url( $breakdown_info_link['url'] ); ?>" aria-label="<?php echo esc_attr( $breakdown_info_link['title'] ); ?>" target="<?php echo esc_attr( $breakdown_info_link['target'] ); ?>">
								<svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
														<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-question' ); ?>"></use>
								</svg>
								<span><?php echo esc_html( $breakdown_info_link['title'] ); ?></span>
							</a>
							<?php
							$contact_phone = okko_language_field( 'contact_phone', '+49 160 97322294', 'option' );
							$contact_phone_number = preg_replace( '/\s+/', '', $contact_phone );
							?>
							<a class="breakdown__button btn btn--yellow" href="tel:<?php echo esc_attr( $contact_phone_number ); ?>"
								aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'okko' ), $contact_phone ) ); ?>">
								<svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
														<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-phone' ); ?>"></use>
								</svg>
								<span><?php echo esc_html( $contact_phone ); ?></span>
							</a>
						</div>
					</div>
					<div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
						class="breakdown__card reveal">
						<h3 class="breakdown__subtitle title title--second"><?php echo esc_html( okko_text( 'breakdown_list_title', __( 'What should you tell us over the phone?', 'okko' ) ) ); ?></h3>
						<ul class="breakdown__list">
							<?php if ( have_rows( 'breakdown_items' ) ) : ?>
								<?php while ( have_rows( 'breakdown_items' ) ) : the_row(); ?>
									<li class="breakdown__item">
										<span class="breakdown__icon">
											<svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
												<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-' . sanitize_key( get_sub_field( 'icon' ) ) ); ?>"></use>
											</svg>
										</span>
										<span class="text text--muted"><?php echo esc_html( get_sub_field( 'text' ) ); ?></span>
									</li>
								<?php endwhile; ?>
							<?php else : ?>
							<li class="breakdown__item">
								<span class="breakdown__icon">
									<svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
															<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-truck' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Vehicle make, model, and license plate number', 'okko' ); ?></span>
							</li>
							<li class="breakdown__item">
								<span class="breakdown__icon">
									<svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
															<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-location' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Your exact location — motorway, direction of travel, kilometer marker', 'okko' ); ?></span>
							</li>
							<li class="breakdown__item">
								<span class="breakdown__icon">
									<svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
															<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-flash' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'Which warning lights are on', 'okko' ); ?></span>
							</li>
							<li class="breakdown__item">
								<span class="breakdown__icon">
									<svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
															<use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-clock' ); ?>"></use>
									</svg>
								</span>
								<span class="text text--muted"><?php esc_html_e( 'What happened and when the problem started', 'okko' ); ?></span>
							</li>
							<?php endif; ?>
						</ul>
					</div>
				</div>
			</section>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
?>