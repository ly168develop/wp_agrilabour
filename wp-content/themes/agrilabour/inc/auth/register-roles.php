<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * ================================
 * 1. REGISTER ROLE: EMPLOYER / CANDIDATE
 * ================================
 */
add_action('init', function () {

    if (!get_role('employer')) {
        add_role('employer', 'Employer', [
            'read' => true,
        ]);
    }

    if (!get_role('candidate')) {
        add_role('candidate', 'Candidate', [
            'read' => true,
        ]);
    }
});


/**
 * =================================================
 * 2. SET COOKIE WHEN VISITING REGISTER PAGE
 * Apply for: wp-login.php?action=register&type=xxx
 * =================================================
 */
add_action('login_form_register', function () {

    if (
        !empty($_GET['type']) &&
        in_array($_GET['type'], ['employer', 'candidate'], true)
    ) {
        setcookie(
            'register_type',
            sanitize_text_field($_GET['type']),
            time() + 600, // 10 minutes
            COOKIEPATH,
            COOKIE_DOMAIN
        );
    }
});


/**
 * ==========================================
 * 3. ASSIGN ROLE WHEN USER IS CREATED
 * ==========================================
 */
add_action('user_register', function ($user_id) {

    if (empty($_COOKIE['register_type'])) {
        return;
    }

    $type = sanitize_text_field($_COOKIE['register_type']);

    if (!in_array($type, ['employer', 'candidate'], true)) {
        return;
    }

    wp_update_user([
        'ID' => $user_id,
        'role' => $type,
    ]);

    // Clear cookie after use
    setcookie(
        'register_type',
        '',
        time() - 3600,
        COOKIEPATH,
        COOKIE_DOMAIN
    );
});


/**
 * ======================================
 * 4. REDIRECT AFTER LOGIN (OPTIONAL)
 * ======================================
 */
add_filter('login_redirect', function ($redirect_to, $request, $user) {

    if (!isset($user->roles) || !is_array($user->roles)) {
        return $redirect_to;
    }

    if (in_array('employer', $user->roles, true)) {
        // return site_url('/employer');
        return home_url('/');
    }

    if (in_array('candidate', $user->roles, true)) {
        // return site_url('/candidate');
        return home_url('/');
    }

    return $redirect_to;

}, 10, 3);


add_action('init', function () {
    $role = get_role('employer');
    if (!$role)
        return;
    $caps = [
        'read',
        'edit_job',
        'edit_jobs',
        'edit_published_jobs',
        'publish_jobs',
        'delete_job',
        'delete_jobs',
        'delete_published_jobs',
    ];
    foreach ($caps as $cap) {
        $role->add_cap($cap);
    }
});

add_action('init', function () {
    $role = get_role('employer');
    if ($role) {
        $role->add_cap('assign_job_terms');
    }
    $admin = get_role('administrator');
    if ($admin) {
        $admin->add_cap('manage_job_terms');
        $admin->add_cap('edit_job_terms');
        $admin->add_cap('delete_job_terms');
        $admin->add_cap('assign_job_terms');
    }
});

add_action('init', function () {
    $role = get_role('administrator');
    if (!$role) return;
    $caps = [
        'edit_job',
        'read_job',
        'delete_job',
        'edit_jobs',
        'edit_published_jobs',
        'publish_jobs',
        'read_private_jobs',
        'delete_jobs',
        'delete_published_jobs'
    ];
    foreach ($caps as $cap) {
        $role->add_cap($cap);
    }
});

add_filter('views_edit-job_cpt', function ($views) {

    if (!current_user_can('administrator')) {
        unset($views['all']);
    }

    return $views;
});

add_filter('wp_count_posts', function ($counts, $type, $perm) {

    if ($type !== CPT_PAGE['JOB']) {
        return $counts;
    }

    if (current_user_can('administrator')) {
        return $counts;
    }

    global $wpdb;

    $user_id = get_current_user_id();

    $results = $wpdb->get_results($wpdb->prepare("
        SELECT post_status, COUNT(*) AS num_posts
        FROM {$wpdb->posts}
        WHERE post_type = %s
        AND post_author = %d
        GROUP BY post_status
    ", $type, $user_id), ARRAY_A);

    $new = new stdClass();

    foreach (get_post_stati() as $status) {
        $new->$status = 0;
    }

    foreach ($results as $row) {
        $new->{$row['post_status']} = (int) $row['num_posts'];
    }

    return $new;

}, 10, 3);

add_action('pre_get_posts', function ($query) {
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->get('post_type') !== CPT_PAGE['JOB']) {
        return;
    }
    // admin thì không filter
    if (current_user_can('administrator')) {
        return;
    }
    // chỉ lấy bài của user
    $query->set('author', get_current_user_id());
});

add_action('admin_menu', function () {
    if (current_user_can('administrator'))
        return;

    $user = wp_get_current_user();

    if (!array_intersect(['employer'], $user->roles)) {
        return;
    }

    global $menu;

    $allow = [
        'edit.php?post_type=job_cpt',
        'profile.php'
    ];

    foreach ($menu as $m) {
        if (!in_array($m[2], $allow)) {
            remove_menu_page($m[2]);
        }
    }

}, 999);