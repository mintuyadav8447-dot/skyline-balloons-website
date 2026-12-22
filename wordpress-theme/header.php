<?php
/**
 * Header template for Skyline Balloons.
 *
 * @package Skyline_Balloons
 */

$biz      = skyline_get_business_info();
$products = skyline_get_products();
$is_prod  = is_page( 'our-products' ) || is_page( array_keys( $products ) );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" href="<?php echo skyline_img( 'skyline-logo.png' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only" href="#main-content"><?php esc_html_e( 'Skip to content', 'skyline-balloons' ); ?></a>

<div class="topbar">
	<div class="container topbar__inner">
		<div class="topbar__info">
			<span class="topbar__address">
				<?php echo skyline_icon( 'map-pin' ); ?>
				Prem Nagar, Kirari Suleman Nagar, New Delhi-110086
			</span>
			<span>
				<?php echo skyline_icon( 'clock' ); ?>
				<?php echo esc_html( $biz['hours'] ); ?>
			</span>
		</div>
		<div class="topbar__actions">
			<a href="tel:+<?php echo esc_attr( $biz['phone_raw'] ); ?>">
				<?php echo skyline_icon( 'phone' ); ?>
				<strong><?php echo esc_html( $biz['phone'] ); ?></strong>
			</a>
			<a href="https://wa.me/<?php echo esc_attr( $biz['phone_raw'] ); ?>" target="_blank" rel="noopener">
				<?php echo skyline_icon( 'whatsapp' ); ?>
				WhatsApp
			</a>
		</div>
	</div>
</div>

<header id="site-header" class="site-header">
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $biz['name'] ); ?> Home">
			<img class="brand__logo" src="<?php echo skyline_img( 'skyline-logo.png' ); ?>" alt="<?php echo esc_attr( $biz['name'] ); ?> Logo" width="52" height="52">
			<div class="brand__text">
				<span class="brand__name">Skyline Balloons</span>
				<span class="brand__tagline">skylineballoons.in</span>
			</div>
		</a>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'skyline-balloons' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'primary-nav__list',
						'depth'          => 2,
						'link_before'    => '',
						'link_after'     => '',
					)
				);
			} else {
				?>
				<ul class="primary-nav__list">
					<li class="primary-nav__item <?php echo is_front_page() ? 'is-active' : ''; ?>">
						<a class="primary-nav__link" href="<?php echo esc_url( skyline_page_url( 'home' ) ); ?>">Home</a>
					</li>
					<li class="primary-nav__item <?php echo is_page( 'about-us' ) ? 'is-active' : ''; ?>">
						<a class="primary-nav__link" href="<?php echo esc_url( skyline_page_url( 'about-us' ) ); ?>">About Us</a>
					</li>
					<li class="primary-nav__item has-dropdown <?php echo $is_prod ? 'is-active' : ''; ?>">
						<a class="primary-nav__link" href="<?php echo esc_url( skyline_page_url( 'our-products' ) ); ?>">
							Our Products
							<span class="primary-nav__caret"><?php echo skyline_icon( 'chevron' ); ?></span>
						</a>
						<ul class="dropdown-menu">
							<?php foreach ( $products as $slug => $prod ) : ?>
								<li>
									<a class="<?php echo is_page( $slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $slug ) ); ?>">
										<?php echo esc_html( $prod['short_title'] ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</li>
					<li class="primary-nav__item <?php echo is_page( 'gallery' ) ? 'is-active' : ''; ?>">
						<a class="primary-nav__link" href="<?php echo esc_url( skyline_page_url( 'gallery' ) ); ?>">Gallery</a>
					</li>
					<li class="primary-nav__item <?php echo is_page( 'contact-us' ) ? 'is-active' : ''; ?>">
						<a class="primary-nav__link" href="<?php echo esc_url( skyline_page_url( 'contact-us' ) ); ?>">Contact Us</a>
					</li>
				</ul>
				<?php
			}
			?>
		</nav>

		<div class="header-cta">
			<a class="btn btn--primary btn--sm" href="tel:+<?php echo esc_attr( $biz['phone_raw'] ); ?>">
				<?php echo skyline_icon( 'phone' ); ?>
				Call <?php echo esc_html( $biz['phone'] ); ?>
			</a>
		</div>

		<button id="mobile-menu-toggle" class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-drawer">
			<?php echo skyline_icon( 'menu' ); ?>
		</button>
	</div>
</header>

<div id="mobile-drawer" class="mobile-drawer" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
	<div id="mobile-drawer-backdrop" class="mobile-drawer__backdrop"></div>
	<div class="mobile-drawer__panel">
		<div class="mobile-drawer__head">
			<div class="brand">
				<img class="brand__logo" src="<?php echo skyline_img( 'skyline-logo.png' ); ?>" alt="Skyline Balloons" width="44" height="44" style="width:44px;height:44px;">
				<div class="brand__text">
					<span class="brand__name">Skyline Balloons</span>
					<span class="brand__tagline">New Delhi</span>
				</div>
			</div>
			<button id="mobile-menu-close" class="menu-toggle" style="display:inline-flex;" type="button" aria-label="Close menu">
				<?php echo skyline_icon( 'close' ); ?>
			</button>
		</div>

		<ul class="mobile-nav__list">
			<li><a class="mobile-nav__link <?php echo is_front_page() ? 'is-active' : ''; ?>" href="<?php echo esc_url( skyline_page_url( 'home' ) ); ?>">Home</a></li>
			<li><a class="mobile-nav__link <?php echo is_page( 'about-us' ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( skyline_page_url( 'about-us' ) ); ?>">About Us</a></li>
			<li>
				<a class="mobile-nav__link <?php echo $is_prod ? 'is-active' : ''; ?>" href="<?php echo esc_url( skyline_page_url( 'our-products' ) ); ?>">Our Products</a>
				<ul class="mobile-subnav">
					<?php foreach ( $products as $slug => $prod ) : ?>
						<li><a class="<?php echo is_page( $slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $slug ) ); ?>"><?php echo esc_html( $prod['short_title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</li>
			<li><a class="mobile-nav__link <?php echo is_page( 'gallery' ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( skyline_page_url( 'gallery' ) ); ?>">Gallery</a></li>
			<li><a class="mobile-nav__link <?php echo is_page( 'contact-us' ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( skyline_page_url( 'contact-us' ) ); ?>">Contact Us</a></li>
		</ul>

		<div class="mobile-drawer__footer">
			<a class="btn btn--primary" href="tel:+<?php echo esc_attr( $biz['phone_raw'] ); ?>">
				<?php echo skyline_icon( 'phone' ); ?> Call <?php echo esc_html( $biz['phone'] ); ?>
			</a>
			<a class="btn btn--whatsapp" href="https://wa.me/<?php echo esc_attr( $biz['phone_raw'] ); ?>" target="_blank" rel="noopener">
				<?php echo skyline_icon( 'whatsapp' ); ?> Chat on WhatsApp
			</a>
		</div>
	</div>
</div>

<main id="main-content">
