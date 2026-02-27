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
$employer_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer.php');
$candidate_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-candidate.php');
$is_employer = current_user_can('administrator') || current_user_can('employer');
$account_url = $is_employer ? $employer_page?->url : $candidate_page?->url;
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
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
							<?php echo esc_html(get_bloginfo('description')); ?>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-sm-12">
					<div class="header__infor">
						<ul class="header__icons header__languages">
							<?php
							if (function_exists('pll_the_languages')) {
								pll_the_languages(array(
									'dropdown' => 0,
									'show_names' => 0,
									'show_flags' => 1,
								));
							}
							?>
						</ul>
						<ul class="header__icons">
							<?php
							if (!empty($GLOBALS['infor']['socials']) && is_array($GLOBALS['infor']['socials'])) {
								foreach ($GLOBALS['infor']['socials'] as $item) { ?>
									<li class="header__icon">
										<a href="<?php echo esc_url($item['contact_social_url']); ?>">
											<?php echo $item['contact_social_icon']; ?>
										</a>
									</li>
									<?php
								}
							} ?>
							<li class="header__icon">
								<a href="tel:<?php echo esc_attr($GLOBALS['infor']['phone']); ?>">
									<i class="fa-solid fa-phone-volume"></i>
								</a>
							</li>
						</ul>
						<ul class="header__icons">
							<li class="header__icon header__icon-user">
								<a href="javascript:void(0);">
									<i
										class="fa-solid fa-user-tie <?php echo is_user_logged_in() ? 'text-secondary' : ''; ?>"></i>
								</a>
								<ul class="header__user">
									<?php
									if (!is_user_logged_in()) { ?>
										<li>
											<a href="<?php echo esc_url(wp_login_url()); ?>">
												<?php _e('Login', 'damigoo-team'); ?>
											</a>
										</li>
										<li>
											<a href="<?php echo esc_url(wp_registration_url()); ?>&type=candidate">
												<?php _e('Register as Candidate', 'damigoo-team'); ?>
											</a>
										</li>
										<li>
											<a href="<?php echo esc_url(wp_registration_url()); ?>&type=employer">
												<?php _e('Register as Employer', 'damigoo-team'); ?>
											</a>
										</li>
										<?php
									} else { ?>
										<li>
											<a href="<?php echo esc_url(admin_url()); ?>">
												<?php _e('My account', 'damigoo-team'); ?>
											</a>
										</li>
										<li class="d-none">
											<a href="<?php echo esc_url($account_url); ?>">
												<?php _e('My account', 'damigoo-team'); ?>
											</a>
										</li>
										<li>
											<a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">
												<?php _e('Logout', 'damigoo-team'); ?>
												<i class="fa-solid fa-arrow-right-from-bracket"></i>
											</a>
										</li>
										<?php
									} ?>
								</ul>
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