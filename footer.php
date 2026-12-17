<footer data-att-footer="" class="footer">
    <div class="footer__container">
        <div data-att-watcher="" data-att-watcher-once="" class="footer__contacts reveal">
            <?php
            $contact_phone = okko_text('contact_phone', '+49 160 97322294', 'option');
            $contact_phone_url = str_replace(' ', '', $contact_phone);
            $contact_lat = okko_text('contact_lat', '49.4740', 'option');
            $contact_lng = okko_text('contact_lng', '6.37540', 'option');
            $contact_map_fallback = sprintf(
                'https://maps.google.com/maps?q=%s,%s&z=15&hl=en&output=embed',
                rawurlencode($contact_lat),
                rawurlencode($contact_lng)
            );
            $contact_map_url = okko_text('contact_map_url', $contact_map_fallback, 'option');
            $contact_directions_url = add_query_arg(
                array('api' => '1', 'destination' => $contact_lat . ',' . $contact_lng),
                'https://www.google.com/maps/dir/'
            );
            $contact_directions_field = okko_language_field('contact_directions_link', null, 'option');
            $contact_directions_link = is_array($contact_directions_field) && !empty($contact_directions_field['url'])
                ? [
                    'url' => $contact_directions_field['url'],
                    'title' => $contact_directions_field['title'] ?: __( 'Get directions', 'okko' ),
                    'target' => $contact_directions_field['target'] ?: '_self',
                ]
                : ['url' => $contact_directions_url, 'title' => __( 'Get directions', 'okko' ), 'target' => '_blank'];
            ?>
            <address class="footer__card">
                <ul class="footer__info">
                    <li class="footer__info-item">
                        <span class="footer__info-icon">
                            <svg class="icon" width="18" height="18" aria-hidden="true" focusable="false">
                                <use
                                    href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-phone">
                                </use>
                            </svg>
                        </span>
                        <span class="footer__info-body">
                            <a class="footer__info-value link" href="tel:<?php echo esc_attr($contact_phone_url); ?>"
                                aria-label="<?php echo esc_attr(sprintf(__('Call OKKO-Service: %s', 'okko'), $contact_phone)); ?>"><?php echo esc_html($contact_phone); ?></a>
                            <span
                                class="footer__info-note text text--caption text--muted"><?php echo esc_html(okko_language_field('contact_phone_caption', __( '24/7, 7 days a week', 'okko' ), 'option')); ?></span>
                        </span>
                    </li>
                    <li class="footer__messengers">
                        <?php get_template_part( 'template-parts/messengers', null, array( 'variant' => 'footer' ) ); ?>
                    </li>
                    <li class="footer__info-item">
                        <span class="footer__info-icon">
                            <svg class="icon" width="14" height="18" aria-hidden="true" focusable="false">
                                <use
                                    href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-pin-small">
                                </use>
                            </svg>
                        </span>
                        <span class="footer__info-body">
                            <span
                                class="footer__info-value"><?php echo esc_html(okko_language_field('contact_address', 'Trierer Str. 51, 66706 Perl', 'option')); ?></span>
                        </span>
                    </li>
                    <li class="footer__info-item">
                        <span class="footer__info-icon">
                            <svg class="icon" width="18" height="18" aria-hidden="true" focusable="false">
                                <use
                                    href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-clock">
                                </use>
                            </svg>
                        </span>
                        <span class="footer__info-body">
                            <span
                                class="footer__info-value"><?php echo esc_html(okko_language_field('contact_opening_hours', __( 'Mon–Fri 08:00–18:00', 'okko' ), 'option')); ?></span>
                            <span
                                class="footer__info-note text text--caption text--muted"><?php echo esc_html(okko_language_field('contact_opening_hours_caption', __( 'Emergency assistance — 24/7, 7 days a week.', 'okko' ), 'option')); ?></span>
                        </span>
                    </li>
                    <li class="footer__info-item">
                        <span class="footer__info-icon">
                            <svg class="icon" width="18" height="18" aria-hidden="true" focusable="false">
                                <use
                                    href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-route">
                                </use>
                            </svg>
                        </span>
                        <span class="footer__info-body">
                            <span
                                class="footer__info-value"><?php echo esc_html(okko_language_field('contact_directions_note', __( 'Exit 8 A8 (Saarbrücken–Luxembourg), 14 km from A64', 'okko' ), 'option')); ?></span>
                        </span>
                    </li>
                    <li class="footer__info-item">
                        <span class="footer__info-icon">
                            <svg class="icon" width="20" height="20" aria-hidden="true" focusable="false">
                                <use
                                    href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-location">
                                </use>
                            </svg>
                        </span>
                        <span class="footer__info-body">
                            <span
                                class="footer__info-value"><?php echo esc_html($contact_lat . ', ' . $contact_lng); ?></span>
                        </span>
                    </li>
                </ul>
            </address>
            <?php
            // Map iframe is printed server-side (not injected by main.min.js) so Real Cookie Banner's
            // content blocker can find it in the HTML and hold it back until the visitor consents.
            ?>
            <div class="footer__map">
                <iframe src="<?php echo esc_url($contact_map_url); ?>"
                    title="<?php echo esc_attr(sprintf(__('Map: OKKO-Service, %s', 'okko'), okko_language_field('contact_address', 'Trierer Str. 51, 66706 Perl', 'option'))); ?>"
                    width="636" height="400" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
            <a class="footer__directions btn btn--yellow btn--full"
                href="<?php echo esc_url($contact_directions_link['url']); ?>"
                target="<?php echo esc_attr($contact_directions_link['target']); ?>" rel="noopener noreferrer"
                aria-label="<?php echo esc_attr(sprintf(__('%s to OKKO-Service in Google Maps', 'okko'), $contact_directions_link['title'])); ?>">
                <svg class="icon" width="14" height="18" aria-hidden="true" focusable="false">
                    <use href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-pin-small">
                    </use>
                </svg>
                <span><?php echo esc_html($contact_directions_link['title']); ?></span>
            </a>
        </div>
        <div data-att-watcher="" data-att-watcher-once="" class="footer__body reveal">
            <div class="footer__menus">
                <nav class="footer__group footer__group--services" aria-label="<?php esc_attr_e( 'Services', 'okko' ); ?>">
                    <p class="footer__label badge badge--yellow"><?php esc_html_e( 'Services', 'okko' ); ?></p>
                    <?php if (has_nav_menu('footer_services')): ?>
                        <?php
                        $services_template_pages = get_posts([
                            'numberposts' => 1,
                            'post_type' => 'page',
                            'post_status' => 'publish',
                            'meta_key' => '_wp_page_template',
                            'meta_value' => 'templates/page-services.php',
                            'suppress_filters' => false,
                        ]);
                        $services_page_id = !empty($services_template_pages) ? absint($services_template_pages[0]->ID) : 0;
                        if ($services_page_id && function_exists('pll_get_post')) {
                            $translated_services_page_id = pll_get_post($services_page_id);
                            if ($translated_services_page_id) {
                                $services_page_id = absint($translated_services_page_id);
                            }
                        }
                        $all_services_url = $services_page_id ? get_permalink($services_page_id) : okko_static_url('services.html');
                        if (!$all_services_url) {
                            $all_services_url = okko_static_url('services.html');
                        }
                        $all_services_item = '<li class="footer__item"><a class="footer__link footer__link--more link text" href="' . esc_url($all_services_url) . '" aria-label="' . esc_attr__('All services', 'okko') . '"><span>' . esc_html__('All services', 'okko') . '</span><svg class="icon" width="21" height="6" aria-hidden="true" focusable="false"><use href="' . esc_url(get_template_directory_uri() . '/assets/img/spritemap.svg#sprite-arrow') . '"></use></svg></a></li>';
                        $services_menu = wp_nav_menu([
                            'theme_location' => 'footer_services',
                            'container' => false,
                            'depth' => 1,
                            'items_wrap' => '<ul class="footer__list">%3$s</ul>',
                            'fallback_cb' => false,
                            'walker' => new Okko_Footer_Menu_Walker($all_services_item),
                            'echo' => false,
                        ]);
                        if ($services_menu) {
                            echo $services_menu;
                        } else {
                            echo '<ul class="footer__list">' . $all_services_item . '</ul>';
                        }
                        ?>
                    <?php else: ?>
                    <ul class="footer__list">
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'electronics.html' ) ); ?>"
                                aria-label="<?php esc_attr_e( 'Truck electronics repair', 'okko' ); ?>"><?php esc_html_e( 'Truck electronics repair', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'diagnostics.html' ) ); ?>"
                                aria-label="<?php esc_attr_e( 'Computer diagnostics', 'okko' ); ?>"><?php esc_html_e( 'Computer diagnostics', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'engine.html' ) ); ?>" aria-label="<?php esc_attr_e( 'Engine repair', 'okko' ); ?>"><?php esc_html_e( 'Engine repair', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'brakes.html' ) ); ?>" aria-label="<?php esc_attr_e( 'Brake repair', 'okko' ); ?>"><?php esc_html_e( 'Brake repair', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'suspension.html' ) ); ?>"
                                aria-label="<?php esc_attr_e( 'Suspension diagnostics and repair', 'okko' ); ?>"><?php esc_html_e( 'Suspension diagnostics and repair', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'transmission.html' ) ); ?>"
                                aria-label="<?php esc_attr_e( 'Gearboxes, clutches and transmissions', 'okko' ); ?>"><?php esc_html_e( 'Gearboxes, clutches and transmissions', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'pneumatics.html' ) ); ?>"
                                aria-label="<?php esc_attr_e( 'Pneumatics', 'okko' ); ?>"><?php esc_html_e( 'Pneumatics', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'hydraulics.html' ) ); ?>"
                                aria-label="<?php esc_attr_e( 'Hydraulics', 'okko' ); ?>"><?php esc_html_e( 'Hydraulics', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link footer__link--more link text" href="<?php echo esc_url( okko_static_url( 'services.html' ) ); ?>"
                                aria-label="<?php esc_attr_e( 'All services', 'okko' ); ?>">
                                <span><?php esc_html_e( 'All services', 'okko' ); ?></span>
                                <svg class="icon" width="21" height="6" aria-hidden="true" focusable="false">
                                    <use
                                        href="<?php echo get_template_directory_uri(); ?>/assets/img/spritemap.svg#sprite-arrow">
                                    </use>
                                </svg>
                            </a>
                        </li>
                    </ul>
                    <?php endif; ?>
                </nav>
                <nav class="footer__group" aria-label="<?php esc_attr_e( 'Company', 'okko' ); ?>">
                    <p class="footer__label badge badge--yellow"><?php esc_html_e( 'Company', 'okko' ); ?></p>
                    <?php if (has_nav_menu('footer_company')): ?>
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'footer_company',
                            'container' => false,
                            'depth' => 1,
                            'items_wrap' => '<ul class="footer__list">%3$s</ul>',
                            'fallback_cb' => false,
                            'walker' => new Okko_Footer_Menu_Walker(),
                        ]);
                        ?>
                    <?php else: ?>
                    <ul class="footer__list">
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'about.html' ) ); ?>" aria-label="<?php esc_attr_e( 'About us', 'okko' ); ?>"><?php esc_html_e( 'About us', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'fleet.html' ) ); ?>" aria-label="<?php esc_attr_e( 'For transport companies', 'okko' ); ?>"><?php esc_html_e( 'For transport companies', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'waiting.html' ) ); ?>" aria-label="<?php esc_attr_e( 'Driver amenities', 'okko' ); ?>"><?php esc_html_e( 'Driver amenities', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'contacts.html' ) ); ?>"
                                aria-label="<?php esc_attr_e( 'Branches and contacts', 'okko' ); ?>"><?php esc_html_e( 'Branches and contacts', 'okko' ); ?></a>
                        </li>
                        <li class="footer__item">
                            <a class="footer__link link text" href="<?php echo esc_url( okko_static_url( 'roadside.html' ) ); ?>"
                                aria-label="<?php esc_attr_e( '24/7 roadside assistance', 'okko' ); ?>"><?php esc_html_e( '24/7 roadside assistance', 'okko' ); ?></a>
                        </li>
                    </ul>
                    <?php endif; ?>
                </nav>
                <div class="footer__group">
                    <p class="footer__label badge badge--yellow"><?php esc_html_e( 'Region', 'okko' ); ?></p>
                    <ul class="footer__list">
                        <li class="footer__item text">Perl</li>
                        <li class="footer__item text">Trier</li>
                        <li class="footer__item text">Saarland</li>
                    </ul>
                </div>
            </div>
            <div class="footer__group footer__group--langs">
                <?php if (function_exists('pll_the_languages')): ?>
                    <?php
                    $footer_languages = pll_the_languages([
                        'raw' => 1,
                        'hide_if_empty' => 1,
                        'hide_if_no_translation' => 1,
                    ]);
                    ?>
                    <?php if (is_array($footer_languages)): ?>
                        <?php
                        $flag_directory = get_template_directory() . '/assets/img/svg/flags/';
                        $flag_uri = get_template_directory_uri() . '/assets/img/svg/flags/';
                        $flag_slugs = ['en' => 'us'];
                        ?>
                        <ul class="footer__langs" aria-label="<?php esc_attr_e( 'Language', 'okko' ); ?>">
                            <?php foreach ($footer_languages as $language): ?>
                                <?php
                                $language_slug = sanitize_key($language['slug'] ?? '');
                                if (!empty($language['no_translation']) && empty($language['current_lang'])) {
                                    continue;
                                }
                                $language_label = ucfirst($language_slug);
                                $flag_slug = $flag_slugs[$language_slug] ?? $language_slug;
                                $local_flag = '';

                                foreach (['svg', 'png'] as $extension) {
                                    $flag_path = $flag_directory . $flag_slug . '.' . $extension;
                                    if (is_file($flag_path)) {
                                        $local_flag = $flag_uri . $flag_slug . '.' . $extension;
                                        break;
                                    }
                                }
                                $language_flag = $local_flag ?: ($language['flag'] ?? '');
                                ?>
                                <li>
                                    <?php if (!empty($language['current_lang'])): ?>
                                        <span class="footer__lang footer__lang--active" lang="<?php echo esc_attr($language_slug); ?>"
                                            aria-current="true">
                                            <?php if ($language_flag): ?>
                                                <img class="footer__flag" src="<?php echo esc_url($language_flag); ?>" width="16"
                                                    height="12" alt="">
                                            <?php endif; ?>
                                            <?php echo esc_html($language_label); ?>
                                        </span>
                                    <?php else: ?>
                                        <a class="footer__lang" href="<?php echo esc_url($language['url'] ?? ''); ?>"
                                            lang="<?php echo esc_attr($language_slug); ?>"
                                            aria-label="<?php echo esc_attr($language['name'] ?? $language_label); ?>">
                                            <?php if ($language_flag): ?>
                                                <img class="footer__flag" src="<?php echo esc_url($language_flag); ?>" width="16"
                                                    height="12" alt="">
                                            <?php endif; ?>
                                            <?php echo esc_html($language_label); ?>
                                        </a>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                <?php else: ?>
                    <ul class="footer__langs" aria-label="<?php esc_attr_e( 'Language', 'okko' ); ?>">
                        <li>
                            <a class="footer__lang" href="<?php echo esc_url( home_url( '/de/' ) ); ?>" lang="de" aria-label="Deutsch">
                                <img class="footer__flag"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/img/svg/flags/de.svg" width="16"
                                    height="12" alt="<?php esc_attr_e( 'Flag of Germany', 'okko' ); ?>">
                                De
                            </a>
                        </li>
                        <li>
                            <span class="footer__lang footer__lang--active" lang="en" aria-current="true">
                                <img class="footer__flag"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/img/svg/flags/us.svg" width="16"
                                    height="12" alt="<?php esc_attr_e( 'Flag of the United States', 'okko' ); ?>">
                                En
                            </span>
                        </li>
                        <li>
                            <a class="footer__lang" href="<?php echo esc_url( home_url( '/lt/' ) ); ?>" lang="lt" aria-label="Lietuvių">
                                <img class="footer__flag"
                                    src="<?php echo get_template_directory_uri(); ?>/assets/img/svg/flags/lt.svg" width="16"
                                    height="12" alt="<?php esc_attr_e( 'Flag of Lithuania', 'okko' ); ?>">
                                Lt
                            </a>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="footer__bottom">
                <p class="footer__copy text text--caption"><?php echo esc_html(sprintf(__('© %s OKKO-Service · Perl, Saarland', 'okko'), wp_date('Y'))); ?></p>
                <ul class="footer__legal">
                    <li>
                        <a class="footer__legal-link link text text--caption" href="<?php echo esc_url(okko_page_url_by_path('/impressum/')); ?>"
                            aria-label="Impressum">Impressum</a>
                    </li>
                    <li>
                        <a class="footer__legal-link link text text--caption" href="<?php echo esc_url(okko_page_url_by_path('/privacy-policy/')); ?>"
                            aria-label="<?php esc_attr_e( 'Privacy policy', 'okko' ); ?>"><?php esc_html_e( 'Privacy policy', 'okko' ); ?></a>
                    </li>
                    <li>
                        <a class="footer__legal-link link text text--caption" href="<?php echo esc_url(okko_page_url_by_path('/cookie/')); ?>" aria-label="<?php esc_attr_e( 'Cookie policy', 'okko' ); ?>"><?php esc_html_e( 'Cookie policy', 'okko' ); ?></a>
                    </li>
                    <?php if ( shortcode_exists( 'rcb-consent' ) ) : ?>
                        <li>
                            <?php
                            // Real Cookie Banner: reopens the consent dialog (withdraw / change consent, Art. 7(3) GDPR).
                            $okko_cookie_settings_text = str_replace( array( '"', '[', ']' ), '', __( 'Cookie settings', 'okko' ) );
                            echo do_shortcode( '[rcb-consent type="change" tag="a" class="footer__legal-link link text text--caption" text="' . $okko_cookie_settings_text . '"]' );
                            ?>
                        </li>
                    <?php endif; ?>
                    <li>
                        <a class="footer__legal-link link text text--caption" href="<?php echo esc_url(okko_page_url_by_path('/terms-and-conditions/')); ?>"
                            aria-label="<?php esc_attr_e( 'Terms and Conditions', 'okko' ); ?>"><?php esc_html_e( 'Terms and Conditions', 'okko' ); ?></a>
                    </li>
                </ul>
            </div>
            <img data-att-watcher="" data-att-watcher-once="" class="footer__logo reveal"
                src="<?php echo get_template_directory_uri(); ?>/assets/img/home/okko-footer.svg" width="594"
                height="153" alt="OKKO-Service" loading="lazy">
        </div>
    </div>
</footer>
</div>
<?php get_template_part( 'template-parts/popup-banner' ); ?>
<?php wp_footer(); ?>
</body>

</html>