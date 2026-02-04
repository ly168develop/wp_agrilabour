<?php
/**
 * Template Name: Employer
 */

if (!is_user_logged_in() || !is_page('employer')) {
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

$jobs = get_job_list(10, 1, get_current_user_id());

// create job
// if (
//     isset($_POST['create_job']) &&
//     wp_verify_nonce($_POST['create_job_nonce'], 'create_job_action')
// ) {

//     $job_id = wp_insert_post([
//         'post_type' => 'job_cpt',
//         'post_title' => sanitize_text_field($_POST['job_title']),
//         'post_content' => sanitize_textarea_field($_POST['job_description']),
//         'post_status' => 'publish',
//         'post_author' => get_current_user_id(),
//     ]);

//     if ($job_id) {

//         // ===== Job meta =====
//         update_field('job_salary', sanitize_text_field($_POST['job_salary']), $job_id);
//         update_field('job_slot', (int) $_POST['job_slot'], $job_id);
//         update_field('job_required', sanitize_textarea_field($_POST['job_required']), $job_id);
//         update_field('job_interest', sanitize_textarea_field($_POST['job_interest']), $job_id);

//         // ===== Taxonomy =====
//         if (!empty($_POST['job_category'])) {
//             wp_set_object_terms($job_id, (int) $_POST['job_category'], 'job_category');
//         }

//         if (!empty($_POST['job_type'])) {
//             wp_set_object_terms($job_id, (int) $_POST['job_type'], 'job_type');
//         }

//         if (!empty($_POST['job_location'])) {
//             wp_set_object_terms($job_id, (int) $_POST['job_location'], 'job_location');
//         }

//         wp_redirect(get_permalink());
//         exit;
//     }
// }

?>
<?php get_header(); ?>
<section class="section-wrapper recruiment">
    <div class="container">
        <div class="content-wrapper">
            <ul class="nav nav-tabs" id="jobTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active"
                            id="tab-all"
                            data-bs-toggle="tab"
                            data-bs-target="#tab-pane-all"
                            type="button"
                            role="tab">
                        Create A Job
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link"
                            id="tab-publish"
                            data-bs-toggle="tab"
                            data-bs-target="#tab-pane-publish"
                            type="button"
                            role="tab">
                        Job List
                    </button>
                </li>
            </ul>
            <div class="tab-content pt-3" id="jobTabsContent">
                <div class="tab-pane fade show active"
                    id="tab-pane-all"
                    role="tabpanel">
                    <form class="recruitment-form" method="post" action="<?= admin_url('admin-post.php') ?>">
                        <input type="hidden" name="action" value="create_job">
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
                                                        value="<?php echo esc_attr($user->data->user_email); ?>"/>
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
                            <div id="form-message" class="mt-3 d-none"></div>
                            <div class="d-flex justify-content-end">
                                <div class="form__act-wrapper">
                                    <a href="" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary btn-submit-job">
                                        <span class="btn-text">Publish Job</span>
                                        <span class="spinner-border spinner-border-sm d-none"
                                            role="status"
                                            aria-hidden="true"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="tab-pane fade"
                    id="tab-pane-publish"
                    role="tabpanel">
                    <div class="table-responsive form-wrapper">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Job</th>
                                    <th style="width: 160px;">Publish date</th>
                                    <th style="width: 120px;">Picture</th>
                                    <th style="width: 240px;" class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jobs->data)) : ?>
                                    <?php foreach ($jobs->data as $index => $job) : ?>
                                        <tr>
                                            <td>
                                                <?= (($jobs->pagination->current_page - 1) * $jobs->pagination->per_page) + $index + 1 ?>
                                            </td>

                                            <td>
                                                <div class="fw-semibold">
                                                    <?= esc_html($job['post_title']) ?>
                                                </div>
                                                <div class="text-muted small">
                                                    <?= esc_html($job['short_description']) ?>
                                                </div>
                                            </td>

                                            <td>
                                                <?= esc_html($job['post_date']) ?>
                                            </td>

                                            <td>
                                                <img 
                                                    src="<?= esc_url($job['image_url']) ?>" 
                                                    alt="" 
                                                    class="img-fluid rounded"
                                                    style="max-width: 80px;"
                                                >
                                            </td>

                                            <td class="text-center">
                                                <a href="<?= esc_url($job['url']) ?>" 
                                                class="btn btn-sm btn-outline-primary">
                                                    Xem
                                                </a>

                                                <a href="?action=edit&job_id=<?= $job['id'] ?>" 
                                                class="btn btn-sm btn-outline-warning">
                                                    Sửa
                                                </a>

                                                <button 
                                                    class="btn btn-sm btn-outline-danger js-delete-job"
                                                    data-id="<?= $job['id'] ?>">
                                                    Xóa
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            Không có job nào
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>