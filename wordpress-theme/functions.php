<?php
/**
 * Skyline Balloons theme functions and definitions.
 *
 * @package Skyline_Balloons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SKYLINE_VERSION', '1.0.0' );

/**
 * Retrieve site contact details with Customizer overrides.
 */
function skyline_get_business_info() {
	return array(
		'name'       => get_theme_mod( 'skyline_business_name', 'Skyline Balloons' ),
		'domain'     => 'skylineballoons.in',
		'phone'      => get_theme_mod( 'skyline_phone', '99-118-59-118' ),
		'phone_raw'  => preg_replace( '/[^0-9]/', '', get_theme_mod( 'skyline_phone_raw', '919911859118' ) ),
		'email'      => get_theme_mod( 'skyline_email', 'info@skylineballoons.in' ),
		'address'    => get_theme_mod(
			'skyline_address',
			'Plot No -2 3 & 4 Kh.No. 1052, near Vishal Mega Mart, Kirari Suleman Nagar Village, Prem Nagar, New Delhi- 110086'
		),
		'hours'      => get_theme_mod( 'skyline_hours', 'Mon – Sun: 9:30 AM – 8:00 PM' ),
		'maps_query' => 'Plot No 2 3 4 Kh No 1052, near Vishal Mega Mart, Kirari Suleman Nagar Village, Prem Nagar, New Delhi 110086',
	);
}

/**
 * Helper to resolve asset image URLs inside the theme.
 */
function skyline_img( $filename ) {
	return esc_url( get_template_directory_uri() . '/assets/images/' . ltrim( $filename, '/' ) );
}

/**
 * Canonical catalog of the 5 required product categories.
 */
