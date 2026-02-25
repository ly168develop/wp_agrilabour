<?php
/**
 * Template Name: Employer Edit Job
 */
require_page_access('edit-job', ['employer', 'administrator']);

$job_id = $_GET['job_id'] ?? 0;
$action = $_GET['action'] ?? '';
$job_detail = get_job_detail($job_id, get_current_user_id());
$job_id_detail = $job_detail?->id ?? 0;

if ($job_id > 0 && $action === 'edit' && !$job_id_detail) {
    wp_redirect(home_url('/employer/list-jobs/'));
}

$job_category = get_job_tax_list('job_category');
$job_type = get_job_tax_list('job_type');
$location = get_location_list();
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
                            <h3><?php _e('Post Jobs', 'damigoo-team'); ?></h3>
                        </div>
                        <div class="account-tab-body">
                            <div class="container-fluid">
                                <form id="job_form_update" method="post"
                                    action="<?php echo admin_url('admin-post.php'); ?>">
                                    <?php if ($job_id_detail > 0): ?>
                                        <input type="hidden" name="job_id" value="<?php echo $job_id_detail; ?>">
                                        <input type="hidden" name="action" value="update_job">
                                        <?php wp_nonce_field('update_job_action', 'update_job_nonce'); ?>
                                    <?php else: ?>
                                        <input type="hidden" name="action" value="create_job">
                                        <?php wp_nonce_field('create_job_action', 'create_job_nonce'); ?>
                                    <?php endif; ?>
                                    <div class="form-wrapper">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-6 col-sm-12">
                                                <div class="tabbox__wrapper">
                                                    <div class="tabbox__title line-1">
                                                        <?php _e('Information', 'damigoo-team'); ?>
                                                    </div>
                                                    <div class="tabbox__content">
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Title Job', 'damigoo-team'); ?></label>
                                                            <input type="text" class="form-control" name="job_title"
                                                                value="<?php echo esc_attr($job_detail?->post_title); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Salary', 'damigoo-team'); ?></label>
                                                            <input type="text" class="form-control" name="job_salary"
                                                                value="<?php echo esc_attr($job_detail?->job_salary); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Total Slot', 'damigoo-team'); ?></label>
                                                            <input type="number" class="form-control" name="job_slot"
                                                                value="<?php echo esc_attr($job_detail?->job_slot); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Time work', 'damigoo-team'); ?></label>
                                                            <input type="date" class="form-control" name="job_start_date"
                                                                value="<?php echo esc_attr(format_date($job_detail?->job_start_date, 'Y-m-d')); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Status', 'damigoo-team'); ?></label>
                                                            <select name="job_status">
                                                                <option value="draft" <?php echo $job_detail?->job_status === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                                                <option value="open" <?php echo $job_detail?->job_status === 'open' ? 'selected' : ''; ?>>
                                                                    Open</option>
                                                                <option value="closed" <?php echo $job_detail?->job_status === 'closed' ? 'selected' : ''; ?>>Closed</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Start date', 'damigoo-team'); ?></label>
                                                            <input type="date" class="form-control"
                                                                name="application_start_date"
                                                                value="<?php echo esc_attr(format_date($job_detail?->application_start_date, 'Y-m-d')); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('End date', 'damigoo-team'); ?></label>
                                                            <input type="date" class="form-control"
                                                                name="application_end_date"
                                                                value="<?php echo esc_attr(format_date($job_detail?->application_end_date, 'Y-m-d')); ?>" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Category', 'damigoo-team'); ?></label>
                                                            <select name="job_category[]">
                                                                <?php foreach ($job_category as $item): ?>
                                                                    <option value="<?= $item->term_id ?>"
                                                                        <?= in_array($item->term_id, array_column($job_detail?->job_category ?? [], 'id')) ? 'selected' : '' ?>>
                                                                        <?= esc_html($item->name) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Job Type', 'damigoo-team'); ?></label>
                                                            <select name="job_type[]">
                                                                <?php foreach ($job_type as $item): ?>
                                                                    <option value="<?= $item->term_id ?>"
                                                                        <?= in_array($item->term_id, array_column($job_detail?->job_type ?? [], 'id')) ? 'selected' : '' ?>>
                                                                        <?= esc_html($item->name) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Location', 'damigoo-team'); ?></label>
                                                            <select name="job_location[]" class="form-control" multiple>
                                                                <?php foreach ($location as $item): ?>
                                                                    <option value="<?php echo esc_attr($item['id']); ?>" <?php echo in_array($item['id'], $job_detail?->location_ids ?? []) ? 'selected' : ''; ?>>
                                                                        <?php echo esc_html($item['title']); ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-6 col-sm-12">
                                                <div class="tabbox__wrapper">
                                                    <div class="tabbox__title line-1">
                                                        <?php _e('Detail', 'damigoo-team'); ?>
                                                    </div>
                                                    <div class="tabbox__content">
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Description', 'damigoo-team'); ?></label>
                                                            <textarea name="job_description" rows="10" class="ckeditor">
                                                                <?php echo wp_kses_post($job_detail?->content); ?>
                                                            </textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Required', 'damigoo-team'); ?></label>
                                                            <textarea name="job_required" rows="10" class="ckeditor">
                                                                <?php echo wp_kses_post($job_detail?->job_required); ?>
                                                            </textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for=""><?php _e('Interest', 'damigoo-team'); ?></label>
                                                            <textarea name="job_interest" rows="10" class="ckeditor">
                                                                <?php echo wp_kses_post($job_detail?->job_interest); ?>
                                                            </textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form__act">
                                        <div id="form-message" class="mt-3 d-none"></div>
                                        <div class="d-flex justify-content-end">
                                            <div class="form__act-wrapper">
                                                <a href="<?php echo esc_url(wp_get_referer()); ?>" class="btn btn-warning">
                                                    <i class="fa-solid fa-arrow-left-long"></i>
                                                    <?php _e('Back', 'damigoo-team'); ?>
                                                </a>
                                                <?php
                                                if ($job_id_detail > 0) { ?>
                                                    <button class="btn btn-danger px-4 py-3 btn_delete_job"
                                                        data-id="<?= $job_id_detail ?>"
                                                        data-nonce="<?php echo esc_attr(wp_create_nonce('delete_job_action')); ?>">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                        <?php _e('Delete', 'damigoo-team'); ?>
                                                    </button>
                                                    <?php
                                                } ?>
                                                <button type="submit" class="btn btn-success" id="btn_update_job">
                                                    <i class="fa-solid fa-marker"></i>
                                                    <span
                                                        class="btn-text"><?php _e($job_id_detail ? 'Update' : 'Create', 'damigoo-team'); ?></span>
                                                    <span class="spinner-border spinner-border-sm d-none" role="status"
                                                        aria-hidden="true"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>
<?php
wp_enqueue_script('def-js-employer', DEF_SCRIPTS . '/pages/employer.js', array(), DEF_VERSION, true); ?>
<?php get_footer(); ?>