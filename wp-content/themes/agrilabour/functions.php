<?php
/**
 * optimize functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package optimize
 */
// date_default_timezone_set('Asia/Ho_Chi_Minh');

require get_template_directory() . '/inc/constants.php';
require get_template_directory() . '/inc/libs.php';
require get_template_directory() . '/inc/jetpack.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/class-bootstrap-navwalker.php';
require get_template_directory() . '/inc/utils.php';

// Init admin setting
require get_template_directory() . '/inc/admin/admin-setting.php';
require get_template_directory() . '/inc/admin/company-owner-metabox.php';

// SEO meta
require get_template_directory() . '/inc/seo-meta.php';

add_action('wp_head', 'init_script_extra');
add_action('login_head', 'init_script_extra');

// Create custom tables
require get_template_directory() . '/inc/create-tables.php';

// Loading auth admin
require get_template_directory() . '/inc/auth/index.php';

if (!function_exists('init_theme')) {
	function init_theme()
	{
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 */
		load_theme_textdomain('damigoo-team', get_template_directory() . '/languages');
		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'main-menu' => esc_html__('Main Menu', TEXTDOMAIN),
			)
		);
		add_theme_support('title-tag');
		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');
		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support('post-thumbnails');
		// Add theme support for selective refresh for widgets.
		add_theme_support('customize-selective-refresh-widgets');
		// Switch default core markup for search form, comment form, and comments // to output valid HTML5.
		add_theme_support('html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		));
		// hidden admin bar in the frontend
		// add_filter('show_admin_bar', '__return_false');

		// hidden update plugin acf
		add_filter('acf/settings/show_updates', '__return_false', 100);

		//  Add support for core custom logo.
		add_theme_support('custom-logo', array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		));

		// call function to init theme from inc/file template-function.php
		// add_filter('upload_mimes', 'allow_svg_upload');
		add_filter('custom_menu_order', '__return_true');
		add_filter('menu_order', 'reorder_admin_menu');
		add_action('after_setup_theme', 'init_content_width', 0);
		add_action('customize_register', 'remove_default_customizer_sections', 20);
		add_action('admin_enqueue_scripts', 'init_admin_scripts');
		add_action('login_enqueue_scripts', 'init_admin_scripts');
		// hidden EDITOR in the page post
		add_action('admin_head', function () {
			global $post;

			if (!isset($post))
				return;

			$templates_hide_editor = [
				'page-template/template-home.php',
			];

			$current_template = get_page_template_slug($post->ID);

			if (in_array($current_template, $templates_hide_editor)) {
				remove_post_type_support('page', 'editor'); // Classic editor
				add_filter('use_block_editor_for_post', '__return_false'); // Gutenberg
			}
		});

		// exclude fields for custom post type
		$support_diff = array(
			'editor',
			'excerpt',
			'comments',
			'trackbacks',
			'revisions',
			'custom-fields',
			'author',
			'thumbnail'
		);
		// Banner
		create_custom_post_type(array(
			'post_type' => CPT_PAGE['BANNER'],
			'post_type_slug' => 'banner',
			'post_type_name' => 'Banners',
			'post_type_singular_name' => 'banner',
			'add_new_item' => 'Add new',
			'add_new' => 'Add new',
			'all_items' => 'All',
			'menu_icon' => 'dashicons-images-alt2',
			'is_public' => true,
			'support_diff' => array_diff($support_diff, array('thumbnail', 'editor', 'excerpt')),
		));

		// Company
		create_custom_post_type(array(
			'post_type' => CPT_PAGE['COMPANY'],
			'post_type_slug' => 'company',
			'post_type_name' => 'Company',
			'post_type_singular_name' => 'company',
			'add_new_item' => 'Add new',
			'add_new' => 'Add new',
			'all_items' => 'All',
			'menu_icon' => 'dashicons-building',
			'is_public' => true,
			'support_diff' => array_diff($support_diff, array('thumbnail', 'editor', 'excerpt')),
		));
		// Job
		create_custom_post_type(array(
			'post_type' => CPT_PAGE['JOB'],
			'post_type_slug' => 'job',
			'post_type_name' => 'Jobs',
			'post_type_singular_name' => 'job',
			'add_new_item' => 'Add new',
			'add_new' => 'Add new',
			'all_items' => 'All',
			'menu_icon' => 'dashicons-clipboard',
			'is_public' => true,
			'support_diff' => array_diff($support_diff, array('thumbnail', 'editor', 'excerpt')),
			'capability_type' => ['job', 'jobs'],
			'capabilities' => [
				'edit_post' => 'edit_job',
				'read_post' => 'read_job',
				'delete_post' => 'delete_job',
				'edit_posts' => 'edit_jobs',
				'publish_posts' => 'publish_jobs',
				'read_private_posts' => 'read_private_jobs',
				'delete_posts' => 'delete_jobs',
				'delete_published_posts' => 'delete_published_jobs',
			],
		));
		create_custom_taxonomy([
			'taxonomy' => 'job_category',
			'taxonomy_name' => 'Categories',
			'taxonomy_singular_name' => 'Categories',
			'taxonomy_slug' => 'job-category',
			'post_type' => CPT_PAGE['JOB'],
			'is_hierarchical' => true,
			'capabilities' => [
				'manage_terms' => 'manage_job_terms',
				'edit_terms' => 'edit_job_terms',
				'delete_terms' => 'delete_job_terms',
				'assign_terms' => 'assign_job_terms',
			],
		]);
		create_custom_taxonomy([
			'taxonomy' => 'job_type',
			'taxonomy_name' => 'Types',
			'taxonomy_singular_name' => 'Types',
			'taxonomy_slug' => 'job-type',
			'post_type' => CPT_PAGE['JOB'],
			'is_hierarchical' => true,
			'capabilities' => [
				'manage_terms' => 'manage_job_terms',
				'edit_terms' => 'edit_job_terms',
				'delete_terms' => 'delete_job_terms',
				'assign_terms' => 'assign_job_terms',
			],
		]);
		// Location
		create_custom_post_type(array(
			'post_type' => CPT_PAGE['LOCATION'],
			'post_type_slug' => 'locations',
			'post_type_name' => 'Locations',
			'post_type_singular_name' => 'locations',
			'add_new_item' => 'Add new',
			'add_new' => 'Add new',
			'all_items' => 'All',
			'menu_icon' => 'dashicons-location',
			'is_public' => true,
			'support_diff' => array_diff($support_diff, array('thumbnail', 'editor', 'excerpt')),
		));
		// Team
		create_custom_post_type(array(
			'post_type' => CPT_PAGE['TEAM'],
			'post_type_slug' => 'team',
			'post_type_name' => 'Teams',
			'post_type_singular_name' => 'team',
			'add_new_item' => 'Add new',
			'add_new' => 'Add new',
			'all_items' => 'All',
			'menu_icon' => 'dashicons-groups',
			'is_public' => true,
			'support_diff' => array_diff($support_diff, array('thumbnail', 'editor', 'excerpt')),
		));
	}
	add_action('after_setup_theme', 'init_theme');
}
/**
 * Add variable into script
 * siteUrl, ajaxUrl
 * @return void
 */

