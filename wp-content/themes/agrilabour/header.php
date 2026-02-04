<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package optimize
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<!-- fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div class="header__top">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-sm-12">
					<div class="header__slogan">
						<div class="header__text line-1">
							Lorem ipsum dolor sit amet consectetur adipisicing elit. Vitae accusantium voluptatem dolore pariatur consectetur fuga aperiam, omnis asperiores deserunt incidunt ipsam unde alias, hic iusto nesciunt accusamus esse quia ab.
						</div>
					</div>
				</div>
				<div class="col-md-6 col-sm-12">
					<div class="header__infor">
						<ul class="header__icons">
							<li class="header__icon">
								<a href="">
									<i class="fa-brands fa-facebook"></i>
								</a>
							</li>
							<li class="header__icon">
								<a href="">
									<i class="fa-brands fa-linkedin-in"></i>
								</a>
							</li>
							<li class="header__icon">
								<a href="">
									<i class="fa-brands fa-instagram"></i>
								</a>
							</li>
							<li class="header__icon">
								<a href="">
									<i class="fa-solid fa-phone-volume"></i>
								</a>
							</li>
						</ul>
						<ul class="header__icons">
							<li class="header__icon">
								<a href="">
									<i class="fa-solid fa-user-tie"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<header class="header">
		<div class="container">
			<div class="row">
				<div class="col-3">
					<div class="header__logo">
						<a href="<?php echo esc_url(home_url()); ?>">
							<img src="<?php echo esc_url(get_logo_url()); ?>" alt="logo">
						</a>
					</div>
				</div>
				<div class="col-9">
					<div class="nav-menu">
						<?php
						wp_nav_menu([
							'theme_location' => 'main-menu',
							'menu_id' => 'main-menu',
							'container' => false,
							'menu_class' => 'dl-menu',
							'depth' => 3,
							'fallback_cb' => false,
							'walker' => new Custom_Menu_Walker(),
						]); ?>
					</div>
					<div class="nav-mobile-menu">
						<a href="javascript: void(0);" id="toggle_mobile_menu">
							<i class="fa-solid fa-bars"></i>
						</a>
					</div>
					<div class="nav-mobile-menu-overlay" id="close_mobile_menu"></div>
				</div>
			</div>
		</div>
	</header>