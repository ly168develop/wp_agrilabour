<?php
defined('ABSPATH') || exit;
$is_search_job = intval($_GET['search_job'] ?? 0);

if($is_search_job){
    echo get_template_part(TEMPLATES_PAGE, 'search-job');
}else{
    echo get_template_part(TEMPLATES_PAGE, 'search');
}
