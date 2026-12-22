<?php get_header(); ?>
<main class="page">
    <div data-att-index="" class="index">
        <section data-att-heromap="" class="heromap">
            <?php
            $contact_phone = okko_language_field( 'contact_phone', '+49 160 97322294', 'option' );
            $contact_phone_number = preg_replace( '/\s+/', '', $contact_phone );
            $contact_address = okko_language_field( 'contact_address', 'Trierer Str. 51, 66706 Perl', 'option' );
            $contact_lat = okko_language_field( 'contact_lat', '49.4740', 'option' );
            $contact_lng = okko_language_field( 'contact_lng', '6.37540', 'option' );
            $directions_fallback = [
                'url' => add_query_arg( [ 'api' => '1', 'destination' => $contact_lat . ',' . $contact_lng ], 'https://www.google.com/maps/dir/' ),
                'title' => __( 'Get directions', 'okko' ),
                'target' => '_blank',
            ];
            $contact_directions = okko_language_field( 'contact_directions_link', $directions_fallback, 'option' );
            if ( ! is_array( $contact_directions ) || empty( $contact_directions['url'] ) ) {
                $contact_directions = $directions_fallback;
            }
            $contact_directions_title = ! empty( $contact_directions['title'] ) ? $contact_directions['title'] : __( 'Get directions', 'okko' );
            $branches = [
                'upper' => [
                    'name' => 'OKKO-Service Perl',
                    'address' => $contact_address,
                    'lat' => $contact_lat,
                    'lng' => $contact_lng,
                    'phone' => $contact_phone,
                    'phone_number' => $contact_phone_number,
                    'photo' => null,
                    'directions' => $contact_directions,
                    'directions_title' => $contact_directions_title,
                ],
            ];
            $contact2_address = okko_text( 'contact2_address', '', 'option' );
            if ( $contact2_address ) {
                $contact2_name = okko_text( 'contact2_name', 'OKKO-Service', 'option' );
                $contact2_phone = okko_text( 'contact2_phone', '', 'option' );
                $contact2_lat = okko_text( 'contact2_lat', '', 'option' );
                $contact2_lng = okko_text( 'contact2_lng', '', 'option' );
                $contact2_photo = okko_text( 'contact2_photo', '', 'option' );
                $contact2_directions = okko_text( 'contact2_directions_link', '', 'option' );
                if ( ! is_array( $contact2_directions ) || empty( $contact2_directions['url'] ) ) {
                    $contact2_destination = $contact2_lat && $contact2_lng ? $contact2_lat . ',' . $contact2_lng : $contact2_address;
                    $contact2_directions = [
                        'url' => add_query_arg( [ 'api' => '1', 'destination' => rawurlencode( $contact2_destination ) ], 'https://www.google.com/maps/dir/' ),
                    ];
                }
                $branches['lower'] = [
                    'name' => $contact2_name,
                    'address' => $contact2_address,
                    'lat' => $contact2_lat,
                    'lng' => $contact2_lng,
                    'phone' => $contact2_phone,
                    'phone_number' => preg_replace( '/[^0-9+]/', '', $contact2_phone ),
                    'photo' => is_array( $contact2_photo ) && ! empty( $contact2_photo['url'] ) ? $contact2_photo : null,
                    'directions' => $contact2_directions,
                    'directions_title' => ! empty( $contact2_directions['title'] ) ? $contact2_directions['title'] : __( 'Get directions', 'okko' ),
                ];
            }
            $map_language = okko_language_code();
            $map_path = '/assets/img/home/map-' . $map_language . '.svg';
            if ( ! file_exists( get_template_directory() . $map_path ) ) {
                $map_path = '/assets/img/home/map-en.svg';
            }
            ?>
            <div class="heromap__okko" aria-hidden="true">
                <span class="heromap__gradient"></span>
            </div>
            <div class="heromap__map">
                <div class="heromap__map-img">
                    <img fetchpriority="high" src="<?php echo esc_url( get_template_directory_uri() . $map_path ); ?>" width="1145" height="1034"
                        alt="<?php esc_attr_e( 'Map of Europe with OKKO-Service branches', 'okko' ); ?>">
                    <?php foreach ( $branches as $branch_key => $branch ) : ?>
                    <button class="heromap__pin heromap__pin--<?php echo esc_attr( $branch_key ); ?>" type="button" aria-expanded="false"
                        aria-controls="heromap-branch-<?php echo esc_attr( $branch_key ); ?>" aria-label="<?php echo esc_attr( $branch['name'] ); ?>"></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php foreach ( $branches as $branch_key => $branch ) : ?>
            <div class="heromap__branch" id="heromap-branch-<?php echo esc_attr( $branch_key ); ?>" role="dialog"
                aria-labelledby="heromap-branch-<?php echo esc_attr( $branch_key ); ?>-title" hidden>
                <button class="heromap__close" type="button" aria-label="<?php esc_attr_e( 'Close', 'okko' ); ?>">
                    <svg class="icon" width="6" height="7" aria-hidden="true" focusable="false">
                        <use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-close' ); ?>"></use>
                    </svg>
                </button>
                <picture>
                    <?php if ( ! $branch['photo'] ) : ?>
                    <source media="(max-width: 600px)" srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/img/common/branch-perl-600.webp' ); ?>"
                        type="image/webp">
                    <?php endif; ?>
                    <img class="heromap__photo" width="306" height="156" alt="<?php echo esc_attr( ! empty( $branch['photo']['alt'] ) ? $branch['photo']['alt'] : $branch['name'] ); ?>" loading="lazy"
                        src="<?php echo esc_url( $branch['photo'] ? $branch['photo']['url'] : get_template_directory_uri() . '/assets/img/common/branch-perl.webp' ); ?>">
                </picture>
                <div class="heromap__info">
                    <p class="heromap__name" id="heromap-branch-<?php echo esc_attr( $branch_key ); ?>-title"><?php echo esc_html( $branch['name'] ); ?></p>
                    <div class="heromap__contacts">
                        <p class="heromap__contact">
                            <span class="heromap__icon">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-pin-small' ); ?>"></use>
                                </svg>
                            </span>
                            <span class="heromap__value">
                                <?php echo esc_html( $branch['address'] ); ?>
                                <?php if ( 'upper' === $branch_key || ( $branch['lat'] && $branch['lng'] ) ) : ?>
                                <br>
                                <?php echo esc_html( $branch['lat'] . ', ' . $branch['lng'] ); ?>
                                <?php endif; ?>
                            </span>
                        </p>
                        <?php if ( 'upper' === $branch_key || $branch['phone'] ) : ?>
                        <a class="heromap__contact" href="tel:<?php echo esc_attr( $branch['phone_number'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'okko' ), $branch['phone'] ) ); ?>">
                            <span class="heromap__icon">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-phone' ); ?>"></use>
                                </svg>
                            </span>
                            <span class="heromap__value"><?php echo esc_html( $branch['phone'] ); ?></span>
                        </a>
                        <?php endif; ?>
                    </div>
                    <a class="heromap__route btn btn--yellow btn--full"
                        href="<?php echo esc_url( $branch['directions']['url'] ); ?>" target="_blank"
                        rel="noopener" aria-label="<?php echo esc_attr( 'upper' === $branch_key ? sprintf( __( '%s to OKKO-Service Perl (opens in a new tab)', 'okko' ), $branch['directions_title'] ) : sprintf( __( '%1$s to %2$s (opens in a new tab)', 'okko' ), $branch['directions_title'], $branch['name'] ) ); ?>"><?php echo esc_html( $branch['directions_title'] ); ?></a>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="heromap__backdrop" hidden></div>
            <div class="heromap__container">
                <h1 class="heromap__title title title--hero"><?php echo nl2br( esc_html( okko_text( 'hero_title', __( "Advanced\ntruck\nelectronics", 'okko' ) ) ) ); ?></h1>
                <div class="heromap__card card card--sm">
                    <p class="heromap__copy text text--muted">
                        <?php echo nl2br( esc_html( okko_text( 'hero_text', __( 'Europe’s #1 for truck electronics repair. We handle repairs of any complexity and provide 24/7 roadside service.', 'okko' ) ) ) ); ?>
                    </p>
                    <?php $hero_services_link = okko_link( 'hero_services_link', okko_template_page_url( 'templates/page-services.php', '/services/' ), __( 'All services', 'okko' ) ); ?>
                    <div class="heromap__actions">
                        <a class="heromap__button btn btn--yellow btn--full" href="tel:<?php echo esc_attr( $contact_phone_number ); ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'okko' ), $contact_phone ) ); ?>"><?php echo esc_html( $contact_phone ); ?></a>
                        <a class="heromap__button btn btn--blue btn--full" href="<?php echo esc_url( $hero_services_link['url'] ); ?>"
                            aria-label="<?php echo esc_attr( $hero_services_link['title'] ); ?>" target="<?php echo esc_attr( $hero_services_link['target'] ); ?>"><?php echo esc_html( $hero_services_link['title'] ); ?></a>
                    </div>
                </div>
            </div>
        </section>
        <?php if ( okko_show( 'home_show_breakdown' ) ) : ?>
        <section data-att-breakdown="" class="breakdown">
            <div class="breakdown__container">
                <div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="breakdown__intro reveal">
                    <h2 class="breakdown__title title"><?php echo esc_html( okko_text( 'breakdown_title', __( 'Broken down on the road?', 'okko' ) ) ); ?></h2>
                    <span class="breakdown__label section-label">
                        <span class="icon-circle">
                            <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-settings"></use>
                            </svg>
                        </span>
                        <span class="section-label__text"><?php echo esc_html( okko_text( 'breakdown_label', __( 'We’ll repair it on the spot', 'okko' ) ) ); ?></span>
                    </span>
                    <p class="breakdown__text text">
                        <?php echo nl2br( esc_html( okko_text( 'breakdown_text', __( 'We provide roadside assistance across Europe: Luxembourg, France, Switzerland, Belgium, the Netherlands, Spain, and Italy.', 'okko' ) ) ) ); ?>
                    </p>
                    <div class="breakdown__actions">
                        <?php $breakdown_info_link = okko_link( 'breakdown_info_link', okko_static_url( 'roadside.html' ), __( 'How it works', 'okko' ) ); ?>
                        <a class="breakdown__button btn btn--blue" href="<?php echo esc_url( $breakdown_info_link['url'] ); ?>" aria-label="<?php echo esc_attr( $breakdown_info_link['title'] ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                            </svg>
                            <span><?php echo esc_html( $breakdown_info_link['title'] ); ?></span>
                        </a>
                        <a class="breakdown__button btn btn--yellow" href="tel:<?php echo esc_attr( $contact_phone_number ); ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'okko' ), $contact_phone ) ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-phone"></use>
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
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-truck"></use>
                                </svg>
                            </span>
                            <span class="text text--muted"><?php esc_html_e( 'Vehicle make, model, and license plate number', 'okko' ); ?></span>
                        </li>
                        <li class="breakdown__item">
                            <span class="breakdown__icon">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-location"></use>
                                </svg>
                            </span>
                            <span class="text text--muted"><?php esc_html_e( 'Your location — motorway, direction, kilometer marker', 'okko' ); ?></span>
                        </li>
                        <li class="breakdown__item">
                            <span class="breakdown__icon">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-flash"></use>
                                </svg>
                            </span>
                            <span class="text text--muted"><?php esc_html_e( 'Which warning lights or error messages are showing on the dashboard', 'okko' ); ?></span>
                        </li>
                        <li class="breakdown__item">
                            <span class="breakdown__icon">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-clock"></use>
                                </svg>
                            </span>
                            <span class="text text--muted"><?php esc_html_e( 'What exactly happened and when the problem started', 'okko' ); ?></span>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </section>
        <?php endif; ?>
        <?php if ( okko_show( 'home_show_advantages' ) ) : ?>
        <section data-att-advantages="" class="advantages">
            <div class="advantages__container">
                <h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="advantages__title title reveal"><?php echo esc_html( okko_text( 'advantages_title', __( 'Three reasons customers come to us', 'okko' ) ) ); ?></h2>
                <ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="advantages__list reveal">
                    <?php if ( have_rows( 'advantages_items' ) ) : ?>
                        <?php while ( have_rows( 'advantages_items' ) ) : the_row(); ?>
                            <li class="advantages__card card card--dark">
                                <span class="advantages__label section-label section-label--sm">
                                    <span class="icon-circle">
                                        <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                            <use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-' . sanitize_key( get_sub_field( 'icon' ) ) ); ?>"></use>
                                        </svg>
                                    </span>
                                    <span class="section-label__text"><?php echo esc_html( get_sub_field( 'label' ) ); ?></span>
                                </span>
                                <h3 class="title title--second"><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3>
                                <p class="text text--muted"><?php echo nl2br( esc_html( get_sub_field( 'text' ) ) ); ?></p>
                            </li>
                        <?php endwhile; ?>
                    <?php else : ?>
                    <li class="advantages__card card card--dark">
                        <span class="advantages__label section-label section-label--sm">
                            <span class="icon-circle">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-flash"></use>
                                </svg>
                            </span>
                            <span class="section-label__text"><?php esc_html_e( 'Specialization', 'okko' ); ?></span>
                        </span>
                        <h3 class="title title--second"><?php esc_html_e( 'Truck electronics', 'okko' ); ?></h3>
                        <p class="text text--muted">
                            <?php esc_html_e( 'Control units, CPC, EBS, Mercedes-Benz Actros keys, wiring, and chip tuning. We repair components where others recommend replacing the entire unit.', 'okko' ); ?>
                        </p>
                    </li>
                    <li class="advantages__card card card--dark">
                        <span class="advantages__label section-label section-label--sm">
                            <span class="icon-circle">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-complexity"></use>
                                </svg>
                            </span>
                            <span class="section-label__text"><?php esc_html_e( 'Complex repairs', 'okko' ); ?></span>
                        </span>
                        <h3 class="title title--second"><?php esc_html_e( 'We handle complex cases', 'okko' ); ?></h3>
                        <p class="text text--muted">
                            <?php esc_html_e( 'Repairs of any level of complexity — including jobs that other workshops have turned down.', 'okko' ); ?>
                        </p>
                    </li>
                    <li class="advantages__card card card--dark">
                        <span class="advantages__label section-label section-label--sm">
                            <span class="icon-circle">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-road-perspective"></use>
                                </svg>
                            </span>
                            <span class="section-label__text"><?php esc_html_e( 'Roadside assistance', 'okko' ); ?></span>
                        </span>
                        <h3 class="title title--second"><?php esc_html_e( 'Roadside repairs 24/7', 'okko' ); ?></h3>
                        <p class="text text--muted">
                            <?php esc_html_e( 'Not just towing. We come with the necessary equipment and repair the vehicle on-site, 24 hours a day, 7 days a week.', 'okko' ); ?>
                        </p>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </section>
        <?php endif; ?>
        <?php if ( okko_show( 'home_show_services' ) ) : ?>
        <section data-att-vehicles="" class="vehicles">
            <div class="vehicles__container">
                <div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="vehicles__head reveal">
                    <h2 class="vehicles__title title"><?php echo esc_html( okko_text( 'services_title', __( 'Truck, trailer, car transporter', 'okko' ) ) ); ?></h2>
                    <span class="section-label">
                        <span class="icon-circle">
                            <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-engineering"></use>
                            </svg>
                        </span>
                        <span class="section-label__text"><?php echo esc_html( okko_text( 'services_label', __( 'Services', 'okko' ) ) ); ?></span>
                    </span>
                </div>
                <ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="vehicles__list reveal">
                    <?php if ( have_rows( 'service_cards' ) ) : ?>
                        <?php while ( have_rows( 'service_cards' ) ) : the_row(); ?>
                            <?php
                            $service_title = get_sub_field( 'title' );
                            $service_link = get_sub_field( 'link' );
                            $service_link_url = is_array( $service_link ) && ! empty( $service_link['url'] ) ? $service_link['url'] : okko_static_url( 'services.html' );
                            $service_link_title = is_array( $service_link ) && ! empty( $service_link['title'] ) ? $service_link['title'] : __( 'Learn more', 'okko' );
                            $service_link_target = is_array( $service_link ) && ! empty( $service_link['target'] ) ? $service_link['target'] : '_self';
                            ?>
                            <li class="vehicles__card card card--hover-dark">
                                <div class="vehicles__body">
                                    <h3 class="title title--third"><?php echo esc_html( $service_title ); ?></h3>
                                    <p class="text text--muted"><?php echo nl2br( esc_html( get_sub_field( 'text' ) ) ); ?></p>
                                </div>
                                <a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( $service_link_url ); ?>" aria-label="<?php echo esc_attr( sprintf( __( '%1$s: %2$s', 'okko' ), $service_link_title, $service_title ) ); ?>" target="<?php echo esc_attr( $service_link_target ); ?>">
                                    <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                        <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                                    </svg>
                                    <span><?php echo esc_html( $service_link_title ); ?></span>
                                </a>
                            </li>
                        <?php endwhile; ?>
                        <?php $services_all_link = okko_link( 'services_all_link', okko_template_page_url( 'templates/page-services.php', '/services/' ), __( 'View all 19 services', 'okko' ) ); ?>
                        <li class="vehicles__item">
                            <a class="vehicles__all card" href="<?php echo esc_url( $services_all_link['url'] ); ?>" aria-label="<?php echo esc_attr( $services_all_link['title'] ); ?>" target="<?php echo esc_attr( $services_all_link['target'] ); ?>">
                                <svg class="icon" width="46" height="46" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-eye-scan"></use>
                                </svg>
                                <span class="title title--second"><?php echo esc_html( $services_all_link['title'] ); ?></span>
                            </a>
                        </li>
                    <?php else : ?>
                    <li class="vehicles__card card card--hover-dark">
                        <div class="vehicles__body">
                            <h3 class="title title--third"><?php esc_html_e( 'Electronics repair and programming', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Control units, CPC, EBS, Actros keys, wiring, chip tuning', 'okko' ); ?></p>
                        </div>
                        <a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'electronics.html' ) ); ?>"
                            aria-label="<?php esc_attr_e( 'Learn more: Electronics repair and programming', 'okko' ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                            </svg>
                            <span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
                        </a>
                    </li>
                    <li class="vehicles__card card card--hover-dark">
                        <div class="vehicles__body">
                            <h3 class="title title--third"><?php esc_html_e( 'Computer diagnostics', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Fault code reading and troubleshooting of control units', 'okko' ); ?></p>
                        </div>
                        <a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'diagnostics.html' ) ); ?>"
                            aria-label="<?php esc_attr_e( 'Learn more: Computer diagnostics', 'okko' ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                            </svg>
                            <span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
                        </a>
                    </li>
                    <li class="vehicles__card card card--hover-dark">
                        <div class="vehicles__body">
                            <h3 class="title title--third"><?php esc_html_e( 'Engine repair', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Maintenance, oil and filter changes, injectors, camshaft, cylinder head', 'okko' ); ?></p>
                        </div>
                        <a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'engine.html' ) ); ?>"
                            aria-label="<?php esc_attr_e( 'Learn more: Engine repair', 'okko' ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                            </svg>
                            <span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
                        </a>
                    </li>
                    <li class="vehicles__card card card--hover-dark">
                        <div class="vehicles__body">
                            <h3 class="title title--third"><?php esc_html_e( 'Brake repair', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Brake systems for trucks and trailers', 'okko' ); ?></p>
                        </div>
                        <a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'brakes.html' ) ); ?>"
                            aria-label="<?php esc_attr_e( 'Learn more: Brake repair', 'okko' ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                            </svg>
                            <span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
                        </a>
                    </li>
                    <li class="vehicles__card card card--hover-dark">
                        <div class="vehicles__body">
                            <h3 class="title title--third"><?php esc_html_e( 'Chassis diagnostics and repair', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Suspension, axles, steering', 'okko' ); ?></p>
                        </div>
                        <a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'suspension.html' ) ); ?>"
                            aria-label="<?php esc_attr_e( 'Learn more: Chassis diagnostics and repair', 'okko' ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                            </svg>
                            <span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
                        </a>
                    </li>
                    <li class="vehicles__card card card--hover-dark">
                        <div class="vehicles__body">
                            <h3 class="title title--third"><?php esc_html_e( 'Gearbox, clutch and transmission', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Gearbox, clutch, driveshaft, gearbox oil', 'okko' ); ?></p>
                        </div>
                        <a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'transmission.html' ) ); ?>"
                            aria-label="<?php esc_attr_e( 'Learn more: Gearbox, clutch and transmission', 'okko' ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                            </svg>
                            <span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
                        </a>
                    </li>
                    <li class="vehicles__card card card--hover-dark">
                        <div class="vehicles__body">
                            <h3 class="title title--third"><?php esc_html_e( 'Pneumatics', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Truck and trailer air systems', 'okko' ); ?></p>
                        </div>
                        <a class="vehicles__button btn btn--blue btn--full" href="<?php echo esc_url( okko_static_url( 'pneumatics.html' ) ); ?>"
                            aria-label="<?php esc_attr_e( 'Learn more: Pneumatics', 'okko' ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                            </svg>
                            <span><?php esc_html_e( 'Learn more', 'okko' ); ?></span>
                        </a>
                    </li>
                    <li class="vehicles__item">
                        <a class="vehicles__all card" href="<?php echo esc_url( okko_static_url( 'services.html' ) ); ?>" aria-label="<?php esc_attr_e( 'View all 19 services', 'okko' ); ?>">
                            <svg class="icon" width="46" height="46" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-eye-scan"></use>
                            </svg>
                            <span class="title title--second"><?php esc_html_e( 'View all 19 services', 'okko' ); ?></span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </section>
        <?php endif; ?>
        <?php if ( okko_show( 'home_show_complex' ) ) : ?>
        <section data-att-complex="" class="complex">
            <?php
            $complex_desktop_image = okko_img( 'complex_desktop_image', get_template_directory_uri() . '/assets/img/home/complex-repairs.webp', __( 'Mechanic repairing a truck at OKKO-Service', 'okko' ) );
            $complex_mobile_image = okko_img( 'complex_mobile_image', get_template_directory_uri() . '/assets/img/home/complex-repairs-mobile.webp', __( 'Mechanic repairing a truck at OKKO-Service', 'okko' ) );
            ?>
            <picture class="complex__picture">
                <source srcset="<?php echo esc_url( $complex_desktop_image['url'] ); ?>" media="(min-width: 51.311em)" width="1010"
                    height="1461" type="image/webp">
                <img class="complex__image" src="<?php echo esc_url( $complex_mobile_image['url'] ); ?>" width="1039"
                    height="1514" alt="<?php echo esc_attr( $complex_mobile_image['alt'] ); ?>" loading="lazy">
            </picture>
            <div class="complex__container">
                <div class="complex__content">
                    <div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                        class="complex__head reveal">
                        <h2 class="title">
                            <?php echo esc_html( okko_text( 'complex_title_before', __( 'A service that takes', 'okko' ) ) ); ?>
                            <span class="complex__accent"><?php echo esc_html( okko_text( 'complex_title_accent', __( 'on what others turn down', 'okko' ) ) ); ?></span>
                        </h2>
                        <p class="text">
                            <?php echo nl2br( esc_html( okko_text( 'complex_text', __( 'OKKO-Service is a service center for trucks, trailers, and car transporters in Perl, at the crossroads of Germany, Luxembourg, and France. Our main specialization is truck electronics: repair and programming of control units, including complex cases.', 'okko' ) ) ) ); ?>
                        </p>
                    </div>
                    <ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                        class="complex__list reveal">
                        <?php if ( have_rows( 'complex_features' ) ) : ?>
                            <?php while ( have_rows( 'complex_features' ) ) : the_row(); ?>
                                <li class="complex__card card">
                                    <span class="badge badge--yellow"><?php echo esc_html( get_sub_field( 'badge' ) ); ?></span>
                                    <h3 class="title title--third"><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3>
                                    <p class="text text--muted"><?php echo nl2br( esc_html( get_sub_field( 'text' ) ) ); ?></p>
                                </li>
                            <?php endwhile; ?>
                        <?php else : ?>
                        <li class="complex__card card">
                            <span class="badge badge--yellow"><?php esc_html_e( 'Price', 'okko' ); ?></span>
                            <h3 class="title title--third"><?php esc_html_e( 'Cost estimate before work begins', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'We agree on the scope of work and the cost before starting the repair.', 'okko' ); ?></p>
                        </li>
                        <li class="complex__card card">
                            <span class="badge badge--yellow"><?php esc_html_e( 'Warranty', 'okko' ); ?></span>
                            <h3 class="title title--third"><?php esc_html_e( 'We stand behind our work', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Warranty on all completed repairs.', 'okko' ); ?></p>
                        </li>
                        <li class="complex__card card">
                            <span class="badge badge--yellow"><?php esc_html_e( 'Business', 'okko' ); ?></span>
                            <h3 class="title title--third"><?php esc_html_e( 'VAT invoice', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Full set of documents for transport companies.', 'okko' ); ?></p>
                        </li>
                        <li class="complex__card card">
                            <span class="badge badge--yellow"><?php esc_html_e( 'Location', 'okko' ); ?></span>
                            <h3 class="title title--third"><?php esc_html_e( '200 m from the A8 exit', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( '14 km from the A64. No need to drive into the city.', 'okko' ); ?></p>
                        </li>
                        <?php endif; ?>
                    </ul>
                    <div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                        class="complex__actions reveal">
                        <?php $complex_about_link = okko_link( 'complex_about_link', okko_static_url( 'about.html' ), __( 'About us', 'okko' ) ); ?>
                        <a class="btn btn--blue btn--full" href="<?php echo esc_url( $complex_about_link['url'] ); ?>" aria-label="<?php echo esc_attr( $complex_about_link['title'] ); ?>" target="<?php echo esc_attr( $complex_about_link['target'] ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-about"></use>
                            </svg>
                            <span><?php echo esc_html( $complex_about_link['title'] ); ?></span>
                        </a>
                        <?php $complex_fleet_link = okko_link( 'complex_fleet_link', okko_static_url( 'fleet.html' ), __( 'For companies', 'okko' ) ); ?>
                        <a class="btn btn--yellow btn--full" href="<?php echo esc_url( $complex_fleet_link['url'] ); ?>" aria-label="<?php echo esc_attr( $complex_fleet_link['title'] ); ?>" target="<?php echo esc_attr( $complex_fleet_link['target'] ); ?>">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-suitcase"></use>
                            </svg>
                            <span><?php echo esc_html( $complex_fleet_link['title'] ); ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>
        <?php if ( okko_show( 'home_show_stats' ) ) : ?>
        <div data-att-numbers="" class="numbers">
            <div class="numbers__container">
                <ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="numbers__list reveal">
                    <?php if ( have_rows( 'stats_items' ) ) : ?>
                        <?php while ( have_rows( 'stats_items' ) ) : the_row(); ?>
                            <li class="numbers__card card card--flat-mobile">
                                <svg class="numbers__icon icon" width="52" height="52" aria-hidden="true" focusable="false">
                                    <use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-' . sanitize_key( get_sub_field( 'icon' ) ) ); ?>"></use>
                                </svg>
                                <div class="numbers__body">
                                    <p class="numbers__value title"><?php echo esc_html( get_sub_field( 'value' ) ); ?></p>
                                    <p class="text text--muted"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    <?php else : ?>
                    <li class="numbers__card card card--flat-mobile">
                        <svg class="numbers__icon icon" width="52" height="52" aria-hidden="true" focusable="false">
                            <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-experience"></use>
                        </svg>
                        <div class="numbers__body">
                            <p class="numbers__value title">10+</p>
                            <p class="text text--muted"><?php esc_html_e( 'years of experience in truck repair', 'okko' ); ?></p>
                        </div>
                    </li>
                    <li class="numbers__card card card--flat-mobile">
                        <svg class="numbers__icon icon" width="52" height="52" aria-hidden="true" focusable="false">
                            <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-settings-gear"></use>
                        </svg>
                        <div class="numbers__body">
                            <p class="numbers__value title">1 500+</p>
                            <p class="text text--muted"><?php esc_html_e( 'vehicles repaired', 'okko' ); ?></p>
                        </div>
                    </li>
                    <li class="numbers__card card card--flat-mobile">
                        <svg class="numbers__icon icon" width="52" height="52" aria-hidden="true" focusable="false">
                            <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-customer"></use>
                        </svg>
                        <div class="numbers__body">
                            <p class="numbers__value title">100+</p>
                            <p class="text text--muted"><?php esc_html_e( 'regular clients — transport companies', 'okko' ); ?></p>
                        </div>
                    </li>
                    <li class="numbers__card card card--flat-mobile">
                        <svg class="numbers__icon icon" width="52" height="52" aria-hidden="true" focusable="false">
                            <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-road"></use>
                        </svg>
                        <div class="numbers__body">
                            <p class="numbers__value title">24/7</p>
                            <p class="text text--muted"><?php esc_html_e( 'roadside assistance', 'okko' ); ?></p>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>
        <?php if ( okko_show( 'home_show_brands' ) ) : ?>
        <section data-att-brands="" class="brands">
            <div class="brands__container">
                <h2 data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="brands__title title reveal"><?php echo esc_html( okko_text( 'brands_title', __( 'Brands we work with', 'okko' ) ) ); ?></h2>
                <ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="brands__list reveal">
                    <?php $brand_logos = function_exists( 'get_field' ) ? get_field( 'brand_logos', 'option' ) : []; ?>
                    <?php if ( is_array( $brand_logos ) && ! empty( $brand_logos ) ) : ?>
                        <?php foreach ( $brand_logos as $brand_logo ) : ?>
                            <?php if ( is_array( $brand_logo ) && ! empty( $brand_logo['url'] ) ) : ?>
                                <li class="brands__card card card--flat-mobile">
                                    <?php $brand_logo_size = okko_logo_size( $brand_logo ); ?>
                                    <img class="brands__logo" data-att-image-sizes-ignore="" src="<?php echo esc_url( $brand_logo['url'] ); ?>" width="<?php echo esc_attr( $brand_logo_size[0] ); ?>" height="<?php echo esc_attr( $brand_logo_size[1] ); ?>" alt="<?php echo esc_attr( ! empty( $brand_logo['alt'] ) ? $brand_logo['alt'] : ( $brand_logo['title'] ?? '' ) ); ?>" loading="lazy">
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else : ?>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore="" src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/man.svg"
                            width="80" height="45" alt="MAN" loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore=""
                            src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/mercedes-benz.svg" width="80" height="80" alt="Mercedes-Benz"
                            loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore="" src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/renault.svg"
                            width="61" height="80" alt="Renault Trucks" loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore="" src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/scania.svg"
                            width="80" height="77" alt="Scania" loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore="" src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/volvo.svg"
                            width="80" height="80" alt="Volvo" loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" width="128" height="66" alt="Rolfo" loading="lazy"
                            src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/logo-r-shield.webp">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore=""
                            src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/kassbohrer.svg" width="182" height="24" alt="Kässbohrer"
                            loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore="" src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/daf.svg"
                            width="116" height="32" alt="DAF" loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore="" src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/iveco.svg"
                            width="154" height="26" alt="IVECO" loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore=""
                            src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/schmitz-cargobull.svg" width="177" height="59"
                            alt="Schmitz Cargobull" loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore="" src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/krone.svg"
                            width="185" height="31" alt="Krone" loading="lazy">
                    </li>
                    <li class="brands__card card card--flat-mobile">
                        <img class="brands__logo" data-att-image-sizes-ignore=""
                            src="<?php echo get_template_directory_uri(); ?>/assets/img/brands/schwarzmueller.svg" width="200" height="26" alt="Schwarzmüller"
                            loading="lazy">
                    </li>
                            <?php endif; ?>
                </ul>
            </div>
        </section>
        <?php endif; ?>
        <?php if ( okko_show( 'home_show_amenities' ) ) : ?>
        <section data-att-amenities="" class="amenities">
            <div class="amenities__container">
                <div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="amenities__head reveal">
                    <h2 class="title"><?php echo esc_html( okko_text( 'amenities_title', __( 'A place to wait', 'okko' ) ) ); ?></h2>
                    <span class="amenities__label section-label">
                        <span class="icon-circle">
                            <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-settings"></use>
                            </svg>
                        </span>
                        <span class="section-label__text"><?php echo esc_html( okko_text( 'amenities_label', __( 'While your vehicle is being repaired', 'okko' ) ) ); ?></span>
                    </span>
                    <p class="amenities__text text">
                        <?php echo nl2br( esc_html( okko_text( 'amenities_text', __( 'The driver doesn’t have to wait in the cab — there’s a place to relax and take a shower.', 'okko' ) ) ) ); ?>
                    </p>
                </div>
                <ul data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="amenities__list reveal">
                    <?php
                    $amenity_fallbacks = [
                        [ 'image' => 'parking.webp', 'alt' => __( 'Truck parking on the OKKO-Service premises', 'okko' ), 'icon' => 'parking', 'title' => __( 'Parking', 'okko' ), 'text' => __( 'Space for a truck and trailer on the service center premises', 'okko' ), 'width' => 853, 'height' => 1280 ],
                        [ 'image' => 'lounge.webp', 'alt' => __( 'Lounge area for drivers at OKKO-Service', 'okko' ), 'icon' => 'sofa', 'title' => __( 'Lounge area', 'okko' ), 'text' => __( 'A comfortable place to wait while your vehicle is being repaired', 'okko' ), 'width' => 853, 'height' => 1280 ],
                        [ 'image' => 'shower-water.webp', 'alt' => __( 'Shower for drivers at OKKO-Service', 'okko' ), 'icon' => 'shower', 'title' => __( 'Shower', 'okko' ), 'text' => __( 'Please check availability with our staff', 'okko' ), 'width' => 1280, 'height' => 718 ],
                        [ 'image' => 'kitchen.webp', 'alt' => __( 'Kitchen with coffee for drivers at OKKO-Service', 'okko' ), 'icon' => 'coffee', 'title' => __( 'Coffee', 'okko' ), 'text' => __( 'Please check availability with our staff', 'okko' ), 'width' => 1280, 'height' => 853 ],
                    ];
                    ?>
                    <?php if ( have_rows( 'amenity_items' ) ) : ?>
                        <?php $amenity_index = 0; ?>
                        <?php while ( have_rows( 'amenity_items' ) ) : the_row(); ?>
                            <?php
                            $amenity_fallback = $amenity_fallbacks[ $amenity_index ] ?? [ 'image' => 'parking.webp', 'alt' => '', 'icon' => 'parking', 'title' => '', 'text' => '', 'width' => 853, 'height' => 1280 ];
                            $amenity_image = get_sub_field( 'image' );
                            $amenity_image_url = is_array( $amenity_image ) && ! empty( $amenity_image['url'] ) ? $amenity_image['url'] : get_template_directory_uri() . '/assets/img/waiting/' . $amenity_fallback['image'];
                            $amenity_image_alt = is_array( $amenity_image ) && ! empty( $amenity_image['alt'] ) ? $amenity_image['alt'] : $amenity_fallback['alt'];
                            $amenity_icon = get_sub_field( 'icon' ) ?: $amenity_fallback['icon'];
                            $amenity_title = get_sub_field( 'title' ) ?: $amenity_fallback['title'];
                            $amenity_text = get_sub_field( 'text' ) ?: $amenity_fallback['text'];
                            ?>
                            <li class="amenities__card card">
                                <div class="amenities__figure">
                                    <div class="amenities__media">
                                        <img class="amenities__image ibg" width="<?php echo esc_attr( is_array( $amenity_image ) ? ( $amenity_image['width'] ?? $amenity_fallback['width'] ) : $amenity_fallback['width'] ); ?>" height="<?php echo esc_attr( is_array( $amenity_image ) ? ( $amenity_image['height'] ?? $amenity_fallback['height'] ) : $amenity_fallback['height'] ); ?>" alt="<?php echo esc_attr( $amenity_image_alt ); ?>" loading="lazy" src="<?php echo esc_url( $amenity_image_url ); ?>">
                                    </div>
                                    <span class="amenities__icon">
                                        <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                            <use href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-' . sanitize_key( $amenity_icon ) ); ?>"></use>
                                        </svg>
                                    </span>
                                </div>
                                <div class="amenities__body">
                                    <h3 class="amenities__title title title--third"><?php echo esc_html( $amenity_title ); ?></h3>
                                    <p class="text text--muted"><?php echo nl2br( esc_html( $amenity_text ) ); ?></p>
                                </div>
                            </li>
                            <?php $amenity_index++; ?>
                        <?php endwhile; ?>
                    <?php else : ?>
                    <li class="amenities__card card">
                        <div class="amenities__figure">
                            <div class="amenities__media">
                                <img class="amenities__image ibg" width="853" height="1280"
                                    alt="<?php esc_attr_e( 'Truck parking on the OKKO-Service premises', 'okko' ); ?>" loading="lazy"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/img/waiting/parking.webp">
                            </div>
                            <span class="amenities__icon">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-parking"></use>
                                </svg>
                            </span>
                        </div>
                        <div class="amenities__body">
                            <h3 class="amenities__title title title--third"><?php esc_html_e( 'Parking', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Space for a truck and trailer on the service center premises', 'okko' ); ?></p>
                        </div>
                    </li>
                    <li class="amenities__card card">
                        <div class="amenities__figure">
                            <div class="amenities__media">
                                <img class="amenities__image ibg" width="853" height="1280"
                                    alt="<?php esc_attr_e( 'Lounge area for drivers at OKKO-Service', 'okko' ); ?>" loading="lazy"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/img/waiting/lounge.webp">
                            </div>
                            <span class="amenities__icon">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-sofa"></use>
                                </svg>
                            </span>
                        </div>
                        <div class="amenities__body">
                            <h3 class="amenities__title title title--third"><?php esc_html_e( 'Lounge area', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'A comfortable place to wait while your vehicle is being repaired', 'okko' ); ?>
                            </p>
                        </div>
                    </li>
                    <li class="amenities__card card">
                        <div class="amenities__figure">
                            <div class="amenities__media">
                                <img class="amenities__image ibg" width="1280" height="718"
                                    alt="<?php esc_attr_e( 'Shower for drivers at OKKO-Service', 'okko' ); ?>" loading="lazy"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/img/waiting/shower-water.webp">
                            </div>
                            <span class="amenities__icon">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-shower"></use>
                                </svg>
                            </span>
                        </div>
                        <div class="amenities__body">
                            <h3 class="amenities__title title title--third"><?php esc_html_e( 'Shower', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Please check availability with our staff', 'okko' ); ?></p>
                        </div>
                    </li>
                    <li class="amenities__card card">
                        <div class="amenities__figure">
                            <div class="amenities__media">
                                <img class="amenities__image ibg" width="1280" height="853"
                                    alt="<?php esc_attr_e( 'Kitchen with coffee for drivers at OKKO-Service', 'okko' ); ?>" loading="lazy"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/img/waiting/kitchen.webp">
                            </div>
                            <span class="amenities__icon">
                                <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-coffee"></use>
                                </svg>
                            </span>
                        </div>
                        <div class="amenities__body">
                            <h3 class="amenities__title title title--third"><?php esc_html_e( 'Coffee', 'okko' ); ?></h3>
                            <p class="text text--muted"><?php esc_html_e( 'Please check availability with our staff', 'okko' ); ?></p>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
                <?php $amenities_link = okko_link( 'amenities_link', okko_static_url( 'waiting.html' ), __( 'Learn more', 'okko' ) ); ?>
                <a data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="amenities__button btn btn--blue btn--full reveal" href="<?php echo esc_url( $amenities_link['url'] ); ?>"
                    aria-label="<?php echo esc_attr( $amenities_link['title'] . ': ' . okko_text( 'amenities_title', __( 'A place to wait', 'okko' ) ) ); ?>" target="<?php echo esc_attr( $amenities_link['target'] ); ?>">
                    <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                        <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-question"></use>
                    </svg>
                    <span><?php echo esc_html( $amenities_link['title'] ); ?></span>
                </a>
            </div>
        </section>
        <?php endif; ?>
        <?php if ( okko_show( 'home_show_reviews' ) ) : ?>
        <section data-att-reviews="" class="reviews">
            <div class="reviews__container">
                <div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="reviews__head reveal">
                    <h2 class="reviews__title title"><?php echo esc_html( okko_text( 'reviews_title', __( 'What our customers say', 'okko' ) ) ); ?></h2>
                    <span class="reviews__label section-label">
                        <span class="icon-circle">
                            <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-writing"></use>
                            </svg>
                        </span>
                        <span class="section-label__text"><?php echo esc_html( okko_text( 'reviews_label', __( 'Reviews', 'okko' ) ) ); ?></span>
                    </span>
                    <p class="reviews__text text">
                        <?php echo nl2br( esc_html( okko_text( 'reviews_text', __( 'This section will feature real Google reviews. Before launch, it will be filled with genuine customer reviews from Google.', 'okko' ) ) ) ); ?>
                    </p>
                </div>
                <div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="reviews__body reveal">
                    <div data-att-slider="" class="reviews__slider swiper">
                        <ul class="swiper-wrapper">
                            <?php if ( have_rows( 'review_items' ) ) : ?>
                                <?php $review_index = 0; ?>
                                <?php while ( have_rows( 'review_items' ) ) : the_row(); ?>
                                    <?php
                                    $review_fallbacks = [
                                        __( 'Placeholder for a real customer review. Before launch, this section will be filled with genuine reviews from Google.', 'okko' ),
                                        __( 'Placeholder for a customer review of medium length, a little longer than the first one. It will be replaced with a genuine review from Google.', 'okko' ),
                                        __( 'Placeholder for a longer customer review. It checks how the cards behave when the text takes six lines. Before launch, this section will be filled with genuine reviews from Google.', 'okko' ),
                                        __( 'Placeholder for a short customer review. Before launch, it will be replaced with a genuine review from Google.', 'okko' ),
                                        __( 'Placeholder for a detailed review: the driver describes the breakdown, the repair and the waiting time. Before launch, it will be replaced with a genuine review from Google.', 'okko' ),
                                        __( 'Placeholder for a real customer review. Before launch, this section will be filled with genuine reviews from Google.', 'okko' ),
                                    ];
                                    $review_author = get_sub_field( 'author' ) ?: 'Natalia K.';
                                    $review_date = get_sub_field( 'date' ) ?: __( '3 months ago', 'okko' );
                                    $review_comment = get_sub_field( 'comment' ) ?: ( $review_fallbacks[ $review_index ] ?? $review_fallbacks[0] );
                                    $review_avatar = get_sub_field( 'avatar' );
                                    $review_avatar_url = is_array( $review_avatar ) && ! empty( $review_avatar['url'] ) ? $review_avatar['url'] : get_template_directory_uri() . '/assets/img/home/review-avatar.webp';
                                    $review_avatar_alt = is_array( $review_avatar ) && ! empty( $review_avatar['alt'] ) ? $review_avatar['alt'] : 'Natalia K.';
                                    ?>
                                    <li class="reviews__slide swiper-slide">
                                        <figure class="reviews__card card card--flat">
                                            <svg class="reviews__stars icon" width="112" height="15" role="img" aria-label="<?php esc_attr_e( 'Rated 5 out of 5', 'okko' ); ?>" focusable="false">
                                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-rating-stars"></use>
                                            </svg>
                                            <figcaption class="reviews__author">
                                                <span class="reviews__avatar">
                                                    <img class="ibg" width="133" height="200" alt="<?php echo esc_attr( $review_avatar_alt ); ?>" loading="lazy" src="<?php echo esc_url( $review_avatar_url ); ?>">
                                                </span>
                                                <span class="reviews__person">
                                                    <span class="reviews__name title title--fourth"><?php echo esc_html( $review_author ); ?></span>
                                                    <span class="text text--caption text--muted"><?php echo esc_html( $review_date ); ?></span>
                                                </span>
                                            </figcaption>
                                            <blockquote class="reviews__quote">
                                                <p class="reviews__comment text text--muted"><?php echo nl2br( esc_html( $review_comment ) ); ?></p>
                                            </blockquote>
                                        </figure>
                                    </li>
                                    <?php $review_index++; ?>
                                <?php endwhile; ?>
                            <?php else : ?>
                            <li class="reviews__slide swiper-slide">
                                <figure class="reviews__card card card--flat">
                                    <svg class="reviews__stars icon" width="112" height="15" role="img"
                                        aria-label="<?php esc_attr_e( 'Rated 5 out of 5', 'okko' ); ?>" focusable="false">
                                        <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-rating-stars"></use>
                                    </svg>
                                    <figcaption class="reviews__author">
                                        <span class="reviews__avatar">
                                            <img class="ibg" width="133" height="200" alt="Natalia K." loading="lazy"
                                                src="<?php echo get_template_directory_uri(); ?>/assets/img/home/review-avatar.webp">
                                        </span>
                                        <span class="reviews__person">
                                            <span class="reviews__name title title--fourth">Natalia K.</span>
                                            <span class="text text--caption text--muted"><?php esc_html_e( '3 months ago', 'okko' ); ?></span>
                                        </span>
                                    </figcaption>
                                    <blockquote class="reviews__quote">
                                        <p class="reviews__comment text text--muted">
                                            <?php esc_html_e( 'Placeholder for a real customer review. Before launch, this section will be filled with genuine reviews from Google.', 'okko' ); ?>
                                        </p>
                                    </blockquote>
                                </figure>
                            </li>
                            <li class="reviews__slide swiper-slide">
                                <figure class="reviews__card card card--flat">
                                    <svg class="reviews__stars icon" width="112" height="15" role="img"
                                        aria-label="<?php esc_attr_e( 'Rated 5 out of 5', 'okko' ); ?>" focusable="false">
                                        <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-rating-stars"></use>
                                    </svg>
                                    <figcaption class="reviews__author">
                                        <span class="reviews__avatar">
                                            <img class="ibg" width="133" height="200" alt="Natalia K." loading="lazy"
                                                src="<?php echo get_template_directory_uri(); ?>/assets/img/home/review-avatar.webp">
                                        </span>
                                        <span class="reviews__person">
                                            <span class="reviews__name title title--fourth">Natalia K.</span>
                                            <span class="text text--caption text--muted"><?php esc_html_e( '3 months ago', 'okko' ); ?></span>
                                        </span>
                                    </figcaption>
                                    <blockquote class="reviews__quote">
                                        <p class="reviews__comment text text--muted">
                                            <?php esc_html_e( 'Placeholder for a customer review of medium length, a little longer than the first one. It will be replaced with a genuine review from Google.', 'okko' ); ?>
                                        </p>
                                    </blockquote>
                                </figure>
                            </li>
                            <li class="reviews__slide swiper-slide">
                                <figure class="reviews__card card card--flat">
                                    <svg class="reviews__stars icon" width="112" height="15" role="img"
                                        aria-label="<?php esc_attr_e( 'Rated 5 out of 5', 'okko' ); ?>" focusable="false">
                                        <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-rating-stars"></use>
                                    </svg>
                                    <figcaption class="reviews__author">
                                        <span class="reviews__avatar">
                                            <img class="ibg" width="133" height="200" alt="Natalia K." loading="lazy"
                                                src="<?php echo get_template_directory_uri(); ?>/assets/img/home/review-avatar.webp">
                                        </span>
                                        <span class="reviews__person">
                                            <span class="reviews__name title title--fourth">Natalia K.</span>
                                            <span class="text text--caption text--muted"><?php esc_html_e( '3 months ago', 'okko' ); ?></span>
                                        </span>
                                    </figcaption>
                                    <blockquote class="reviews__quote">
                                        <p class="reviews__comment text text--muted">
                                            <?php esc_html_e( 'Placeholder for a longer customer review. It checks how the cards behave when the text takes six lines. Before launch, this section will be filled with genuine reviews from Google.', 'okko' ); ?>
                                        </p>
                                    </blockquote>
                                </figure>
                            </li>
                            <li class="reviews__slide swiper-slide">
                                <figure class="reviews__card card card--flat">
                                    <svg class="reviews__stars icon" width="112" height="15" role="img"
                                        aria-label="<?php esc_attr_e( 'Rated 5 out of 5', 'okko' ); ?>" focusable="false">
                                        <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-rating-stars"></use>
                                    </svg>
                                    <figcaption class="reviews__author">
                                        <span class="reviews__avatar">
                                            <img class="ibg" width="133" height="200" alt="Natalia K." loading="lazy"
                                                src="<?php echo get_template_directory_uri(); ?>/assets/img/home/review-avatar.webp">
                                        </span>
                                        <span class="reviews__person">
                                            <span class="reviews__name title title--fourth">Natalia K.</span>
                                            <span class="text text--caption text--muted"><?php esc_html_e( '3 months ago', 'okko' ); ?></span>
                                        </span>
                                    </figcaption>
                                    <blockquote class="reviews__quote">
                                        <p class="reviews__comment text text--muted">
                                            <?php esc_html_e( 'Placeholder for a short customer review. Before launch, it will be replaced with a genuine review from Google.', 'okko' ); ?>
                                        </p>
                                    </blockquote>
                                </figure>
                            </li>
                            <li class="reviews__slide swiper-slide">
                                <figure class="reviews__card card card--flat">
                                    <svg class="reviews__stars icon" width="112" height="15" role="img"
                                        aria-label="<?php esc_attr_e( 'Rated 5 out of 5', 'okko' ); ?>" focusable="false">
                                        <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-rating-stars"></use>
                                    </svg>
                                    <figcaption class="reviews__author">
                                        <span class="reviews__avatar">
                                            <img class="ibg" width="133" height="200" alt="Natalia K." loading="lazy"
                                                src="<?php echo get_template_directory_uri(); ?>/assets/img/home/review-avatar.webp">
                                        </span>
                                        <span class="reviews__person">
                                            <span class="reviews__name title title--fourth">Natalia K.</span>
                                            <span class="text text--caption text--muted"><?php esc_html_e( '3 months ago', 'okko' ); ?></span>
                                        </span>
                                    </figcaption>
                                    <blockquote class="reviews__quote">
                                        <p class="reviews__comment text text--muted">
                                            <?php esc_html_e( 'Placeholder for a detailed review: the driver describes the breakdown, the repair and the waiting time. Before launch, it will be replaced with a genuine review from Google.', 'okko' ); ?>
                                        </p>
                                    </blockquote>
                                </figure>
                            </li>
                            <li class="reviews__slide swiper-slide">
                                <figure class="reviews__card card card--flat">
                                    <svg class="reviews__stars icon" width="112" height="15" role="img"
                                        aria-label="<?php esc_attr_e( 'Rated 5 out of 5', 'okko' ); ?>" focusable="false">
                                        <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-rating-stars"></use>
                                    </svg>
                                    <figcaption class="reviews__author">
                                        <span class="reviews__avatar">
                                            <img class="ibg" width="133" height="200" alt="Natalia K." loading="lazy"
                                                src="<?php echo get_template_directory_uri(); ?>/assets/img/home/review-avatar.webp">
                                        </span>
                                        <span class="reviews__person">
                                            <span class="reviews__name title title--fourth">Natalia K.</span>
                                            <span class="text text--caption text--muted"><?php esc_html_e( '3 months ago', 'okko' ); ?></span>
                                        </span>
                                    </figcaption>
                                    <blockquote class="reviews__quote">
                                        <p class="reviews__comment text text--muted">
                                            <?php esc_html_e( 'Placeholder for a real customer review. Before launch, this section will be filled with genuine reviews from Google.', 'okko' ); ?>
                                        </p>
                                    </blockquote>
                                </figure>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div data-att-slider-nav="" class="reviews__nav">
                        <button type="button" class="reviews__button reviews__button--prev swiper-button-prev"
                            aria-label="<?php esc_attr_e( 'Previous review', 'okko' ); ?>">
                            <svg class="icon" width="12" height="16" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-slider-arrow"></use>
                            </svg>
                        </button>
                        <button type="button" class="reviews__button swiper-button-next" aria-label="<?php esc_attr_e( 'Next review', 'okko' ); ?>">
                            <svg class="icon" width="12" height="16" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-slider-arrow"></use>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>
        <?php if ( okko_show( 'home_show_request' ) ) : ?>
        <section data-att-request="" class="request request--wide">
            <div class="request__container">
                <div data-att-watcher="" data-att-watcher-once="" data-att-watcher-threshold="0.1"
                    class="request__head reveal">
                    <span class="section-label">
                        <span class="icon-circle">
                            <svg class="icon" width="16" height="16" aria-hidden="true" focusable="false">
                                <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-contact-us"></use>
                            </svg>
                        </span>
                        <span class="section-label__text"><?php echo esc_html( okko_text( 'request_label', __( 'Contact', 'okko' ) ) ); ?></span>
                    </span>
                    <h2 class="title"><?php echo esc_html( okko_text( 'request_title', __( 'Call us or send a request', 'okko' ) ) ); ?></h2>
                </div>
                <?php get_template_part( 'template-parts/request-card' ); ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>