function skyline_get_products() {
	return array(
		'sky-balloons' => array(
			'slug'        => 'sky-balloons',
			'title'       => 'Sky Balloons',
			'short_title' => 'Sky Balloons',
			'tag'         => 'Best Seller',
			'excerpt'     => 'Giant custom-printed advertising sky balloons built for grand openings, corporate promotions, political rallies, and religious gatherings.',
			'description' => 'Capture attention from kilometers away with heavy-duty PVC advertising sky balloons from Skyline Balloons. Manufactured in our New Delhi workshop with vibrant edge-to-edge printing, reinforced tether D-rings, and weather-resistant seams suitable for helium or air inflation.',
			'primary_img' => 'sky-balloon-corporate.jpg',
			'images'      => array(
				array( 'file' => 'sky-balloon-corporate.jpg', 'caption' => 'Corporate Branding Sky Balloon' ),
				array( 'file' => 'sky-balloon-event.jpg', 'caption' => 'Festival & Event Printed Sky Balloon' ),
				array( 'file' => 'sky-balloon-campaign.jpg', 'caption' => 'Outdoor Campaign Sky Balloon' ),
				array( 'file' => 'sky-balloon-promo.jpg', 'caption' => 'Custom Portrait Advertising Balloon' ),
			),
			'specs'       => array(
				'Available Sizes'    => '6 ft, 8 ft, 10 ft, 12 ft, 14 ft & custom diameters',
				'Material'           => 'UV-resistant PVC / heavy-gauge inflatable vinyl',
				'Printing'           => 'High-resolution custom logo, photo & multicolor branding',
				'Inflation Options'  => 'Helium floating or air-filled rooftop/ground display',
				'Reinforcement'      => 'Heavy-duty D-ring tether points & leak-proof valve',
				'Ideal For'          => 'Showroom launches, political rallies, expos & temple events',
			),
			'highlights'  => array(
				'360-degree high-visibility branding across busy roads and open grounds',
				'Custom colors matching your company logo or campaign theme',
				'Fast turnaround from our Prem Nagar, New Delhi production unit',
				'Supplied with durable mooring rope kit and repair patch set',
			),
		),
		'air-dancer' => array(
			'slug'        => 'air-dancer',
			'title'       => 'Air Dancer',
			'short_title' => 'Air Dancer',
			'tag'         => 'High Traffic',
			'excerpt'     => 'Motion-powered custom sky dancers and welcome figures with heavy-duty electric blowers that pull passersby straight to your entrance.',
			'description' => 'Turn street traffic into showroom walk-ins with lively inflatable Air Dancers tailored to your brand. From auto service centers and fuel stations to restaurants and retail stores, every tube figure is stitched from lightweight tear-resistant ripstop fabric and paired with a reliable high-airflow blower.',
			'primary_img' => 'air-dancer-auto.jpg',
			'images'      => array(
				array( 'file' => 'air-dancer-auto.jpg', 'caption' => 'Auto Service Custom Air Dancer with Blower' ),
				array( 'file' => 'air-dancer-fuel.jpg', 'caption' => 'Fuel Station Welcome Air Dancer' ),
				array( 'file' => 'air-dancer-chef.jpg', 'caption' => 'Chef Theme Promotional Air Dancer' ),
			),
			'specs'       => array(
				'Available Heights' => '8 ft, 10 ft, 12 ft, 15 ft & 20 ft custom builds',
				'Fabric'            => 'Ripstop nylon / coated parachute polyester',
				'Blower Included'   => 'High-velocity electric blower fan (standard 220V)',
				'Customization'     => 'Brand logos, mascot faces, uniforms, chef/mechanic props',
				'Setup Time'        => 'Under 5 minutes — plug in and inflate immediately',
				'Ideal For'         => 'Retail openings, petrol pumps, car dealerships & food outlets',
			),
			'highlights'  => array(
				'Dynamic waving motion dramatically boosts storefront noticeability',
				'Weather-tolerant stitching designed for long outdoor retail hours',
				'Custom bilingual printing in English and Hindi available',
				'Compact folding design makes storage and relocation effortless',
			),
		),
		'mickey-mouse' => array(
			'slug'        => 'mickey-mouse',
			'title'       => 'Mickey Mouse',
			'short_title' => 'Mickey Mouse',
			'tag'         => 'Kids Favorite',
			'excerpt'     => 'Colorful inflatable Mickey Mouse bouncy castles and slides built for birthday parties, schools, carnivals, and event rental businesses.',
			'description' => 'Bring nonstop joy to kids’ events with commercial-grade inflatable Mickey Mouse bouncy houses. Engineered for safety and durability, each unit features padded jumping floors, reinforced slide lanes, see-through mesh ventilation walls, and vibrant multi-color stitching built for daily rental use.',
			'primary_img' => 'mickey-mouse-bouncy.jpg',
			'images'      => array(
				array( 'file' => 'mickey-mouse-bouncy.jpg', 'caption' => 'Colorful Mouse-Theme Inflatable Bouncy & Slide' ),
			),
			'specs'       => array(
				'Standard Sizes'   => '10×10 ft, 12×12 ft, 14×14 ft & custom slide combos',
				'Material'         => 'Heavy-duty commercial laminated PVC tarpaulin',
				'Safety Features'  => 'Enclosed mesh walls, cushioned step entry & side bumpers',
				'Power System'     => 'Continuous-airflow commercial electric blower',
				'Design Options'   => 'Jumping bouncer, bouncer with slide & dual-lane themes',
				'Ideal For'        => 'Birthday parties, school fetes, housing societies & resorts',
			),
			'highlights'  => array(
				'Double- and quadruple-stitched stress points for long rental life',
				'Breathable safety netting gives parents full visibility inside',
				'Easy-clean glossy surface dries fast after outdoor use',
				'Available for bulk commercial orders with pan-India dispatch',
			),
		),
		'trampoline' => array(
			'slug'        => 'trampoline',
			'title'       => 'Trampoline',
			'short_title' => 'Trampoline',
			'tag'         => 'Heavy Duty',
			'excerpt'     => 'Commercial outdoor round safety trampolines with galvanized steel frames, thick spring padding, and tall enclosure nets for kids and events.',
			'description' => 'Built for fun zones, schools, resorts, farmhouses, and event operators, our safety trampolines combine rock-solid structural frames with responsive bounce mats. Every unit is wrapped in thick foam-padded spring skirts and surrounded by a fine zippered safety enclosure net.',
			'primary_img' => 'trampoline-safety.jpg',
			'images'      => array(
				array( 'file' => 'trampoline-safety.jpg', 'caption' => 'Outdoor Round Safety Net Trampoline' ),
			),
			'specs'       => array(
				'Available Sizes' => '6 ft, 8 ft, 10 ft, 12 ft, 14 ft & 16 ft diameter',
				'Frame Structure' => 'Rust-resistant heavy-gauge galvanized steel legs',
				'Jumping Mat'     => 'UV-protected high-tension polypropylene bounce mat',
				'Safety Pad'      => 'Thick waterproof PVC foam cover over all springs',
				'Enclosure Net'   => 'Tall fine-mesh net with curved foam-sleeved poles & zipper door',
				'Ideal For'       => 'Resorts, amusement zones, schools, gardens & event rentals',
			),
			'highlights'  => array(
				'Balanced W-shaped legs provide steady footing on lawns or patios',
				'UV-stabilized materials withstand harsh Indian summers',
				'Quick bolt-together assembly for both permanent and event setups',
				'Spare nets, springs, and edge pads readily available from Delhi',
			),
		),
		'walking-standing-character' => array(
			'slug'        => 'walking-standing-character',
			'title'       => 'Walking & Standing Character',
			'short_title' => 'Walking & Standing Character',
			'tag'         => 'Custom Mascot',
			'excerpt'     => 'Eye-catching giant inflatable walking costumes and standing character mascots tailored for parades, brand activations, and festive venues.',
			'description' => 'Make your brand or celebration unforgettable with larger-than-life inflatable Walking & Standing Characters. Whether you need a regal cultural mascot, store emblem character, or cheerful event host, Skyline Balloons crafts expressive printed inflatables with crisp artwork and balanced proportions.',
			'primary_img' => 'walking-character-royal.jpg',
			'images'      => array(
				array( 'file' => 'walking-character-royal.jpg', 'caption' => 'Custom Royal Mascot Standing Inflatable Character' ),
			),
			'specs'       => array(
				'Available Heights' => '7 ft – 8 ft walking suits; 10 ft – 18 ft standing displays',
				'Types'             => 'Battery-fan wearable costumes & blower-powered standing mascots',
				'Material'          => 'Lightweight coated Oxford / ripstop inflatable fabric',
				'Printing'          => 'Full-color dye sublimation for sharp facial & outfit details',
				'Visibility'        => 'Internal ventilation fan & clear viewing mesh on walking suits',
				'Ideal For'         => 'Festivals, roadshows, grand openings, cultural events & malls',
			),
			'highlights'  => array(
				'Custom character sketching and color matching before production',
				'Vibrant, crowd-magnet photo centerpiece for social media reach',
				'Lightweight builds make transport between event venues simple',
				'Durable zipper access and reinforced seams for repeat events',
			),
		),
	);
}

