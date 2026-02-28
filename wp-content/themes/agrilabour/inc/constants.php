<?php
define('DEF_VERSION', '1.0.0');
define('DEF_THEMEROOT', get_stylesheet_directory_uri());
define('DEF_IMAGES', DEF_THEMEROOT . '/images');
define('DEF_SCRIPTS', DEF_THEMEROOT . '/js');
define('DEF_STYLE', DEF_THEMEROOT . '/css');
define('DEF_FONTS', DEF_THEMEROOT . '/fonts');
define('DEF_VENDOR', DEF_THEMEROOT . '/vendors');
define('TEXTDOMAIN', 'damigoo-team');
define('TEMPLATES_PARTS', 'template-parts/content');
define('TEMPLATES_PARTS_DETAIL', 'template-parts/page-details/content');
define('TEMPLATES_PARTS_ITEM', 'template-parts/page-item/content');
define('TEMPLATES_PAGE', 'page-template/template');
define('CPT_PAGE', array(
	'POST' => 'post',
	'BANNER' => 'banner_cpt',
	'COMPANY' => 'company_cpt',
	'JOB' => 'job_cpt',
	'LOCATION' => 'location_cpt',
	'TEAM' => 'team_cpt',
));

define('NONE_IMAGE', DEF_IMAGES . '/no-image.png');
define('AVATAR_NONE_IMAGE', DEF_IMAGES . '/avatar-no-image.png');
define('TOTAL_POST_LIMIT', 12);
define('TOTAL_JOB_LIMIT', 8);

define('APP_STATUS', ['applied', 'reviewing', 'interview', 'rejected', 'hired']);
