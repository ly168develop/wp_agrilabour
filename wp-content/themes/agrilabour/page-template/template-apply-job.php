<?php
/**
 * Template Name: Apply Jobs
 */
global $post;
$post_id = $post?->ID ?? 0;


$banner_url = get_the_post_thumbnail_url($post_id, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';

$job_id = $_GET['job_id'] ?? 0;

$job_detail = get_job_detail($job_id);

// require_page_access('profile', ['candidate']);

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
                                <?php _e('Basic Information', TEXTDOMAIN); ?>
                            </div>
                        </div>
                        <div class="step-item" data-step="2">
                            <div class="step-circle">2</div>
                            <div class="step-label">
                                <?php _e('Work Experience', TEXTDOMAIN); ?>
                            </div>
                        </div>
                        <div class="step-item" data-step="3">
                            <div class="step-circle">3</div>
                            <div class="step-label">
                                <?php _e('Availability & Work Conditions', TEXTDOMAIN); ?>
                            </div>
                        </div>
                        <div class="step-item" data-step="4">
                            <div class="step-circle">4</div>
                            <div class="step-label">
                                <?php _e('Confirmation', TEXTDOMAIN); ?>
                            </div>
                        </div>
                    </div>
                    <!-- STEP 1 -->
                    <div class="form-step active" data-step="1">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Full Name', TEXTDOMAIN); ?> <span
                                            class="required">*</span></label>
                                    <input type="text" class="form-control" name="apply_full_name" required
                                        value="<?php echo esc_attr($user['display_name'] ?? ''); ?>"
                                        data-label="<?php _e('Full Name', TEXTDOMAIN); ?> <span class='required'>*</span>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Phone Number', TEXTDOMAIN); ?> <span
                                            class="required">*</span></label>
                                    <input type="tel" class="form-control" name="apply_phone_number" required
                                        value="<?php echo esc_attr($user['phone'] ?? ''); ?>"
                                        data-label="<?php _e('Phone Number', TEXTDOMAIN); ?> <span class='required'>*</span>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Date of Birth', TEXTDOMAIN); ?> <span
                                            class="required">*</span></label>
                                    <input type="date" class="form-control" name="apply_date_of_birth" required
                                        data-label="<?php _e('Date of Birth', TEXTDOMAIN); ?> <span class='required'>*</span>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Gender', TEXTDOMAIN); ?> <span
                                            class="required">*</span></label>
                                    <select class="form-select" name="gender" required
                                        data-label="<?php _e('Gender', TEXTDOMAIN); ?> <span class='required'>*</span>">
                                        <option value="">Select gender</option>
                                        <option>Male</option>
                                        <option>Female</option>
                                        <option>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Current Location (City/Province)', TEXTDOMAIN); ?>
                                        <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="apply_location" required
                                        value="<?php echo esc_attr($user['address'] ?? ''); ?>"
                                        data-label="<?php _e('Current Location (City/Province)', TEXTDOMAIN); ?> <span class='required'>*</span>">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-success btn-move-step" data-type="btn-next">
                                <?php _e('Next', TEXTDOMAIN); ?>
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </button>
                        </div>
                    </div>
                    <!-- STEP 2 -->
                    <div class="form-step" data-step="2">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Do you have experience in this type of job?', TEXTDOMAIN); ?>
                                        <span class="required">*</span></label>
                                    <select class="form-select" name="apply_experience_level" required
                                        data-label="<?php _e('Do you have experience in this type of job?', TEXTDOMAIN); ?> <span class='required'>*</span>">
                                        <option value="">Select</option>
                                        <option>No experience</option>
                                        <option>Less than 1 year</option>
                                        <option>1 - 3 years</option>
                                        <option>More than 3 years</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Resume (CV)', TEXTDOMAIN); ?></label>
                                    <input type="file" class="form-control" name="apply_resume"
                                        data-label="<?php _e('Resume (CV)', TEXTDOMAIN); ?>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('Most Recent Job', TEXTDOMAIN); ?></label>
                                    <input type="text" class="form-control" name="apply_recent_job"
                                        data-label="<?php _e('Most Recent Job', TEXTDOMAIN); ?>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Do you have any license?', TEXTDOMAIN); ?></label>
                                    <input type="text" class="form-control" name="apply_license"
                                        placeholder="Licence 1, Licence 2,.."
                                        data-label="<?php _e('Do you have any license?', TEXTDOMAIN); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-danger btn-move-step me-2" data-type="btn-prev">
                                <i class="fa-solid fa-arrow-left-long"></i>
                                <?php _e('Back', TEXTDOMAIN); ?>
                            </button>
                            <button type="button" class="btn btn-success btn-move-step" data-type="btn-next">
                                <?php _e('Next', TEXTDOMAIN); ?>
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
                                        class="form-label"><?php _e('Are you physically fit for this job?', TEXTDOMAIN); ?>
                                        <span class="required">*</span></label>
                                    <select class="form-select" name="apply_physical_fitness" required
                                        data-label="<?php _e('Are you physically fit for this job?', TEXTDOMAIN); ?> <span class='required'>*</span>">
                                        <option value="">Select</option>
                                        <option>Yes</option>
                                        <option>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label class="form-label"><?php _e('When can you start working?', TEXTDOMAIN); ?>
                                        <span class="required">*</span></label>
                                    <select class="form-select" name="apply_start_date"
                                        data-label="<?php _e('When can you start working?', TEXTDOMAIN); ?> <span class='required'>*</span>"
                                        required>
                                        <option value="">Select</option>
                                        <option>Immediately</option>
                                        <option>Within 1 week</option>
                                        <option>Within 1 month</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Can you work in shifts?', TEXTDOMAIN); ?></label>
                                    <select class="form-select" name="apply_shift_work"
                                        data-label="<?php _e('Can you work in shifts?', TEXTDOMAIN); ?>">
                                        <option value="">Select</option>
                                        <option>Yes</option>
                                        <option>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label
                                        class="form-label"><?php _e('Are you willing to work overtime?', TEXTDOMAIN); ?></label>
                                    <select class="form-select" name="apply_overtime"
                                        data-label="<?php echo _e('Are you willing to work overtime?', TEXTDOMAIN); ?>">
                                        <option value="">Select</option>
                                        <option>Yes</option>
                                        <option>No</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-danger btn-move-step me-2" data-type="btn-prev">
                                    <i class="fa-solid fa-arrow-left-long"></i>
                                    <?php _e('Back', TEXTDOMAIN); ?>
                                </button>
                                <button type="button" class="btn btn-success btn-move-step" data-type="btn-next">
                                    <?php _e('Next', TEXTDOMAIN); ?>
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
                                <p>
                                    Agri Labour Australia collects and stores the information you are providing here for
                                    the purpose of finding you suitable employment and is collected in accordance with
                                    our privacy policy.
                                </p>
                                <p>
                                    By submitting this application, you warrant that all information provided by you is
                                    true and correct. You agree that providing false or misleading information is
                                    sufficient grounds for the immediate termination of your employment or the
                                    withdrawal of any offer of employment made to you.
                                </p>
                                <p>
                                    Once you submit your application it will be assessed by one of our consultants. If
                                    you are shortlisted for a role, a consultant will call you. If you are unsuccessful
                                    in your application, you will be advised by email.
                                </p>
                                <p>
                                    Successful teams keep each other informed; join the Agri Labour community for
                                    important updates on our farm projects all around Australia, share your photos,
                                    leave a review of your experience and stay informed of new jobs before they are
                                    advertised anywhere else. Join today by following the link:
                                    <a href="www.facebook.com/AgrilabourAus">www.facebook.com/AgrilabourAus</a>
                                </p>
                                <div class="form-group">
                                    <input class="form-check-input w-auto h-auto p-3 mt-1" type="checkbox"
                                        name="apply_confirm_information" required>
                                    <label class="form-check-label">
                                        I have read and accept the Terms & Conditions
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-danger btn-move-step me-2" data-type="btn-prev">
                                <i class="fa-solid fa-arrow-left-long"></i>
                                <?php _e('Back', TEXTDOMAIN); ?>
                            </button>
                            <button type="button" class="btn btn-success btn-submit">
                                <?php _e('Submit', TEXTDOMAIN); ?>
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
wp_enqueue_script('def-apply-job', DEF_SCRIPTS . '/pages/apply-job.js', array(), DEF_VERSION, true); ?>
<script>
    $(document).ready(function () {
        apply.init('<?php echo $job_detail?->employer_id ?? 0; ?>', '<?php echo $user['ID'] ?? 0; ?>', '<?php echo $job_id; ?>');
    });
</script>
<?php get_footer(); ?>