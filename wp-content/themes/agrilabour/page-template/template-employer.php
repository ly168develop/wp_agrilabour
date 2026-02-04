<?php
/**
 * Template Name: Employer
 */

if (!is_user_logged_in()) {
    return;
}

if (!is_page('employer')) {
    return;
}

$user = wp_get_current_user();

if (!in_array('employer', $user->roles, true)) {
    wp_redirect(home_url('/candidate'));
    exit;
}


// 1️⃣ Check employer đã có company chưa
$company = get_posts([
    'post_type' => 'company_cpt',
    'author' => get_current_user_id(),
    'posts_per_page' => 1,
    'post_status' => 'any',
]);

$has_company = !empty($company);

$args = [
    'post_type' => 'job_cpt',
    'post_status' => ['publish', 'pending', 'draft'],
    'author' => get_current_user_id(),
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'DESC',
];

$jobs = new WP_Query($args);
echo "<pre>";
print_r($jobs);
echo "</pre>";

// create job
if (
    isset($_POST['create_job']) &&
    wp_verify_nonce($_POST['create_job_nonce'], 'create_job_action')
) {

    $job_id = wp_insert_post([
        'post_type' => 'job_cpt',
        'post_title' => sanitize_text_field($_POST['job_title']),
        'post_content' => sanitize_textarea_field($_POST['job_description']),
        'post_status' => 'publish',
        'post_author' => get_current_user_id(),
    ]);

    if ($job_id) {

        // ===== Job meta =====
        update_field('job_salary', sanitize_text_field($_POST['job_salary']), $job_id);
        update_field('job_slot', (int) $_POST['job_slot'], $job_id);
        update_field('job_required', sanitize_textarea_field($_POST['job_required']), $job_id);
        update_field('job_interest', sanitize_textarea_field($_POST['job_interest']), $job_id);

        // ===== Taxonomy =====
        if (!empty($_POST['job_category'])) {
            wp_set_object_terms($job_id, (int) $_POST['job_category'], 'job_category');
        }

        if (!empty($_POST['job_type'])) {
            wp_set_object_terms($job_id, (int) $_POST['job_type'], 'job_type');
        }

        if (!empty($_POST['job_location'])) {
            wp_set_object_terms($job_id, (int) $_POST['job_location'], 'job_location');
        }

        wp_redirect(get_permalink($job_id));
        exit;
    }
}

?>
<?php get_header(); ?>
<section class="section-wrapper recruiment">
    <div class="container">
        <form class="recruitment-form" method="post">
            <?php wp_nonce_field('create_job_action', 'create_job_nonce'); ?>
            <div class="form-wrapper">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="tabbox__wrapper">
                            <div class="tabbox__title line-1">
                                Information
                            </div>
                            <div class="tabbox__content">
                                <div class="form-group">
                                    <label for="">Title Job</label>
                                    <input type="text" class="form-control" name="job_title" />
                                </div>
                                <div class="form-group">
                                    <label for="">Salary</label>
                                    <input type="number" class="form-control" name="job_salary" />
                                </div>
                                <div class="form-group">
                                    <label for="">Total Slot</label>
                                    <input type="number" class="form-control" name="job_slot" />
                                </div>
                                <div class="form-group">
                                    <label for="">Category</label>
                                    <?php
                                    wp_dropdown_categories([
                                        'taxonomy' => 'job_category',
                                        'name' => 'job_category',
                                        'hide_empty' => false,
                                    ]);
                                    ?>
                                </div>
                                <div class="form-group">
                                    <label for="">Job Type</label>
                                    <?php
                                    wp_dropdown_categories([
                                        'taxonomy' => 'job_type',
                                        'name' => 'job_type',
                                        'hide_empty' => false,
                                    ]);
                                    ?>
                                </div>
                                <div class="form-group">
                                    <label for="">Location</label>
                                    <?php
                                    wp_dropdown_categories([
                                        'taxonomy' => 'job_location',
                                        'name' => 'job_location',
                                        'hide_empty' => false,
                                    ]);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="tabbox mt-5 mb-5">
                            <div class="tabbox__wrapper">
                                <div class="tabbox__title line-1">
                                    Contact
                                </div>
                                <div class="tabbox__content">
                                    <div class="form-group">
                                        <label for="">Company</label>
                                        <input type="text" class="form-control" name="employeer_company"
                                            value="<?php echo esc_attr($company[0]?->post_title); ?>" />
                                    </div>
                                    <div class="form-group">
                                        <label for="">Name</label>
                                        <input type="text" class="form-control" name="employeer_name"
                                            value="<?php echo esc_attr($user->data->display_name); ?>" />
                                    </div>
                                    <div class="form-group">
                                        <label for="">Phone</label>
                                        <input type="text" class="form-control" name="employeer_phone"
                                            value="<?php echo esc_attr($user?->description); ?>" />
                                    </div>
                                    <div class="form-group">
                                        <label for="">Email</label>
                                        <input type="text" class="form-control" name="employeer_email"
                                            value="<?php echo esc_attr($user->data->user_email); ?>" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-12">
                        <div class="tabbox__wrapper">
                            <div class="tabbox__title line-1">
                                Detail
                            </div>
                            <div class="tabbox__content">
                                <div class="form-group">
                                    <label for="">Description</label>
                                    <textarea name="job_description" rows="10"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="">Required</label>
                                    <textarea name="job_required" rows="10"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="">Interest</label>
                                    <textarea name="job_interest" rows="10"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="form__act">
                <div class="d-flex justify-content-end">
                    <div class="form__act-wrapper">
                        <a href="" class="btn btn-thirt">Cancel</a>
                        <input type="submit" class="btn" name="create_job" value="Publish Job">
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<?php get_footer(); ?>