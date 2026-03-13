<?php
/**
 * Template Name: Login
 */

if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
}
?>
<?php get_header(); ?>
<?php echo get_template_part(TEMPLATES_PARTS, 'none');?>
<?php get_footer(); ?>