<?php
/**
 * Template Name: Featured Jobs
 */
global $post;

$paged = $_GET['pag'] ?? 1;

$queried_object = get_queried_object();
$term_id = $queried_object?->term_id ?? 0;
$term_title = $queried_object?->name ?? '';
$term_taxonomy = $queried_object?->taxonomy ?? '';

$featured_job_page = get_introduce_template_page(TEMPLATES_PAGE . '-job.php');
$page_id = $featured_job_page?->page_id ?? 0;
$banner_url = get_the_post_thumbnail_url($page_id, 'full') ?? '';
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

$tax_filters = [];
$meta_filters = [];

if ($term_id == 0) {
    if (!empty($cate_ids_checked)) {
        $tax_filters['job_category'] = $cate_ids_checked;
    }

    if (!empty($type_ids_checked)) {
        $tax_filters['job_type'] = $type_ids_checked;
    }
} else {
    // taxonomy archive page
    $tax_filters[$term_taxonomy] = [$term_id];
}

if (!empty($location_ids_checked)) {
    $meta_filters['job_location'] = $location_ids_checked;
}

$keyword = str_replace('-', ' ', $_GET['search'] ?? '');

$job_obj = get_job_list(
    9,
    $paged,
    $tax_filters,
    $meta_filters,
    $keyword
);
$jobs = $job_obj?->data ?? [];
?>
<?php get_header(); ?>
<div class="template-single-page">
    <section class="template-header" <?php echo $banner_attr; ?>>
        <div class="template-header__overlay"></div>
        <div class="container">
            <div class="template-header__content">
                <h2>
                    <?php echo esc_html($term_id > 0 ? $term_title : $featured_job_page?->title); ?>
                </h2>
            </div>
            <?php create_custom_breadcrumb(); ?>
        </div>
    </section>
    <section class="section-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-6 col-sm-12 featured">
                    <div class="section-content pt-4">
                        <div class="row">
                            <?php
                            if (!empty($jobs) && is_array($jobs)) {
                                foreach ($jobs as $key => $item) { ?>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <?php get_template_part(TEMPLATES_PARTS_ITEM, 'item-job', ['item' => $item, 'key' => $key]); ?>
                                    </div>
                                    <?php
                                }
                            } else { ?>
                                <p class="px-4"><?php _e('No data...', 'damigoo-team'); ?></p>
                                <?php
                            } ?>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="pagination justify-content-center">
                                    <?php
                                    $pagination = (object) [
                                        'current_page' => (int) $job_obj?->pagination->current_page,
                                        'total_pages' => (int) $job_obj?->pagination->total_pages,
                                    ];

                                    if ($pagination->total_pages > 1) {
                                        set_query_var('pagination', $pagination);
                                        get_template_part(TEMPLATES_PARTS, 'pagination');
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <?php
                    set_query_var('type_ids_checked', $type_ids_checked);
                    set_query_var('job_type', $job_type);

                    set_query_var('cate_ids_checked', $cate_ids_checked);
                    set_query_var('job_cat', $job_cat);

                    set_query_var('location_ids_checked', $location_ids_checked);
                    set_query_var('locations', $locations);
                    set_query_var('keyword', $keyword);

                    get_template_part(TEMPLATES_PARTS, 'sidebar-job'); ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?php get_footer(); ?>