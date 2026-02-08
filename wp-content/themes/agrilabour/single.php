<?php get_header(); ?>
<?php
$post_type = get_post_type($post->ID);

if (CPT_PAGE['POST'] == $post_type) {
	echo get_template_part(TEMPLATES_PARTS, 'post');
}elseif (CPT_PAGE['JOB'] == $post_type) {
	echo get_template_part(TEMPLATES_PARTS_DETAIL, 'job-detail');
}elseif (CPT_PAGE['TEAM'] == $post_type) {
	echo get_template_part(TEMPLATES_PARTS_DETAIL, 'team-detail');
}elseif (CPT_PAGE['LOCATION'] == $post_type) {
	echo get_template_part(TEMPLATES_PARTS_DETAIL, 'location-detail');
} else {
	echo get_template_part(TEMPLATES_PARTS, 'none');
}
?>
<?php get_footer(); ?>