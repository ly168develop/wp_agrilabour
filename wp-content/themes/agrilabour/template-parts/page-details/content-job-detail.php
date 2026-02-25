<?php
global $post;
$post_id = $post?->ID ?? 0;
$employer_id = $post?->post_author ?? 0;

$banner_url = get_the_post_thumbnail_url($post_id, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';

$job_cat = get_job_tax_list('job_category');
$job_type = get_job_tax_list('job_type');
$locations = get_location_list();

$cate_ids_checked = [];
if (!empty($_GET['catids'])) {
    $cate_ids_checked = array_map(
        'intval',
        explode(',', sanitize_text_field($_GET['catids']))
    );
}
$type_ids_checked = [];
if (!empty($_GET['typeids'])) {
    $type_ids_checked = array_map(
        'intval',
        explode(',', sanitize_text_field($_GET['typeids']))
    );
}
$location_ids_checked = [];
if (!empty($_GET['locids'])) {
    $location_ids_checked = array_map(
        'intval',
        explode(',', sanitize_text_field($_GET['locids']))
    );
}

$job_obj = get_job_list(9, $paged, 
    [
        'job_category' => $cate_ids_checked, 
        'job_type' => $type_ids_checked
    ],
    [
        'job_location' => $location_ids_checked,
    ]
);

$employer_infor = get_employer_infor($employer_id);


?>


<div class="template-single-page">
    <section class="template-header" <?php echo $banner_attr; ?>>
        <div class="template-header__overlay"></div>
        <div class="container">
            <div class="template-header__content">
                <h2>
                    <?php echo esc_html($post?->post_title); ?>
                </h2>
            </div>
            <?php create_custom_breadcrumb(); ?>
        </div>
    </section>
    <section class="section-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-6 col-sm-12">
                    <div class="article">
                        <div class="ckeditor-content">
                            <?php echo wpautop(wp_kses_post($post?->post_content)); ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <?php 
                    set_query_var('type_ids_checked', $type_ids_checked);
                    set_query_var('job_type', $job_type);

                    set_query_var('cate_ids_checked', $cate_ids_checked);
                    set_query_var('job_cat', $job_cat);

                    set_query_var('location_ids_checked', $location_ids_checked);
                    set_query_var('locations', $locations);

                    set_query_var('job_id', $post_id);
                    set_query_var('employer_infor', $employer_infor);

                    get_template_part(TEMPLATES_PARTS, 'sidebar-job'); ?>
                </div>
            </div>
        </div>
    </section>
</div>