if (!function_exists('init_script_extra')) {
	function init_script_extra()
	{
		$primary = get_admin_setting_options('setting_global_color');
		$secondary = get_admin_setting_options('setting_extra_color');
		$heading = get_admin_setting_options('setting_heading_color');
		$text = get_admin_setting_options('setting_text_color');
		echo '
			<script>
				var siteUrl = "' . site_url() . '";
				var ajaxUrl = "' . site_url() . '/wp-admin/admin-ajax.php?action=";
				var adminPostUrl = "' . admin_url('admin-post.php') . '";
			</script>
			<style>
				:root {
					--primary-color: ' . $primary . ';
					--secondary-color: ' . $secondary . ';
					--heading-color: ' . $heading . ';
					--text-color: ' . $text . ';
				}
			</style>
		';
	}
}
/**
 * init frontpage script
 * add css, jquery, libs
 * @return void
 */
if (!function_exists('init_scripts')) {
	function init_scripts()
	{
		// load css
		wp_enqueue_style('def-bootstrap-5.0.2', DEF_VENDOR . '/bootstrap-5.0.2/css/bootstrap.min.css', array(), DEF_VERSION);
		wp_enqueue_style('def-fontawesome-free-7.1.0', DEF_VENDOR . '/fontawesome-free-7.1.0/css/all.min.css', array(), DEF_VERSION);
		wp_enqueue_style('def-swiper-12.0.3', DEF_VENDOR . '/swiper-12.0.3/swiper-bundle.min.css', array(), DEF_VERSION);
		wp_enqueue_style('def-aos', DEF_VENDOR . '/aos/dist/aos.css', array(), DEF_VERSION);

		//custom css
		wp_enqueue_style('def-css', DEF_STYLE . '/custom-style.min.css', array(), DEF_VERSION);

		/* JS CORE */
		wp_enqueue_script('def-jquery', DEF_VENDOR . '/jquery/jquery.min.js', array(), DEF_VERSION);

		/* UTILS */
		wp_enqueue_script('def-libs', DEF_SCRIPTS . '/utils/libs.js', array(), DEF_VERSION, true);
		wp_enqueue_script('def-ajax', DEF_SCRIPTS . '/utils/ajax.js', array(), DEF_VERSION, true);

		/* LIBRARYS */
		wp_enqueue_script('def-bootstrap-5.0.2', DEF_VENDOR . '/bootstrap-5.0.2/js/bootstrap.min.js', array(), DEF_VERSION, true);
		wp_enqueue_script('def-fontawesome-free-7.1.0', DEF_VENDOR . '/fontawesome-free-7.1.0/js/all.min.js', array(), DEF_VERSION, true);
		wp_enqueue_script('def-swiper-12.0.3', DEF_VENDOR . '/swiper-12.0.3/swiper-bundle.min.js', array(), DEF_VERSION, true);
		wp_enqueue_script('def-aos', DEF_VENDOR . '/aos/dist/aos.js', array(), DEF_VERSION, true);
		wp_enqueue_script('def-sweetalert2', DEF_VENDOR . '/sweetalert2/sweetalert2.min.js', array(), DEF_VERSION, true);


		/* MAIN */
		wp_enqueue_script('def-swal', DEF_SCRIPTS . '/utils/swal.js', array(), DEF_VERSION, true);
		wp_enqueue_script('def-main', DEF_SCRIPTS . '/main.js', array(), DEF_VERSION, true);
		wp_enqueue_script('def-mp3', DEF_SCRIPTS . '/pages/mp3.js', array(), DEF_VERSION, true);
	}
	add_action('wp_enqueue_scripts', 'init_scripts');
}
/**
 * Register widget area.
 */
