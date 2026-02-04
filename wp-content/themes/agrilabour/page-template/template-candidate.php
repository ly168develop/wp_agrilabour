<?php
/**
 * Template Name: Candidate
 */

if (!is_user_logged_in()) {
    return;
}

if (!is_page(page: 'candidate')) {
    return;
}

$user = wp_get_current_user();

if (!in_array('candidate', $user->roles, true)) {
    wp_redirect(home_url('/employer'));
    exit;
}
?>
<?php get_header(); ?>
<?php echo get_template_part(TEMPLATES_PARTS, 'page'); ?>
<?php get_footer(); ?>