<?php

/**
 * Template Name: Candidate Profile
 */
require_page_access('profile', ['candidate']);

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
                                    <form id="form_update_infor_user" method="post" enctype="multipart/form-data"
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
                                                    <label for=""><?php _e('Date of Birth', 'damigoo-team'); ?></label>
                                                    <input type="date" class="form-control" name="user_birth"
                                                        value="<?php echo esc_attr(format_date($user['birth'] ?? '', 'Y-m-d')); ?>" />
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <div class="form-group">
                                                    <label for=""><?php _e('Gender', 'damigoo-team'); ?></label>
                                                    <select class="form-select" name="user_gender">
                                                        <option value="">Select gender</option>
                                                        <option value="male" <?= $user['gender'] == 'male' ? 'selected' : '' ?>>Male</option>
                                                        <option value="female" <?= $user['gender'] == 'female' ? 'selected' : '' ?>>Female</option>
                                                        <option value="other" <?= $user['gender'] == 'other' ? 'selected' : '' ?>>Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <?php
                                                $cv_file = get_custom_field_by_post_id('cv_file', 'user_' . get_current_user_id());
                                                $has_file = $cv_file != '' ? true : false;
                                                ?>
                                                <div class="form-group">
                                                    <label for=""><?php _e('CV File', 'damigoo-team'); ?></label>
                                                    <div class="cv-upload mb-4 <?php echo $has_file ? 'has-file' : ''; ?>">
                                                        <input type="file" id="cv_file" name="user_cv_file" accept=".pdf,.doc,.docx" hidden>
                                                        <div class="cv-upload__inner" id="cvUploadTrigger">
                                                            <div class="cv-upload__icon">📄</div>
                                                            <div class="cv-upload__content">
                                                                <strong>Upload your CV</strong>
                                                                <span>PDF, DOC, DOCX (max 5MB)</span>
                                                            </div>
                                                            <button type="button" class="cv-upload__button">
                                                                Choose File
                                                            </button>
                                                        </div>
                                                        <div class="cv-upload__preview">
                                                            <div class="cv-upload__file">
                                                                <span class="cv-upload__name">
                                                                    <?php echo esc_html($cv_file['filename'] ?? ''); ?>
                                                                </span>
                                                                <span class="cv-upload__size">
                                                                    <?php
                                                                    if (!empty($cv_file['filesize'])) {
                                                                        echo size_format($cv_file['filesize']);
                                                                    }
                                                                    ?>
                                                                </span>
                                                            </div>
                                                            <div class="cv-upload__actions">
                                                                <?php if (!empty($cv_file['url'])): ?>
                                                                    <a href="<?php echo esc_url($cv_file['url']); ?>"
                                                                        class="btn btn-info p-3 cv-upload__view">
                                                                        <i class="fa-regular fa-eye"></i>
                                                                    </a>
                                                                <?php endif; ?>
                                                                <button type="button" class="btn btn-success p-3 cv-upload__change">
                                                                    <i class="fa-solid fa-marker"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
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
<script>
    $(function() {
        const $wrap = $('.cv-upload');

        $('#cvUploadTrigger, .cv-upload__change').on('click', function() {
            $('#cv_file').click();
        });

        $('#cv_file').on('change', function() {
            let file = this.files[0];
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                alert('File must be less than 5MB');
                $(this).val('');
                return;
            }
            let size = (file.size / 1024 / 1024).toFixed(2) + ' MB';
            $('.cv-upload__name').text(file.name);
            $('.cv-upload__size').text(size);
            $wrap.addClass('has-file');
        });
    });
</script>

<?php get_footer(); ?>