if (!function_exists('init_widgets')) {
	function init_widgets()
	{
		register_sidebar(array(
			'name' => __('Column 1', TEXTDOMAIN),
			'id' => 'footer-column-one',
			'description' => __('', TEXTDOMAIN),
			'before_title' => '<h4 class="footer__title">',
			'after_title' => '</h4><div class="footer__menu">',
		));
		register_sidebar(array(
			'name' => __('Column 2', TEXTDOMAIN),
			'id' => 'footer-column-two',
			'description' => __('', TEXTDOMAIN),
			'before_title' => '<h4 class="footer__title">',
			'after_title' => '</h4><div class="footer__menu">',
		));
	}
	add_action('widgets_init', 'init_widgets');
}
if (!function_exists('get_url_information')) {
	function get_url_information()
	{
		// $result = new stdClass();
		$contact_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-contact.php');
		$post_id = $contact_page?->ID ?? 0;

		$mp3_files = get_custom_field_by_post_id('contact_mp3_files', $post_id);

		if (!is_array($mp3_files)) {
			$mp3_files = [];
		}

		$mp3_files = array_map(function ($item) {
			return $item['contact_mp3_file'] ?? '';
		}, $mp3_files);

		$result['address'] = get_custom_field_by_post_id('contact_address', $post_id) ?? "";
		$result['phone'] = get_custom_field_by_post_id('contact_phone', $post_id) ?? "";
		$result['phone2'] = get_custom_field_by_post_id('contact_phone_2', $post_id) ?? "";
		$result['name'] = get_custom_field_by_post_id('contact_fullname', $post_id) ?? "";
		$result['timework'] = get_custom_field_by_post_id('contact_timework', $post_id) ?? "";
		$result['email'] = get_custom_field_by_post_id('contact_email', $post_id) ?? "";
		$result['maps'] = get_custom_field_by_post_id('contact_googlemap', $post_id) ?? "";
		$result['maps_url'] = get_custom_field_by_post_id('contact_googlemap_url', $post_id) ?? "";
		$result['slogan'] = get_custom_field_by_post_id('contact_slogan', $post_id) ?? "";
		$result['slogan_footer'] = get_custom_field_by_post_id('contact_slogan_footer', $post_id) ?? "";
		$result['socials'] = get_custom_field_by_post_id('contact_socials', $post_id) ?? [];
		$result['form_id'] = get_custom_field_by_post_id('contact_form_id', $post_id) ?? '';
		$result['mp3_files'] = $mp3_files ?? [];
		return $result;
	}
	$GLOBALS['infor'] = get_url_information();
}

