<?php get_header(); ?>
<?php
$post_type = get_post_type($post->ID);

if (CPT_PAGE['POST'] == $post_type) {
	echo get_template_part(TEMPLATES_PARTS, 'post');
} else {
	echo get_template_part(TEMPLATES_PARTS, 'none');
}
?>
<?php get_footer(); ?>