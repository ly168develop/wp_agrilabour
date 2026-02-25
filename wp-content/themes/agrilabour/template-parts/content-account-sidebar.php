<?php
$user = get_current_user_information();
$employer_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer.php');
$employer_profile_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer-profile.php', true, $employer_page?->ID ?? 0);

$employer_list_job_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer-list-job.php', true, $employer_page?->ID ?? 0);
$employer_edit_job_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer-edit-job.php', true, $employer_page?->ID ?? 0);
$employer_apply_list_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer-list-apply.php', true, $employer_page?->ID ?? 0);

$candidate_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-candidate.php');
$candidate_profile_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-candidate-profile.php', true, $candidate_page?->ID ?? 0);
$candidate_apply_list_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-candidate-list-apply.php', true, $candidate_page?->ID ?? 0);


$is_employer = current_user_can('administrator') || current_user_can('employer');
$account_url = $is_employer ? $employer_page?->url : $candidate_page?->url;
$profile_url = $is_employer ? $employer_profile_page?->url : $candidate_profile_page?->url;
?>
<aside class="account-sidebar">
    <div class="account-user">
        <div class="avatar">
            <img src="<?php echo AVATAR_NONE_IMAGE; ?>" alt="User Avatar">
        </div>
        <h4 class="name">
            <?php
            if (is_user_logged_in()) {
                echo esc_html($user['display_name'] ?? '');
            } else {
                echo 'Anonymous';
            } ?>
        </h4>
        <span class="role">
            <?php echo esc_html($user['role'] ?? ''); ?>
        </span>
    </div>
    <ul class="account-menu nav nav-pills flex-column" role="tablist">
        <li class="nav-item">
            <a href="<?php echo esc_url($account_url); ?>" class="nav-link">
                <i class="fa-solid fa-grip"></i>
                <?php _e('Dashboard', 'damigoo-team'); ?>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo esc_url($profile_url); ?>" class="nav-link <?= menu_active('/profile/') ?>">
                <i class="fa-solid fa-user"></i>
                <?php _e('My Profile', 'damigoo-team'); ?>
            </a>
        </li>
        <?php
        if ($is_employer) { ?>
            <li class="nav-item">
                <a href="<?php echo esc_url($employer_edit_job_page?->url); ?>" class="nav-link <?= menu_active('/edit-job/') ?>">
                    <i class="fa-solid fa-chess-queen"></i>
                    <?php _e('Add New Job', 'damigoo-team'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo esc_url($employer_list_job_page?->url); ?>" class="nav-link <?= menu_active('/list-jobs/') ?>">
                    <i class="fa-solid fa-list-check"></i>
                    <?php _e('List of Jobs', 'damigoo-team'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo esc_url($employer_apply_list_page?->url); ?>" class="nav-link <?= menu_active('/list-application/') ?>">
                    <i class="fa-solid fa-check-to-slot"></i>
                    <?php _e('List of Applicants', 'damigoo-team'); ?>
                </a>
            </li>
            <?php
        } else { ?>
            <li class="nav-item">
                <a href="<?php echo esc_url($candidate_apply_list_page?->url); ?>" class="nav-link <?= menu_active('/list-application/') ?>">
                    <i class="fa-solid fa-check-to-slot"></i>
                    <?php _e('List of Applied Jobs', 'damigoo-team'); ?>
                </a>
            </li>
            <?php
        } ?>
        <li class="logout">
            <a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <?php _e('Logout', 'damigoo-team'); ?>
            </a>
        </li>
    </ul>
</aside>