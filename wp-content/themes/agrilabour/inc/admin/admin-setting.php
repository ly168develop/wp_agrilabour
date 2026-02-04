<?php
// Ngăn truy cập trực tiếp
if (!defined('ABSPATH'))
    exit;

$admin_settings_options = get_option('admin_settings');

// ===========================================
// 1. Khởi tạo menu & group settings
// ===========================================
add_action('admin_menu', 'add_admin_settings_menu');
add_action('admin_init', 'admin_settings_init');

function add_admin_settings_menu()
{
    add_menu_page(
        'Cấu hình website',          // Tiêu đề trang
        'Cấu hình website',          // Tên menu
        'manage_options',            // Quyền truy cập
        'admin_settings',            // Slug
        'admin_settings_page',       // Callback
        'dashicons-admin-generic',   // Icon
        80                           // Vị trí
    );
}

function admin_settings_init()
{
    register_setting('admin_settings_group', 'admin_settings');

    // ['Key', 'Label', 'Type', 'Default Value', 'Description']
    add_settings_section('admin_settings_section', 'Cấu hình chung', '', 'admin_settings');
    $fields = [
        ['setting_global_color', 'Màu chủ đạo', 'color', '#DC692C', ''],
        ['setting_extra_color', 'Màu phụ', 'color', '#263835', ''],
        ['setting_heading_color', 'Màu tiêu đề', 'color', '#111111', ''],
        ['setting_text_color', 'Màu văn bản', 'color', '#424242', ''],
    ];
    foreach ($fields as $f) {
        add_settings_field($f[0], $f[1], 'cb_field_generic', 'admin_settings', 'admin_settings_section',
            ['id' => $f[0], 'type' => $f[2], 'default' => $f[3] ?? '', 'description' => $f[4] ?? '']
        );
    }
    // VNPAY
    add_settings_section('admin_settings_section_vnpay', 'Cấu hình thanh toán VNPay', '', 'admin_settings');
    $vnpay_fields = [
        ['setting_vnpay_tmncode', 'VNPAY_TMNCODE', 'text', '', ''],
        ['setting_vnpay_hashsecret', 'VNPAY_HASHSECRET', 'text', '', ''],
        ['setting_vnpay_url', 'VNPAY_URL', 'text', '', 'URL chuyển đến VNPAY để thanh toán'],
        ['setting_vnpay_returnurl', 'VNPAY_RETURNURL', 'text', '', 'URL chuyển về website sau khi thanh toán'],
        ['setting_vnpay_bankcode', 'VNPAY_BANKCODE', 'text', '', 'Ngân hàng (NCB,...), Tín dụng (VISA,...)'],
    ];
    foreach ($vnpay_fields as $f) {
        add_settings_field($f[0], $f[1], 'cb_field_generic', 'admin_settings', 'admin_settings_section_vnpay',
            ['id' => $f[0], 'type' => $f[2], 'default' => $f[3] ?? '', 'description' => $f[4] ?? '']
        );
    }
    // Send Mail
    add_settings_section('admin_settings_section_sendmail', 'Cấu hình gửi mail', '', 'admin_settings');
    $mail_fields = [
        ['setting_sendmail_to_our', 'Chúng ta nhận được mail', 'toggle', '', 'Khi khách hàng đăng ký dịch vụ, chúng ta sẽ nhận được mail đăng ký'],
        ['setting_sendmail_to_client', 'Khách hàng nhận được mail', 'toggle', '', 'Khi khách hàng đăng ký dịch vụ, khách hàng sẽ nhận được mail xác nhận thành công'],
    ];
    foreach ($mail_fields as $f) {
        add_settings_field($f[0], $f[1], 'cb_field_generic', 'admin_settings', 'admin_settings_section_sendmail',
            ['id' => $f[0], 'type' => $f[2], 'default' => $f[3] ?? '', 'description' => $f[4] ?? '']
        );
    }
    // SEO
    add_settings_section('admin_settings_section_seo', 'Cấu hình SEO', '', 'admin_settings');
    $seo_fields = [
        ['setting_seo_title', 'Tiêu đề', 'text', '', ''],
        ['setting_seo_description', 'Mô tả', 'textarea', '', ''],
        ['setting_seo_image', 'Hình ảnh mặc định trang chủ', 'image', '', 'Kích thước tiêu chuẩn 1200×630 (bắt buộc)'],
        ['setting_seo_image_post', 'Hình ảnh mặc định bài viết', 'image', '', 'Kích thước tiêu chuẩn 1200×630 (bắt buộc)'],
        ['setting_seo_keyword', 'Từ khóa', 'textarea', '', ''],
        ['setting_seo_tracking', 'Google Analytics <br> & Facebook Pixel', 'textarea', '', ''],
    ];
    foreach ($seo_fields as $f) {
        add_settings_field($f[0], $f[1], 'cb_field_generic', 'admin_settings', 'admin_settings_section_seo',
            ['id' => $f[0], 'type' => $f[2], 'default' => $f[3] ?? '', 'description' => $f[4] ?? '']
        );
    }
}