/**
 * Full gallery dataset referencing authentic uploaded & generated imagery.
 */
function skyline_get_gallery_items() {
	return array(
		array( 'file' => 'sky-balloon-corporate.jpg', 'cat' => 'sky-balloons', 'cat_label' => 'Sky Balloons', 'title' => 'Corporate Branding Sky Balloon' ),
		array( 'file' => 'air-dancer-auto.jpg', 'cat' => 'air-dancer', 'cat_label' => 'Air Dancer', 'title' => 'Custom Auto Service Air Dancer' ),
		array( 'file' => 'walking-character-royal.jpg', 'cat' => 'walking-standing-character', 'cat_label' => 'Walking & Standing Character', 'title' => 'Royal Mascot Standing Character' ),
		array( 'file' => 'mickey-mouse-bouncy.jpg', 'cat' => 'mickey-mouse', 'cat_label' => 'Mickey Mouse', 'title' => 'Mouse-Theme Bouncy Castle & Slide' ),
		array( 'file' => 'trampoline-safety.jpg', 'cat' => 'trampoline', 'cat_label' => 'Trampoline', 'title' => 'Outdoor Round Safety Trampoline' ),
		array( 'file' => 'air-dancer-fuel.jpg', 'cat' => 'air-dancer', 'cat_label' => 'Air Dancer', 'title' => 'Welcome Fuel Station Air Dancer' ),
		array( 'file' => 'sky-balloon-event.jpg', 'cat' => 'sky-balloons', 'cat_label' => 'Sky Balloons', 'title' => 'Festival & Event Yellow Sky Balloon' ),
		array( 'file' => 'air-dancer-chef.jpg', 'cat' => 'air-dancer', 'cat_label' => 'Air Dancer', 'title' => 'Chef Theme Retail Air Dancer' ),
		array( 'file' => 'sky-balloon-campaign.jpg', 'cat' => 'sky-balloons', 'cat_label' => 'Sky Balloons', 'title' => 'Campaign Promotion Sky Balloon' ),
		array( 'file' => 'sky-balloon-promo.jpg', 'cat' => 'sky-balloons', 'cat_label' => 'Sky Balloons', 'title' => 'Custom Printed Portrait Sky Balloon' ),
		array( 'file' => 'hero-banner.jpg', 'cat' => 'sky-balloons', 'cat_label' => 'Sky Balloons', 'title' => 'Outdoor Showroom Launch Display' ),
		array( 'file' => 'workshop-about.jpg', 'cat' => 'sky-balloons', 'cat_label' => 'Workshop', 'title' => 'Quality Inspection in New Delhi Unit' ),
	);
}

