<?php
/**
 * Template Name: Employer List Application
 */
require_page_access('list-application', ['employer', 'administrator']);

if (!is_user_logged_in() || !is_page('list-application')) {
    wp_redirect(home_url('/'));
    return;
}

$jobs = get_job_list_current_user(10, 1, get_current_user_id());

$employer_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer.php');
$edit_job_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer-edit-job.php', true, $employer_page?->ID ?? 0);



$data = get_employer_applications(get_current_user_id());
echo "<pre>";
print_r($data);
echo "</pre>";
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
                            <h3><?php _e('List Jobs', TEXTDOMAIN); ?></h3>
                        </div>
                        <div class="account-tab-body">
                            <div class="container-fluid">
                                <div class="table-responsive form-wrapper">
                                    <table class="table table-bordered table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 60px;" class="text-center">#</th>
                                                <th>Job</th>
                                                <th style="width: 120px;">Time work</th>
                                                <th style="width: 120px;">Start date</th>
                                                <th style="width: 120px;">End date</th>
                                                <th style="width: 70px;">Status</th>
                                                <th style="width: 190px;" class="text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($jobs->data)): ?>
                                                <?php foreach ($jobs->data as $index => $job): ?>
                                                    <tr>
                                                        <td class="text-center">
                                                            <?= (($jobs->pagination->current_page - 1) * $jobs->pagination->per_page) + $index + 1 ?>
                                                        </td>
                                                        <td>
                                                            <div class="fw-semibold">
                                                                <?= esc_html($job['post_title']) ?>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <?= esc_html($job['job_start_date']) ?>
                                                        </td>
                                                        <td>
                                                            <?= esc_html($job['application_start_date']) ?>
                                                        </td>
                                                        <td>
                                                            <?= esc_html($job['application_end_date']) ?>
                                                        </td>
                                                        <td>
                                                            <?= esc_html($job['job_status']) ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?= esc_url($job['url']) ?>" class="btn btn-success px-4 py-3">
                                                                <i class="fa-regular fa-eye"></i>
                                                            </a>
                                                            <a href="<?php echo esc_url($edit_job_page?->url); ?>?action=edit&job_id=<?= $job['id'] ?>"
                                                                class="btn px-4 py-3">
                                                                <i class="fa-solid fa-marker"></i>
                                                            </a>
                                                            <button class="btn btn-danger px-4 py-3 btn_delete_job"
                                                                data-id="<?= $job['id'] ?>"
                                                                data-nonce="<?php echo esc_attr(wp_create_nonce('delete_job_action')); ?>">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">
                                                        <?php _e('No data...', TEXTDOMAIN); ?>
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
            </div>
        </main>
    </div>
</section>
<?php
wp_enqueue_script('def-js-employer', DEF_SCRIPTS . '/pages/employer.js', array(), DEF_VERSION, true); ?>
<?php get_footer(); ?>