<?php
$recruitment_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-recruitment.php');

$job_type = get_query_var('job_type');
$type_ids_checked = get_query_var('type_ids_checked');

$job_cat = get_query_var('job_cat');
$cate_ids_checked = get_query_var('cate_ids_checked');

$locations = get_query_var('locations');
$location_ids_checked = get_query_var('location_ids_checked');
?>
<aside class="sidebar">
    <!-- <?php echo get_template_part(TEMPLATES_PARTS, 'search-form'); ?> -->
    <div class="sidebar-box sidebar-category">
        <h3 class="sidebar-title">
            <?php _e('Locations', TEXTDOMAIN); ?>
        </h3>
        <ul class="sidebar-list">
            <?php
            if (!empty($locations) && is_array($locations)) {
                foreach ($locations as $item) { ?>
                    <li>
                        <label class="filter-checkbox">
                            <input type="checkbox" name="job_location[]"
                                value="<?php echo esc_attr($item['id']); ?>"
                                <?php checked(in_array($item['id'], $location_ids_checked, true)); ?>>
                            <span>
                                <?php echo esc_html($item['title']); ?>
                            </span>
                        </label>
                    </li>
                    <?php
                }
            } ?>
        </ul>
        <button type="button" class="btn btn-filter-job">
            Filter
            <i class="fa-solid fa-filter"></i>
        </button>
    </div>
    <div class="sidebar-box sidebar-category">
        <h3 class="sidebar-title">
            <?php _e('Job Categories', TEXTDOMAIN); ?>
        </h3>
        <ul class="sidebar-list">
            <?php
            if (!empty($job_cat) && is_array($job_cat)) {
                foreach ($job_cat as $item) { ?>
                    <li>
                        <label class="filter-checkbox">
                            <input type="checkbox" name="job_category[]"
                                value="<?php echo esc_attr($item->term_id); ?>"
                                <?php checked(in_array($item->term_id, $cate_ids_checked, true)); ?>>
                            <span>
                                <?php echo esc_html($item->name); ?>
                            </span>
                        </label>
                    </li>
                    <?php
                }
            } ?>
        </ul>
        <button type="button" class="btn btn-filter-job">
            Filter
            <i class="fa-solid fa-filter"></i>
        </button>
    </div>
    <div class="sidebar-box sidebar-category mb-0">
        <h3 class="sidebar-title">
            <?php _e('Job Types', TEXTDOMAIN); ?>
        </h3>
        <ul class="sidebar-list">
            <?php
            if (!empty($job_type) && is_array($job_type)) {
                foreach ($job_type as $item) { ?>
                    <li>
                        <label class="filter-checkbox">
                            <input type="checkbox" name="job_type[]"
                                value="<?php echo esc_attr($item->term_id); ?>"
                                <?php checked(in_array($item->term_id, $type_ids_checked, true)); ?>>
                            <span>
                                <?php echo esc_html($item->name); ?>
                            </span>
                        </label>
                    </li>
                    <?php
                }
            } ?>
        </ul>
        <button type="button" class="btn btn-filter-job">
            Filter
            <i class="fa-solid fa-filter"></i>
        </button>
    </div>
</aside>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        main.recruitmentInitURL('<?php echo $recruitment_page?->url; ?>');
    });
</script>