<?php
if (!defined('ABSPATH'))
    exit;
/**
 * ===============================
 * MENU
 * ===============================
 */
add_action('admin_menu', function () {
    if (!is_user_employer()) {
        return;
    }

    add_menu_page(
        'Applicants',
        'Applicants',
        'read',
        'employer-applicants',
        'employer_applicants_page',
        'dashicons-list-view',
        11
    );
});

// Hook Update
add_action('admin_post_update_apply_status', 'employer_update_status_apply_job');
// Hook Delete
add_action('admin_post_delete_apply_job_employer', 'employer_delete_apply_job');

function employer_applicants_page()
{
    $user_id = get_current_user_id();
    $application_id = 0;
    $is_detail = false;

    if ((!empty($_GET['view']) && $_GET['view'] === 'detail' && !empty($_GET['id']))) {
        $application_id = intval($_GET['id']);
        $is_detail = true;
    }

    show_message_action();

    $data = get_applications($user_id, 'employer', $application_id);

    if ($is_detail) {
        employer_applicant_detail($data);
    } else {
        employer_render_applicants_list($data);
    }
}
function employer_render_applicants_list($data)
{
    ?>
    <h1>List of Applicants</h1>
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 30px;">#</th>
                <th>Job Title</th>
                <th style="width: 80px;">Status</th>
                <th style="width: 220px;">Candidate</th>
                <th style="width: 120px;">Email</th>
                <th style="width: 120px;">Date Applied</th>
                <th style="width: 160px;"></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($data) && is_array($data)) {
                foreach ($data as $key => $item) {
                    $detail_url = admin_url(
                        'admin.php?page=employer-applicants&view=detail&id=' . $item->id
                    );
                    $delete_url = wp_nonce_url(
                        admin_url('admin-post.php?action=delete_apply_job_employer&id=' . $item->id),
                        'delete_apply_job_' . $item->id
                    );
                    ?>
                    <tr>
                        <td>
                            <?php echo esc_html($key + 1); ?>
                        </td>
                        <td>
                            <?php echo esc_html($item->job_title); ?>
                        </td>
                        <td>
                            <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                                <input type="hidden" name="action" value="update_apply_status">
                                <input type="hidden" name="id" value="<?php echo esc_attr($item->id); ?>">
                                <?php wp_nonce_field('update_apply_status_' . $item->id); ?>
                                <select name="status" onchange="this.form.submit()">
                                    <?php
                                    foreach (APP_STATUS as $status) {
                                        echo '<option value="' . esc_attr($status) . '" ' .
                                            selected($item->status, $status, false) .
                                            '>' . esc_html(ucfirst($status)) . '</option>';
                                    }
                                    ?>
                                </select>
                            </form>
                        </td>
                        <td>
                            <?php echo esc_html($item->candidate_name); ?>
                        </td>
                        <td>
                            <?php echo esc_html($item->candidate_email); ?>
                        </td>
                        <td>
                            <?php echo esc_html(format_date($item->created_at, 'm/d/Y')); ?>
                        </td>
                        <td>
                            <a href="<?php echo esc_url($detail_url); ?>" class="btn">
                                View
                            </a>
                            <a href="<?php echo esc_url($delete_url); ?>" class="btn btn-danger">
                                Delete
                            </a>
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
    <?php
}
function employer_applicant_detail($data)
{
    if (!empty($data)) {
        $delete_url = wp_nonce_url(
            admin_url('admin-post.php?action=delete_apply_job_employer&id=' . $data[0]->id),
            'delete_apply_job_' . $data[0]->id
        );
        $cv_file_url = ($data[0]->cv_file_url !== '') ? $data[0]->cv_file_url : ($data[0]->cv_file_default['link'] ?? '');
        ?>
        <h1><?php echo $data[0]->job_title; ?></h1>
        <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
            <div class="admin-content">
                <input type="hidden" name="action" value="update_apply_status">
                <input type="hidden" name="id" value="<?php echo esc_attr($data[0]->id); ?>">
                <input type="hidden" name="is_detail" value="1">
                <?php wp_nonce_field('update_apply_status_' . $data[0]->id); ?>
                <div class="wrapper">
                    <div class="inner">
                        <div class="item">
                            <label for="">CV File</label>
                            <div class="item-value">
                                <?php
                                if ($cv_file_url) { ?>
                                    <a href="<?php echo esc_html($cv_file_url); ?>" target="_blank">
                                        <?php _e('CV File', 'damigoo-team'); ?>
                                    </a>
                                    <?php
                                } ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Status</label>
                            <div class="item-value">
                                <select name="status">
                                    <?php
                                    foreach (APP_STATUS as $status) {
                                        echo '<option value="' . esc_attr($status) . '" ' .
                                            selected($data[0]->status, $status, false) .
                                            '>' . esc_html(ucfirst($status)) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Candidate</label>
                            <div class="item-value">
                                <?php echo esc_html($data[0]->candidate_name); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Phone Number</label>
                            <div class="item-value">
                                <?php echo esc_html(format_phone($data[0]->candidate_phone)); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Email</label>
                            <div class="item-value">
                                <?php echo esc_html($data[0]->candidate_email); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Current Location (City/Province)</label>
                            <div class="item-value">
                                <?php echo esc_html($data[0]->candidate_address); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Do you have experience in this type of job?</label>
                            <div class="item-value">
                                <?php echo esc_html($data[0]->experience); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Most Recent Job</label>
                            <div class="item-value">
                                <?php echo esc_html($data[0]->most_recent_job); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Do you have any license?</label>
                            <div class="item-value">
                                <?php echo esc_html($data[0]->has_license); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Are you physically fit for this job?</label>
                            <div class="item-value">
                                <?php echo esc_html($data[0]->physically_fit ? 'Yes' : 'No'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Can you work in shifts?</label>
                            <div class="item-value">
                                <?php echo esc_html($data[0]->can_work_shifts ? 'Yes' : 'No'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Are you willing to work overtime?</label>
                            <div class="item-value">
                                <?php echo esc_html($data[0]->willing_overtime ? 'Yes' : 'No'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Applied Date</label>
                            <div class="item-value">
                                <?php echo esc_html(format_date($data[0]->created_at, 'm/d/Y')); ?>
                            </div>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="item">
                            <label for="">Updated Date</label>
                            <div class="item-value">
                                <?php echo esc_html(format_date($data[0]->updated_at == '' ? $data[0]->created_at : $data[0]->updated_at, 'm/d/Y')); ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <a href="<?php echo admin_url('admin.php?page=employer-applicants'); ?>" class="btn btn-back">
                ← Back
            </a>
            <a href="<?php echo esc_url($delete_url); ?>" class="btn btn-danger">
                Delete
            </a>
            <button class="btn btn-success" type="submit">
                Update
            </button>
        </form>
        <?php
    } else { ?>
        <h1>Application not found</h1>
        <a href="<?php echo admin_url('admin.php?page=employer-applicants'); ?>" class="btn btn-back">
            ← Back
        </a>
        <?php
    } ?>
<?php
}
function employer_update_status_apply_job()
{
    if (!is_user_employer()) {
        wp_die('Permission denied');
    }

    if (
        empty($_POST['id']) ||
        empty($_POST['status']) ||
        empty($_POST['_wpnonce'])
    ) {
        wp_die('Invalid request');
    }

    $id = intval($_POST['id']);
    $status = sanitize_text_field($_POST['status']);
    $is_detail = intval($_POST['is_detail']);
    $user_id = get_current_user_id();

    if (!in_array($status, APP_STATUS, true)) {
        wp_die('Invalid status');
    }

    if (!wp_verify_nonce($_POST['_wpnonce'], 'update_apply_status_' . $id)) {
        wp_die('Nonce invalid');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'apply_jobs';
    $updated = $wpdb->update(
        $table,
        ['status' => $status],
        [
            'id' => $id,
            'employer_id' => $user_id
        ],
        ['%s'],
        ['%d', '%d']
    );

    $args = [
        'page' => 'employer-applicants',
        'update' => $updated !== false ? 'success' : 'fail'
    ];
    if ($is_detail) {
        $args['view'] = 'detail';
        $args['id'] = $id;
    }
    $redirect_url = add_query_arg($args, admin_url('admin.php'));
    wp_redirect($redirect_url);
    exit;
}
function employer_delete_apply_job()
{
    if (!is_user_employer()) {
        wp_die('Permission denied');
    }

    if (empty($_GET['id']) || empty($_GET['_wpnonce'])) {
        wp_die('Invalid request');
    }

    $id = intval($_GET['id']);

    if (!wp_verify_nonce($_GET['_wpnonce'], 'delete_apply_job_' . $id)) {
        wp_die('Nonce invalid');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'apply_jobs';

    $deleted = $wpdb->delete(
        $table,
        [
            'id' => $id,
            'employer_id' => get_current_user_id()
        ],
        ['%d', '%d']
    );

    $args = [
        'page' => 'employer-applicants',
        'delete' => $deleted !== false ? 'success' : 'fail'
    ];
    $redirect_url = add_query_arg($args, admin_url('admin.php'));
    wp_redirect($redirect_url);
    exit;
}