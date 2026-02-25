<?php

/**
 * Template Name: Employer List Application
 */
require_page_access('list-application', ['employer', 'administrator']);

if (!is_user_logged_in() || !is_page('list-application')) {
    wp_redirect(home_url('/'));
    return;
}

$employer_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer.php');
$list_apply_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer-list-apply.php', true, $employer_page?->ID ?? 0);

$application_id = $_GET['id'] ?? 0;
$action = $_GET['action'] ?? '';

$applications = get_applications(get_current_user_id(), 'employer', $application_id);

if ($application_id > 0 && $action === 'edit' && empty($applications)) {
    wp_redirect(home_url('/employer/list-application/'));
}

?>
<?php get_header(); ?>
<section class="section-wrapper p-0">
    <div class="my-account">
        <?php echo get_template_part(TEMPLATES_PARTS, 'account-sidebar'); ?>
        <main class="account-content">
            <div class="account-content-wrapper">
                <div class="tab-content js-tab-init">
                    <div class="account-tab-content">
                        <div class="account-tab-title">
                            <?php
                            if ($action === 'edit' && $application_id > 0 && !empty($applications)) { ?>
                                <h3><?php echo esc_html($applications[0]->job_title); ?></h3>
                            <?php
                            } else { ?>
                                <h3><?php _e('List of Applicants', 'damigoo-team'); ?></h3>
                            <?php
                            } ?>
                        </div>
                        <div class="account-tab-body">
                            <div class="container-fluid">
                                <?php
                                if ($action === 'edit' && $application_id > 0 && !empty($applications)) { ?>
                                    <div class="form-wrapper bg-white">
                                        <div class="row">
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Status', 'damigoo-team'); ?></label>
                                                    <select name="status" id="application_status">
                                                        <?php foreach (APP_STATUS as $status): ?>
                                                            <option value="<?= esc_attr($status); ?>" <?= selected($applications[0]->status, $status); ?>>
                                                                <?= esc_html(ucfirst($status)); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('CV File', 'damigoo-team'); ?></label>
                                                    <?php
                                                    if ($applications[0]->cv_file && $applications[0]->cv_file['url']) { ?>
                                                        <p>
                                                            <a href="<?php echo esc_url($applications[0]->cv_file['url'] ?? ''); ?>">
                                                                <i class="fa-solid fa-file-arrow-down fa-2x"></i>
                                                            </a>
                                                        </p>
                                                    <?php
                                                    } ?>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Candidate', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->candidate_name); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Applied Date', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html(format_date($applications[0]->created_at, 'm/d/Y')); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Phone', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->candidate_phone); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Email', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->candidate_email); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Date of Birth', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->candidate_birth); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Current Location (City/Province)', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->candidate_address); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Do you have experience in this type of job?', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->experience); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Most Recent Job', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->most_recent_job); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Do you have any license?', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->has_license); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Are you physically fit for this job?', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->physically_fit ? 'Yes' : 'No'); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('When can you start working?', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->start_work_date); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Can you work in shifts?', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->can_work_shifts ? 'Yes' : 'No'); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Are you willing to work overtime?', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($applications[0]->willing_overtime ? 'Yes' : 'No'); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label><?php _e('Updated Date', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html(format_date($applications[0]->updated_at == '' ? $applications[0]->created_at : $applications[0]->updated_at, 'm/d/Y')); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form__act">
                                        <div class="d-flex justify-content-end">
                                            <div class="form__act-wrapper">
                                                <a href="<?php echo esc_url(wp_get_referer()); ?>" class="btn btn-warning">
                                                    <i class="fa-solid fa-arrow-left-long"></i>
                                                    <?php _e('Back', 'damigoo-team'); ?>
                                                </a>
                                                <button class="btn btn-danger btn_delete_application"
                                                    data-id="<?php echo esc_attr($application_id); ?>"
                                                    data-reload="1">
                                                    <?php _e('Delete', 'damigoo-team'); ?>
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                } else { ?>
                                    <div class="table-responsive form-wrapper">
                                        <table class="table table-bordered table-hover align-middle" id="list-applications">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 60px;" class="text-center">#</th>
                                                    <th>Job</th>
                                                    <th style="width: 80px;">Status</th>
                                                    <th style="width: 220px;">Candidate</th>
                                                    <th style="width: 220px;">Email</th>
                                                    <th style="width: 120px;">Date Applied</th>
                                                    <th style="width: 120px;" class="text-center"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($applications) && is_array($applications)) {
                                                    foreach ($applications as $key => $item) { ?>
                                                        <tr class="application-id-<?= $item->id; ?>">
                                                            <td class="text-center col-index">
                                                                <?php echo esc_html($key + 1); ?>
                                                            </td>
                                                            <td>
                                                                <div class="fw-semibold">
                                                                    <?php echo esc_html($item->job_title); ?>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="fw-semibold">
                                                                    <?php echo esc_html(ucfirst($item->status)); ?>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="fw-semibold">
                                                                    <?php echo esc_html($item->candidate_name); ?>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="fw-semibold">
                                                                    <?php echo esc_html($item->candidate_email); ?>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="fw-semibold">
                                                                    <?php echo esc_html(format_date($item->created_at, 'm/d/Y')); ?>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="<?php echo esc_url($list_apply_page?->url); ?>?action=edit&id=<?= $item->id ?>" class="btn btn-success px-4 py-3 m-1">
                                                                    <i class="fa-regular fa-eye"></i>
                                                                </a>
                                                                <button class="btn btn-danger px-4 py-3 m-1 btn_delete_application"
                                                                    data-id="<?php echo esc_attr($item->id); ?>"
                                                                    data-reload="0">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                    }
                                                } else { ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted">
                                                            <?php _e('No data...', 'damigoo-team'); ?>
                                                        </td>
                                                    </tr>
                                                <?php
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>
<?php
wp_enqueue_script('def-js-application', DEF_SCRIPTS . '/pages/application.js', array(), DEF_VERSION, true); ?>
<script>
    $(document).ready(function() {
        application.init('<?php echo $application_id; ?>', '<?php echo $list_apply_page?->url; ?>');
    })
</script>
<?php get_footer(); ?>