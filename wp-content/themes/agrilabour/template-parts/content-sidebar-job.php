<?php
$recruitment_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-recruitment.php');
$apply_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-job-apply.php');

$job_type = get_query_var('job_type');
$type_ids_checked = get_query_var('type_ids_checked');

$job_cat = get_query_var('job_cat');
$cate_ids_checked = get_query_var('cate_ids_checked');

$locations = get_query_var('locations');
$location_ids_checked = get_query_var('location_ids_checked');

$job_id = get_query_var('job_id');
$employer_infor = get_query_var('employer_infor');
$keyword = get_query_var('keyword');
?>
<aside class="sidebar">
    <?php
    if ($employer_infor) { ?>
        <div class="sidebar-box sidebar-category">
            <h3 class="sidebar-title">
                <?php _e('Employer Information', 'damigoo-team'); ?>
            </h3>
            <ul class="employer-box__list">
                <li>
                    <span class="label">
                        <i class="fa-solid fa-user"></i>
                        <?php _e('Name', 'damigoo-team'); ?>:
                    </span>
                    <span class="value"><?php echo esc_html($employer_infor['name']); ?></span>
                </li>
                <li>
                    <span class="label">
                        <i class="fa-regular fa-building"></i>
                        <?php _e('Company', 'damigoo-team'); ?>:
                    </span>
                    <span class="value"><?php echo esc_html($employer_infor['company'] ?? ''); ?></span>
                </li>
                <li>
                    <span class="label">
                        <i class="fa-regular fa-envelope"></i>
                        <?php _e('Email', 'damigoo-team'); ?>:
                    </span>
                    <span class="value">
                        <a
                            href="mailto:<?php echo esc_attr($employer_infor['email']); ?>"><?php echo esc_html($employer_infor['email']); ?></a>
                    </span>
                </li>
                <li>
                    <span class="label">
                        <i class="fa-solid fa-phone"></i>
                        <?php _e('Phone', 'damigoo-team'); ?>:
                    </span>
                    <span class="value">
                        <a href="tel:<?php echo esc_attr($employer_infor['phone']); ?>">
                            <?php echo esc_html(format_phone($employer_infor['phone'])); ?>
                        </a>
                    </span>
                </li>
                <?php
                if ($employer_infor['company_url'] !== '') { ?>
                    <li>
                        <span class="label">
                            <i class="fa-solid fa-earth-americas"></i>
                            <?php _e('Website', 'damigoo-team'); ?>:
                        </span>
                        <span class="value">
                            <a href="<?php echo esc_url($employer_infor['company_url']); ?>"
                                target="_blank"><?php echo esc_html($employer_infor['company']); ?></a>
                        </span>
                    </li>
                    <?php
                }
                if (is_user_logged_in()) {
                    if (is_user_candidate()) { ?>
                        <li>
                            <a href="<?php echo esc_url($apply_page?->url); ?>?job_id=<?php echo $job_id; ?>"
                                class="btn btn-join-the-job">
                                <?php _e('Aplly for this job', 'damigoo-team'); ?>
                                <i class="fa-solid fa-arrow-pointer"></i>
                            </a>
                        </li>
                        <?php
                    } else { ?>
                        <li class="warning-text">
                            <?php _e('You are currently logged in as an employer, so you cannot apply for this job.', 'damigoo-team'); ?>
                        </li>
                        <?php
                    }
                } else { ?>
                    <li>
                        <a href="<?php echo esc_url(wp_login_url()); ?>" class="btn btn-login-before-join">
                            <?php _e('Login before aplly', 'damigoo-team'); ?>
                            <i class="fa-solid fa-arrow-pointer"></i>
                        </a>
                    </li>
                    <?php

                } ?>
            </ul>
        </div>
        <?php
    } ?>
    <div class="sidebar-box sidebar-search">
        <h3 class="sidebar-title">
            <?php _e('Search', 'damigoo-team'); ?>
        </h3>
        <div class="search-form">
            <input type="search" name="search" value="<?php echo esc_attr($keyword); ?>"
                placeholder="<?php _e('Keyword...', 'damigoo-team'); ?>">
            <button type="button" class="btn btn-filter-job">
                <?php _e('Search', 'damigoo-team'); ?>
            </button>
        </div>
    </div>
    <div class="sidebar-box sidebar-category">
        <h3 class="sidebar-title">
            <?php _e('Locations', 'damigoo-team'); ?>
        </h3>
        <ul class="sidebar-list">
            <?php
            if (!empty($locations) && is_array($locations)) {
                foreach ($locations as $item) { ?>
                    <li>
                        <label class="filter-checkbox">
                            <input type="checkbox" name="job_location[]" value="<?php echo esc_attr($item['id']); ?>" <?php checked(in_array($item['id'], $location_ids_checked, true)); ?>>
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
            <?php _e('Filter', 'damigoo-team'); ?>
            <i class="fa-solid fa-filter"></i>
        </button>
    </div>
    <div class="sidebar-box sidebar-category">
        <h3 class="sidebar-title">
            <?php _e('Job Categories', 'damigoo-team'); ?>
        </h3>
        <ul class="sidebar-list">
            <?php
            if (!empty($job_cat) && is_array($job_cat)) {
                foreach ($job_cat as $item) { ?>
                    <li>
                        <label class="filter-checkbox">
                            <input type="checkbox" name="job_category[]" value="<?php echo esc_attr($item->term_id); ?>" <?php checked(in_array($item->term_id, $cate_ids_checked, true)); ?>>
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
            <?php _e('Filter', 'damigoo-team'); ?>
            <i class="fa-solid fa-filter"></i>
        </button>
    </div>
    <div class="sidebar-box sidebar-category mb-0">
        <h3 class="sidebar-title">
            <?php _e('Job Types', 'damigoo-team'); ?>
        </h3>
        <ul class="sidebar-list">
            <?php
            if (!empty($job_type) && is_array($job_type)) {
                foreach ($job_type as $item) { ?>
                    <li>
                        <label class="filter-checkbox">
                            <input type="checkbox" name="job_type[]" value="<?php echo esc_attr($item->term_id); ?>" <?php checked(in_array($item->term_id, $type_ids_checked, true)); ?>>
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
            <?php _e('Filter', 'damigoo-team'); ?>
            <i class="fa-solid fa-filter"></i>
        </button>
    </div>
</aside>
<?php wp_enqueue_script('def-js-job-sidebar', DEF_SCRIPTS . '/pages/job-sidebar.js', array(), DEF_VERSION, true); ?>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        jobsidebar.recruitmentInitURL('<?php echo $recruitment_page?->url; ?>');
    });
</script>