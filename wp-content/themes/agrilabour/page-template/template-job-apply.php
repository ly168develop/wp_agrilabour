<?php

/**
 * Template Name: Jobs Apply
 */
global $post;
$post_id = $post?->ID ?? 0;

$banner_url = get_the_post_thumbnail_url($post_id, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';

$job_id = $_GET['job_id'] ?? 0;

$job_detail = get_job_detail($job_id);

$apply_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-job-apply.php');

$user = get_current_user_information();

?>
<?php get_header(); ?>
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
            <div class="form-wrapper p-5 bg-white">
                <form id="applyJobForm" class="form-hidden" enctype="multipart/form-data">
                    <input type="hidden" name="job_id" value="<?php echo esc_attr($job_id); ?>">
                    <div class="form-loading">
                        <div class="spinner"></div>
                    </div>
                    <div class="step-indicator mb-5">
                        <div class="progress-line">
                            <div class="progress-line-fill"></div>
                        </div>
                        <div class="step-item active" data-step="1">
                            <div class="step-circle">1</div>
                            <div class="step-label">
                                <?php _e('Basic Information', 'damigoo-team'); ?>
                            </div>
                        </div>
                        <div class="step-item" data-step="2">
                            <div class="step-circle">2</div>
                            <div class="step-label">
                                <?php _e('Work Experience', 'damigoo-team'); ?>
                            </div>
                        </div>
                        <div class="step-item" data-step="3">
                            <div class="step-circle">3</div>
                            <div class="step-label">
                                <?php _e('Availability & Work Conditions', 'damigoo-team'); ?>
                            </div>
                        </div>
                        <div class="step-item" data-step="4">
                            <div class="step-circle">4</div>
                            <div class="step-label">
                                <?php _e('Confirmation', 'damigoo-team'); ?>
                            </div>
                        </div>
                    </div>
                    <!-- STEP 1 -->
                    <div class="form-step active" data-step="1">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Full Name', 'damigoo-team'); ?> <span
                                            class="required">*</span></label>
                                    <input type="text" class="form-control" name="apply_full_name" required
                                        value="<?php echo esc_attr($user['display_name'] ?? ''); ?>"
                                        data-label="<?php _e('Full Name', 'damigoo-team'); ?> <span class='required'>*</span>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Phone Number', 'damigoo-team'); ?> <span
                                            class="required">*</span></label>
                                    <input type="tel" class="form-control" name="apply_phone_number" required
                                        value="<?php echo esc_attr($user['phone'] ?? ''); ?>"
                                        data-label="<?php _e('Phone Number', 'damigoo-team'); ?> <span class='required'>*</span>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Date of Birth', 'damigoo-team'); ?> <span
                                            class="required">*</span></label>
                                    <input type="date" class="form-control" value="<?php echo esc_attr(format_date($user['birth'] ?? '', 'Y-m-d')); ?>" name="apply_date_of_birth" required
                                        data-label="<?php _e('Date of Birth', 'damigoo-team'); ?> <span class='required'>*</span>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Gender', 'damigoo-team'); ?> <span
                                            class="required">*</span></label>
                                    <select class="form-select" name="gender" required
                                        data-label="<?php _e('Gender', 'damigoo-team'); ?> <span class='required'>*</span>">
                                        <option value=""><?php _e('Select gender', 'damigoo-team'); ?></option>
                                        <option <?= $user['gender'] == 'male' ? 'selected' : '' ?>><?php _e('Male', 'damigoo-team'); ?></option>
                                        <option <?= $user['gender'] == 'female' ? 'selected' : '' ?>><?php _e('Female', 'damigoo-team'); ?></option>
                                        <option <?= $user['gender'] == 'other' ? 'selected' : '' ?>><?php _e('Other', 'damigoo-team'); ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Current Location (City/Province)', 'damigoo-team'); ?>
                                        <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="apply_location" required
                                        value="<?php echo esc_attr($user['address'] ?? ''); ?>"
                                        data-label="<?php _e('Current Location (City/Province)', 'damigoo-team'); ?> <span class='required'>*</span>">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-success btn-move-step" data-type="btn-next">
                                <?php _e('Next', 'damigoo-team'); ?>
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </button>
                        </div>
                    </div>
                    <!-- STEP 2 -->
                    <div class="form-step" data-step="2">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label">
                                        <?php _e('Your CV', 'damigoo-team'); ?>
                                    </label>
                                    <input type="file" class="form-control" name="apply_cv_file"
                                        data-label="<?php _e('Your CV', 'damigoo-team'); ?>"
                                        data-val-default="<?php _e('Use the default CV from your account', 'damigoo-team'); ?>">
                                    <p class="helper-text">
                                        <?php _e('Skip this field if you want to use the default CV from your account', 'damigoo-team'); ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Do you have experience in this type of job?', 'damigoo-team'); ?>
                                        <span class="required">*</span></label>
                                    <select class="form-select" name="apply_experience_level" required
                                        data-label="<?php _e('Do you have experience in this type of job?', 'damigoo-team'); ?> <span class='required'>*</span>">
                                        <option value=""><?php _e('Select', 'damigoo-team'); ?></option>
                                        <option><?php _e('No experience', 'damigoo-team'); ?></option>
                                        <option><?php _e('Less than 1 year', 'damigoo-team'); ?></option>
                                        <option><?php _e('1 - 3 years', 'damigoo-team'); ?></option>
                                        <option><?php _e('More than 3 years', 'damigoo-team'); ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Most Recent Job', 'damigoo-team'); ?></label>
                                    <input type="text" class="form-control" name="apply_recent_job"
                                        data-label="<?php _e('Most Recent Job', 'damigoo-team'); ?>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Do you have any license?', 'damigoo-team'); ?></label>
                                    <input type="text" class="form-control" name="apply_license"
                                        placeholder="Licence 1, Licence 2,.."
                                        data-label="<?php _e('Do you have any license?', 'damigoo-team'); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-danger btn-move-step me-2" data-type="btn-prev">
                                <i class="fa-solid fa-arrow-left-long"></i>
                                <?php _e('Back', 'damigoo-team'); ?>
                            </button>
                            <button type="button" class="btn btn-success btn-move-step" data-type="btn-next">
                                <?php _e('Next', 'damigoo-team'); ?>
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </button>
                        </div>
                    </div>
                    <!-- STEP 3 -->
                    <div class="form-step" data-step="3">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Are you physically fit for this job?', 'damigoo-team'); ?>
                                        <span class="required">*</span></label>
                                    <select class="form-select" name="apply_physical_fitness" required
                                        data-label="<?php _e('Are you physically fit for this job?', 'damigoo-team'); ?> <span class='required'>*</span>">
                                        <option value=""><?php _e('Select', 'damigoo-team'); ?></option>
                                        <option><?php _e('Yes', 'damigoo-team'); ?></option>
                                        <option><?php _e('No', 'damigoo-team'); ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('When can you start working?', 'damigoo-team'); ?>
                                        <span class="required">*</span></label>
                                    <select class="form-select" name="apply_start_date"
                                        data-label="<?php _e('When can you start working?', 'damigoo-team'); ?> <span class='required'>*</span>"
                                        required>
                                        <option value=""><?php _e('Select', 'damigoo-team'); ?></option>
                                        <option><?php _e('Immediately', 'damigoo-team'); ?></option>
                                        <option><?php _e('Within 1 week', 'damigoo-team'); ?></option>
                                        <option><?php _e('Within 1 month', 'damigoo-team'); ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Can you work in shifts?', 'damigoo-team'); ?></label>
                                    <select class="form-select" name="apply_shift_work"
                                        data-label="<?php _e('Can you work in shifts?', 'damigoo-team'); ?>">
                                        <option value=""><?php _e('Select', 'damigoo-team'); ?></option>
                                        <option><?php _e('Yes', 'damigoo-team'); ?></option>
                                        <option><?php _e('No', 'damigoo-team'); ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Are you willing to work overtime?', 'damigoo-team'); ?></label>
                                    <select class="form-select" name="apply_overtime"
                                        data-label="<?php echo _e('Are you willing to work overtime?', 'damigoo-team'); ?>">
                                        <option value="">Select</option>
                                        <option><?php _e('Yes', 'damigoo-team'); ?></option>
                                        <option><?php _e('No', 'damigoo-team'); ?></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-danger btn-move-step me-2" data-type="btn-prev">
                                    <i class="fa-solid fa-arrow-left-long"></i>
                                    <?php _e('Back', 'damigoo-team'); ?>
                                </button>
                                <button type="button" class="btn btn-success btn-move-step" data-type="btn-next">
                                    <?php _e('Next', 'damigoo-team'); ?>
                                    <i class="fa-solid fa-arrow-right-long"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- STEP 4 -->
                    <div class="form-step" data-step="4">
                        <div class="row">
                            <div class="col-12">
                                <div class="row review-box"></div>
                            </div>
                            <div class="privacy bg-dark text-white p-5 mb-4 rounded">
                                <div class="ckeditor-content">
                                    <?php echo wpautop(wp_kses_post($apply_page?->post_content)); ?>
                                </div>
                                <div class="form-group">
                                    <input class="form-check-input w-auto h-auto p-3 mt-1" type="checkbox"
                                        name="apply_confirm_information" required>
                                    <label class="form-check-label">
                                        <?php _e('I have read and accept the Terms & Conditions', 'damigoo-team'); ?>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-danger btn-move-step me-2" data-type="btn-prev">
                                <i class="fa-solid fa-arrow-left-long"></i>
                                <?php _e('Back', 'damigoo-team'); ?>
                            </button>
                            <button type="button" class="btn btn-success btn-submit">
                                <?php _e('Submit', 'damigoo-team'); ?>
                                <i class="fa-regular fa-floppy-disk"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
<?php
wp_enqueue_script('def-job-apply', DEF_SCRIPTS . '/pages/job-apply.js', array('def-swal', 'jquery'), DEF_VERSION, true); ?>
<script>
    $(document).ready(function() {
        apply.init('<?php echo $job_detail?->employer_id ?? 0; ?>', '<?php echo $user['ID'] ?? 0; ?>', '<?php echo $job_id; ?>');
    });
</script>
<?php get_footer(); ?>