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
        return site_url('/employer');
    }

    if (in_array('candidate', $user->roles, true)) {
        return site_url('/candidate');
    }

    return $redirect_to;

}, 10, 3);
