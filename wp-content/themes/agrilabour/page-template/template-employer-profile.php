<?php

/**
 * Template Name: Employer Profile
 */
require_page_access('profile', ['employer', 'administrator']);

$user = get_current_user_information();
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
                            <h3><?php _e('Profile', 'damigoo-team'); ?></h3>
                        </div>
                        <div class="account-tab-body">
                            <div class="container-fluid">
                                <div class="form-wrapper">
                                    <form id="form_update_infor_user" method="post"
                                        action="<?php echo admin_url('admin-post.php'); ?>">
                                        <input type="hidden" name="user_id"
                                            value="<?php echo get_current_user_id(); ?>">
                                        <input type="hidden" name="action" value="update_infor_user">
                                        <?php wp_nonce_field('update_infor_user_action', 'update_infor_user_nonce'); ?>
                                        <div class="row">
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label for=""><?php _e('Name', 'damigoo-team'); ?></label>
                                                    <input type="text" class="form-control" name="user_display_name"
                                                        value="<?php echo esc_attr($user['display_name'] ?? ''); ?>" />
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label for=""><?php _e('Phone', 'damigoo-team'); ?></label>
                                                    <input type="text" class="form-control" name="user_phone_number"
                                                        value="<?php echo esc_attr($user['phone'] ?? ''); ?>" />
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label for=""><?php _e('Email', 'damigoo-team'); ?></label>
                                                    <p class="form-input">
                                                        <?php echo esc_html($user['email'] ?? ''); ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label for=""><?php _e('Company', 'damigoo-team'); ?></label>
                                                    <input type="hidden" name="employeer_company_id"
                                                        value="<?php echo esc_attr($user['company']?->id ?? 0); ?>" />
                                                    <input type="text" class="form-control" name="employeer_company"
                                                        value="<?php echo esc_attr($user['company']?->title ?? ''); ?>" />
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label for=""><?php _e('Company URL', 'damigoo-team'); ?></label>
                                                    <input type="text" class="form-control" name="employeer_company_url"
                                                        value="<?php echo esc_attr($user['company']?->url ?? ''); ?>" />
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label for=""><?php _e('Company description', 'damigoo-team'); ?></label>
                                                    <input type="text" class="form-control" name="employeer_company_description"
                                                        value="<?php echo esc_attr($user['company']?->content ?? ''); ?>" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for=""><?php _e('Address', 'damigoo-team'); ?></label>
                                            <input type="text" class="form-control" name="user_address"
                                                value="<?php echo esc_attr($user['address'] ?? ''); ?>" />
                                        </div>
                                        <div class="form-group">
                                            <label for=""><?php _e('Biographical', 'damigoo-team'); ?></label>
                                            <textarea name="user_description" class="ckeditor"><?php echo $user['description'] ?? ''; ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                                Update
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>
<?php get_footer(); ?>