// add url while clicking into logo in the login & register page
function agrilabour_login_logo_url()
{
	return home_url();
}
add_filter('login_headerurl', 'agrilabour_login_logo_url');

// add logo into login & register page
function agrilabour_login_logo()
{
	$logo = wp_get_attachment_image_src(get_theme_mod('custom_logo'), 'full');
	$login_page = get_introduce_template_page(TEMPLATES_PAGE . '-login.php');
	if ($logo) {
		?>
		<style>
			body.login h1 a {
				background-image: url('<?php echo $logo[0]; ?>');
			}
		</style>
		<?php
	}
	?>
	<style>
		body.login::before {
			background-image: url('<?php echo $login_page?->thumbnail_url; ?>');
		}
	</style>
	<?php
}
add_action('login_head', 'agrilabour_login_logo');

// add field number phone while register
function agrilabour_add_register_fields()
{
	$login_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-login.php');
	$phone_country_codes = get_custom_field_by_post_id('phone_country_codes', $login_page->ID ?? 0) ?? [];
	?>
	<label for="phone"><?php _e('Phone Number', 'damigoo-team'); ?></label>
	<br />
	<div class="form-group">
		<select name="country_code" class="country_code">
			<?php
			if (!empty($phone_country_codes) && is_array($phone_country_codes)) {
				foreach ($phone_country_codes as $item) { ?>
					<option value="<?php echo $item['phone_country_code']; ?>">
						<?php echo $item['phone_country_name'] . ' (' . $item['phone_country_code'] . ')'; ?>
					</option>
					<?php
				}
			} ?>
		</select>
		<input type="text" name="phone" id="phone" class="input" placeholder="Phone number" />
	</div>
	<?php
}
add_action('register_form', 'agrilabour_add_register_fields');

// add register link
function agrilabour_login_register_buttons()
{
	?>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
			const nav = document.querySelector("#nav");
			if (nav) {
				nav.innerHTML = `
					<a href="wp-login.php">Log in</a> |
					<a href="wp-login.php?action=lostpassword">Lost your password?</a> <br>
					<a href="wp-login.php?action=register&type=candidate">Register as Candidate</a> |
					<a href="wp-login.php?action=register&type=employer">Register as Employer</a>
				`;
			}
		});
	</script>
	<?php
}
add_action('login_footer', 'agrilabour_login_register_buttons');


function agrilabour_validate_register_fields($errors, $sanitized_user_login, $user_email)
{
	if (empty($_POST['phone'])) {
		$errors->add('phone_error', __('Please enter phone number', 'damigoo-team'));
	}

	return $errors;
}
add_filter('registration_errors', 'agrilabour_validate_register_fields', 10, 3);


function agrilabour_save_register_fields($user_id)
{
	if (!empty($_POST['phone'])) {
		$country_code = sanitize_text_field($_POST['country_code'] ?? '');
		$phone = sanitize_text_field($_POST['phone']);

		$full_phone = $country_code . $phone;

		if (function_exists('update_field')) {
			update_field('phone_number', $full_phone, 'user_' . $user_id);
		} else {
			update_user_meta($user_id, 'phone_number', $full_phone);
		}
	}
}
add_action('user_register', 'agrilabour_save_register_fields');

?>