// ===========================================
// 2. Callback tổng quát cho mọi field
// ===========================================
function cb_field_generic($args)
{
    global $admin_settings_options;

    $id = $args['id'];
    $type = $args['type'] ?? 'text';
    $default = $args['default'] ?? '';
    $description = $args['description'] ?? '';
    $setting_val = $admin_settings_options[$id] ?? $default;

    switch ($type) {
        case 'image':
            render_img_html("admin_settings[$id]", $setting_val, $description);
            break;

        case 'color':
            render_color_html("admin_settings[$id]", $setting_val, $default, $description);
            break;

        case 'toggle':
            render_toggle_html("admin_settings[$id]", $setting_val, $description);
            break;

        case 'textarea':
            render_textarea_html("admin_settings[$id]", $setting_val, $description);
            break;

        case 'editor':
            render_editor_html("admin_settings[$id]", $setting_val, $description);
            break;

        default:
            render_input_html("admin_settings[$id]", $setting_val, $description);
    }
}

// ===========================================
// 3. Giao diện trang admin
// ===========================================
function admin_settings_page()
{
    ?>
    <div class="wrap admin-settings">
        <form method="post" action="options.php">
            <?php settings_fields('admin_settings_group'); ?>
            <div class="wrappers">
                <div class="wrapper-item">
                    <div>
                        <h2>Cấu hình chung</h2>
                        <table class="form-table">
                            <?php do_settings_fields('admin_settings', 'admin_settings_section'); ?>
                        </table>
                    </div>
                </div>

                <div class="wrapper-item">
                    <div>
                        <h2>Cấu hình SEO</h2>
                        <table class="form-table">
                            <?php do_settings_fields('admin_settings', 'admin_settings_section_seo'); ?>
                        </table>
                    </div>
                </div>
            </div>
            <?php submit_button('Lưu thay đổi'); ?>
        </form>
    </div>
    <?php
}

