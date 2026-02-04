<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Company Owner meta box
 */
add_action('add_meta_boxes', function () {

    // Only admin can see this box
    if (!current_user_can('administrator')) {
        return;
    }

    add_meta_box(
        'company_owner_box',
        'Company Owner',
        'render_company_owner_meta_box',
        CPT_PAGE['COMPANY'],
        'side',
        'high'
    );
});

/**
 * Render Company Owner meta box content
 */
function render_company_owner_meta_box($post)
{
    $owner_id = $post->post_author;
    $user = get_userdata($owner_id);

    if (!$user) {
        echo '<p>No owner found.</p>';
        return;
    }
    ?>
    <div class="company-owner-meta">
        <p>
            <strong>Name:</strong>
            <?php echo esc_html($user->display_name); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo esc_html($user->user_email); ?>
        </p>

        <p>
            <strong>Role:</strong>
            <?php echo esc_html(implode(', ', $user->roles)); ?>
        </p>

        <p>
            <a href="<?php echo esc_url(
                admin_url('user-edit.php?user_id=' . $user->ID)
            ); ?>" target="_blank">
                View User Profile
            </a>
        </p>
    </div>
    <?php
}