/**
 * Helper to fetch page URL by slug, falling back cleanly.
 */
function skyline_page_url( $slug ) {
	if ( '' === $slug || 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Theme setup.
 */
function skyline_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 120,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'skyline-balloons' ),
			'footer'  => __( 'Footer Navigation', 'skyline-balloons' ),
		)
	);
}
add_action( 'after_setup_theme', 'skyline_theme_setup' );

/**
 * Enqueue Google Fonts, CSS, and JS.
 */
function skyline_enqueue_assets() {
	wp_enqueue_style(
		'skyline-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'skyline-style', get_stylesheet_uri(), array( 'skyline-fonts' ), SKYLINE_VERSION );
	wp_enqueue_script(
		'skyline-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		SKYLINE_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'skyline_enqueue_assets' );

/**
 * Customizer controls for easy client edits without touching code.
 */
function skyline_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'skyline_contact_section',
		array(
			'title'    => __( 'Skyline Business Details', 'skyline-balloons' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'skyline_business_name' => array( 'Business Name', 'Skyline Balloons', 'text' ),
		'skyline_phone'         => array( 'Display Phone Number', '99-118-59-118', 'text' ),
		'skyline_phone_raw'     => array( 'WhatsApp / Tel Digits (with 91)', '919911859118', 'text' ),
		'skyline_email'         => array( 'Inquiry Email Address', 'info@skylineballoons.in', 'email' ),
		'skyline_hours'         => array( 'Business Hours', 'Mon – Sun: 9:30 AM – 8:00 PM', 'text' ),
		'skyline_address'       => array(
			'Full Address',
			'Plot No -2 3 & 4 Kh.No. 1052, near Vishal Mega Mart, Kirari Suleman Nagar Village, Prem Nagar, New Delhi- 110086',
			'textarea',
		),
	);

	foreach ( $fields as $id => $cfg ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => ( 'email' === $cfg[2] ) ? 'sanitize_email' : 'sanitize_textarea_field',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $cfg[0],
				'section' => 'skyline_contact_section',
				'type'    => $cfg[2],
			)
		);
	}
}
add_action( 'customize_register', 'skyline_customize_register' );

/**
 * Automatically create required pages, parent-child hierarchy, and Primary Menu on theme activation.
 */
function skyline_auto_provision_pages() {
	if ( get_option( 'skyline_pages_provisioned_v1' ) ) {
		return;
	}

	$top_pages = array(
		'home'         => array( 'title' => 'Home', 'template' => '' ),
		'about-us'     => array( 'title' => 'About Us', 'template' => 'page-about-us.php' ),
		'our-products' => array( 'title' => 'Our Products', 'template' => 'page-our-products.php' ),
		'gallery'      => array( 'title' => 'Gallery', 'template' => 'page-gallery.php' ),
		'contact-us'   => array( 'title' => 'Contact Us', 'template' => 'page-contact-us.php' ),
	);

	$page_ids = array();
	foreach ( $top_pages as $slug => $cfg ) {
		$existing = get_page_by_path( $slug );
		if ( ! $existing ) {
			$pid = wp_insert_post(
				array(
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
			if ( ! is_wp_error( $pid ) && $pid ) {
				if ( $cfg['template'] ) {
					update_post_meta( $pid, '_wp_page_template', $cfg['template'] );
				}
				$page_ids[ $slug ] = $pid;
			}
		} else {
			$page_ids[ $slug ] = $existing->ID;
		}
	}

	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}

	$sub_pages = array(
		'sky-balloons'               => array( 'title' => 'Sky Balloons', 'template' => 'page-sky-balloons.php' ),
		'air-dancer'                 => array( 'title' => 'Air Dancer', 'template' => 'page-air-dancer.php' ),
		'mickey-mouse'               => array( 'title' => 'Mickey Mouse', 'template' => 'page-mickey-mouse.php' ),
		'trampoline'                 => array( 'title' => 'Trampoline', 'template' => 'page-trampoline.php' ),
		'walking-standing-character' => array( 'title' => 'Walking & Standing Character', 'template' => 'page-walking-standing-character.php' ),
	);

	$parent_id = ! empty( $page_ids['our-products'] ) ? (int) $page_ids['our-products'] : 0;
	$sub_ids   = array();
	foreach ( $sub_pages as $slug => $cfg ) {
		$path     = 'our-products/' . $slug;
		$existing = get_page_by_path( $path );
		if ( ! $existing ) {
			$existing = get_page_by_path( $slug );
		}
		if ( ! $existing ) {
			$pid = wp_insert_post(
				array(
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'post_parent'  => $parent_id,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
			if ( ! is_wp_error( $pid ) && $pid ) {
				update_post_meta( $pid, '_wp_page_template', $cfg['template'] );
				$sub_ids[ $slug ] = $pid;
			}
		} else {
			$sub_ids[ $slug ] = $existing->ID;
		}
	}

	// Build Primary Navigation menu with Our Products dropdown.
	$menu_name = 'Skyline Primary Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu_obj ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( ! is_wp_error( $menu_id ) ) {
			$add_item = function( $title, $pid, $parent_menu_item = 0 ) use ( $menu_id ) {
				return wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $title,
						'menu-item-object-id' => $pid,
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-parent-id' => $parent_menu_item,
					)
				);
			};

			if ( ! empty( $page_ids['home'] ) ) {
				$add_item( 'Home', $page_ids['home'] );
			}
			if ( ! empty( $page_ids['about-us'] ) ) {
				$add_item( 'About Us', $page_ids['about-us'] );
			}
			$products_menu_id = ! empty( $page_ids['our-products'] ) ? $add_item( 'Our Products', $page_ids['our-products'] ) : 0;
			foreach ( $sub_pages as $slug => $cfg ) {
				if ( ! empty( $sub_ids[ $slug ] ) && $products_menu_id ) {
					$add_item( $cfg['title'], $sub_ids[ $slug ], $products_menu_id );
				}
			}
			if ( ! empty( $page_ids['gallery'] ) ) {
				$add_item( 'Gallery', $page_ids['gallery'] );
			}
			if ( ! empty( $page_ids['contact-us'] ) ) {
				$add_item( 'Contact Us', $page_ids['contact-us'] );
			}

			$locations            = get_theme_mod( 'nav_menu_locations', array() );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	update_option( 'skyline_pages_provisioned_v1', 1 );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'skyline_auto_provision_pages' );

/**
 * Process Contact Us inquiry form securely with nonce verification.
 */
function skyline_handle_inquiry_form() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['skyline_inquiry_action'] ) ) {
		return;
	}

	$redirect_url = wp_get_referer() ? wp_get_referer() : skyline_page_url( 'contact-us' );
	$redirect_url = remove_query_arg( 'inquiry', $redirect_url );

	if ( empty( $_POST['skyline_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['skyline_nonce'] ) ), 'skyline_inquiry_submit' ) ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'error', $redirect_url ) );
		exit;
	}

	// Honeypot check.
	if ( ! empty( $_POST['website_url'] ) ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'sent', $redirect_url ) );
		exit;
	}

	$name    = isset( $_POST['customer_name'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_name'] ) ) : '';
	$phone   = isset( $_POST['customer_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_phone'] ) ) : '';
	$email   = isset( $_POST['customer_email'] ) ? sanitize_email( wp_unslash( $_POST['customer_email'] ) ) : '';
	$product = isset( $_POST['product_interest'] ) ? sanitize_text_field( wp_unslash( $_POST['product_interest'] ) ) : 'General Inquiry';
	$city    = isset( $_POST['customer_city'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_city'] ) ) : '';
	$message = isset( $_POST['customer_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['customer_message'] ) ) : '';

	if ( '' === $name || '' === $phone ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'missing', $redirect_url ) );
		exit;
	}

	$biz     = skyline_get_business_info();
	$to      = is_email( $biz['email'] ) ? $biz['email'] : get_option( 'admin_email' );
	$subject = sprintf( '[Skyline Balloons Inquiry] %s — %s', $product, $name );
	$body    = "New inquiry from skylineballoons.in\n\n"
		. "Name: {$name}\n"
		. "Phone: {$phone}\n"
		. "Email: {$email}\n"
		. "Product: {$product}\n"
		. "City / Location: {$city}\n\n"
		. "Message:\n{$message}\n";

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( is_email( $email ) ) {
		$headers[] = "Reply-To: {$name} <{$email}>";
	}

	wp_mail( $to, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'inquiry', 'sent', $redirect_url ) );
	exit;
}
add_action( 'admin_post_nopriv_skyline_inquiry', 'skyline_handle_inquiry_form' );
add_action( 'admin_post_skyline_inquiry', 'skyline_handle_inquiry_form' );

/**
 * Output SEO meta description and LocalBusiness JSON-LD schema.
 */
function skyline_output_seo_head() {
	$biz = skyline_get_business_info();

	$desc = 'Skyline Balloons (skylineballoons.in) manufactures custom Sky Balloons, Air Dancers, Mickey Mouse Bouncies, Trampolines & Walking Standing Characters in Prem Nagar, New Delhi. Call 99-118-59-118.';
	if ( is_page( 'about-us' ) ) {
		$desc = 'Learn about Skyline Balloons in Kirari Suleman Nagar, Prem Nagar, New Delhi — trusted manufacturer of promotional sky balloons, air dancers, inflatables and trampolines.';
	} elseif ( is_page( 'our-products' ) ) {
		$desc = 'Explore all Skyline Balloons products: Sky Balloons, Air Dancers, Mickey Mouse Bouncies, Trampolines, and Walking & Standing Characters with custom branding.';
	} elseif ( is_page( 'gallery' ) ) {
		$desc = 'View real installations and manufactured photos of Sky Balloons, Air Dancers, Bouncy Castles, Trampolines, and Walking Characters by Skyline Balloons Delhi.';
	} elseif ( is_page( 'contact-us' ) ) {
		$desc = 'Contact Skyline Balloons at 99-118-59-118 or visit Plot No -2 3 & 4 Kh.No. 1052, near Vishal Mega Mart, Kirari Suleman Nagar, Prem Nagar, New Delhi-110086.';
	}

	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $biz['name'] ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:image" content="' . skyline_img( 'hero-banner.jpg' ) . '">' . "\n";

	$schema = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'LocalBusiness',
		'name'      => $biz['name'],
		'url'       => home_url( '/' ),
		'telephone' => '+' . $biz['phone_raw'],
		'image'     => get_template_directory_uri() . '/assets/images/skyline-logo.jpg',
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Plot No -2 3 & 4 Kh.No. 1052, near Vishal Mega Mart, Kirari Suleman Nagar Village, Prem Nagar',
			'addressLocality' => 'New Delhi',
			'addressRegion'   => 'Delhi',
			'postalCode'      => '110086',
			'addressCountry'  => 'IN',
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'skyline_output_seo_head', 5 );

/**
 * Simple inline SVG icon library (zero external icon font overhead).
 */
function skyline_icon( $name ) {
	$icons = array(
		'phone'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
		'whatsapp'    => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.01c-.24.68-1.42 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.15-.2-1.18-1.57-1.18-2.99s.75-2.12 1.01-2.41c.26-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.19-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/></svg>',
		'map-pin'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
		'clock'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
		'mail'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
		'arrow-right' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
		'chevron'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>',
		'check'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>',
		'menu'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
		'close'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
		'shield'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
		'truck'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
		'palette'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>',
		'award'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>',
		'zap'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}