// ===========================================
// 4. Hàm render cho các loại field
// ===========================================
function render_input_html($name, $value, $description)
{
    ?>
    <div class="setting-wrapper">
        <input type="text" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>">
        <?php if ($description !== ''): ?>
            <p class="description"><?php echo esc_html($description); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

function render_textarea_html($name, $value, $description)
{
    ?>
    <div class="setting-wrapper">
        <textarea name="<?php echo esc_attr($name); ?>" rows="4"><?php echo esc_textarea($value); ?></textarea>
        <?php if ($description !== ''): ?>
            <p class="description"><?php echo esc_html($description); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

function render_editor_html($name, $value, $description)
{
    wp_editor($value, sanitize_key($name), [
        'textarea_name' => $name,
        'media_buttons' => false,
        'textarea_rows' => 5,
    ]);
}

function render_color_html($name, $value, $default, $description)
{
    ?>
    <div class="setting-wrapper">
        <input type="text" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>"
            class="select-color-field" data-default-color="<?php echo esc_attr($default); ?>">
        <?php if ($description !== ''): ?>
            <p class="description"><?php echo esc_html($description); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

function render_img_html($name, $value, $description)
{
    $has_img = !empty($value);
    ?>
    <div class="setting-wrapper img-upload-wrapper">
        <input type="hidden" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>">
        <div class="img-preview">
            <?php if ($has_img): ?>
                <img src="<?php echo esc_url($value); ?>">
            <?php else: ?>
                <div class="img-placeholder">
                    <span>+ Chọn ảnh</span>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($has_img): ?>
            <button type="button" class="button remove-image-button">Xóa ảnh</button>
        <?php else: ?>
            <button type="button" class="button remove-image-button" style="display:none;">Xóa ảnh</button>
        <?php endif; ?>
        <?php if ($description !== ''): ?>
            <p class="description"><?php echo esc_html($description); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

function render_toggle_html($name, $value, $description)
{
    $checked = !empty($value) ? 'checked' : '';
    ?>
    <div class="setting-wrapper">
        <label class="switch">
            <input type="checkbox" name="<?php echo esc_attr($name); ?>" value="1" <?php echo $checked; ?>>
            <span class="slider"></span>
        </label>
        <?php if ($description !== ''): ?>
            <p class="description"><?php echo esc_html($description); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

// ===========================================
// 5. JS + CSS cho ColorPicker & Media Upload
// ===========================================
add_action('admin_enqueue_scripts', 'admin_settings_media_scripts');
function admin_settings_media_scripts($hook)
{
    if ($hook === 'toplevel_page_admin_settings') {
        wp_enqueue_media();
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');

        // Color Picker
        wp_add_inline_script('wp-color-picker', "
            jQuery(document).ready(function($){
                // --- colorPicker ---
                $('.select-color-field').each(function(){
                    var el = $(this);
                    var color = el.val() || el.data('default-color') || '#ffffff';
                    el.wpColorPicker({
                        defaultColor: color,
                        change: function(event, ui){
                            el.val(ui.color.toString());
                            el.parent().parent().parent().find('.wp-color-result').css('border-color', ui.color.toString());
                        },
                        clear: function(){
                            el.val('');
                        }
                    });

                    el.parent().parent().parent().find('.wp-color-result').css('border-color', color);
                });

                // --- Image Upload ---
                var frame;
                $(document).on('click', '.img-preview', function(e){
                    e.preventDefault();
                    var container = $(this).closest('.img-upload-wrapper');
                    var input = container.find('input[type=hidden]');
                    var preview = container.find('.img-preview');
                    var removeBtn = container.find('.remove-image-button');
                    if (frame) frame.close();

                    frame = wp.media({
                        title: 'Chọn ảnh',
                        button: { text: 'Sử dụng ảnh này' },
                        multiple: false
                    });

                    frame.on('select', function(){
                        var attachment = frame.state().get('selection').first().toJSON();
                        input.val(attachment.url);

                        preview.html('<img src=\"' + attachment.url + '\">');
                        removeBtn.show();
                    });

                    frame.open();
                });

                // --- Clear / Remove Image ---
                $(document).on('click', '.remove-image-button', function(e){
                    e.preventDefault();
                    var container = $(this).closest('.img-upload-wrapper');
                    var input = container.find('input[type=hidden]');
                    var preview = container.find('.img-preview');
                    var removeBtn = $(this);

                    input.val('');
                    preview.html('<div class=\"img-placeholder\"><span>+ Chọn ảnh</span></div>');
                    removeBtn.hide();
                });
            });
        ");
    }
}

if (!function_exists('get_admin_setting_options')) {
    function get_admin_setting_options($key, $default = '')
    {
        $options = get_option('admin_settings', []);
        return isset($options[$key]) ? $options[$key] : $default;
    }
}
?>