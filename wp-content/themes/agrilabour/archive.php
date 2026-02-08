<?php
	$queried_object = get_queried_object();

	if (is_category() || is_tag() || is_tax()) {
		$taxonomy = $queried_object->taxonomy;
		$taxonomy_obj = get_taxonomy($taxonomy);

		if ($taxonomy_obj && !empty($taxonomy_obj->object_type)) {
			$post_types = $taxonomy_obj->object_type;
			$post_type  = $post_types[0];
		}
	} else {
		$post_type = get_post_type();
	}

	if (CPT_PAGE['POST'] == $post_type) {
	    echo get_template_part(TEMPLATES_PAGE, 'news');
	}elseif (CPT_PAGE['JOB'] == $post_type) {
	    echo get_template_part(TEMPLATES_PAGE, 'job');
	}elseif (CPT_PAGE['LOCATION'] == $post_type) {
	    echo get_template_part(TEMPLATES_PAGE, 'location');
	}else{
		echo get_template_part(TEMPLATES_PAGE, 'none');
		exit;
	}
?>