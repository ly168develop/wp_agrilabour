<?php get_header(); ?>
<?php if (is_front_page()): ?>
	<?php echo get_template_part(TEMPLATES_PARTS, 'front-page'); ?>
<?php else: ?>
	<?php
	echo get_template_part(TEMPLATES_PARTS, 'page');
	?>
<?php endif; ?>
<?php get_footer(); ?>