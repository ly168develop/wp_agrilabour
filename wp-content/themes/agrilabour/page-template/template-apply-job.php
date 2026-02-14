<?php
/**
 * Template Name: Apply Jobs
 */
global $post;
$post_id = $post?->ID ?? 0;
$employer_id = $post?->post_author ?? 0;

$banner_url = get_the_post_thumbnail_url($post_id, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';

$job_id = $_GET['job_id'] ?? 0;

$job_detail = get_job_detail($job_id);

// require_page_access('profile', ['candidate']);

$user = get_current_user_information();
echo "<pre>";
print_r($user);
echo "</pre>";

?>
<?php get_header(); ?>
<div class="template-single-page">
    <section class="template-header" <?php echo $banner_attr; ?>>
        <div class="template-header__overlay"></div>
        <div class="container">
            <div class="template-header__content">
                <h2>
                    <?php echo esc_html($post?->post_title); ?>
                </h2>
            </div>
            <?php create_custom_breadcrumb(); ?>
        </div>
    </section>
    <section class="section-wrapper">
        <div class="container">
            <div class="form-wrapper p-5 bg-white">
                <form id="recruitmentForm" class="form-hidden">

                    <input type="hidden" name="action" value="apply_job_ajax">
                    <input type="hidden" name="job_id" value="<?php echo esc_attr($job_id); ?>">
                    <?php wp_nonce_field('apply_job_nonce', 'security'); ?>

                    <div class="progress-bar">
                        <div class="progress"></div>
                    </div>
                    <div class="form-loading">
                        <div class="spinner"></div>
                    </div>

                    <!-- STEP 1 -->
                    <div class="form-step active" data-step="1">
                        <h3>Step 1: Personal Detail</h3>


                        <div class="form-group">
                            <label for="">
                                <?php _e('Full name', TEXTDOMAIN); ?>
                            </label>
                            <input type="text" class="form-control" name="user_full_name"
                                value="<?php echo esc_attr($user['display_name'] ?? ''); ?>" />
                        </div>
                        <div class="form-group">
                            <label for=""><?php _e('Email', TEXTDOMAIN); ?></label>
                            <input type="text" class="form-control" name="user_email"
                                value="<?php echo esc_attr($user['email'] ?? ''); ?>" />
                        </div>
                        <div class="form-group">
                            <label for=""><?php _e('Phone', TEXTDOMAIN); ?></label>
                            <input type="text" class="form-control" name="user_phone_number"
                                value="<?php echo esc_attr($user['phone'] ?? ''); ?>" />
                        </div>
                        <div class="form-group">
                            <label for=""><?php _e('Date of birth', TEXTDOMAIN); ?></label>
                            <input type="date" class="form-control" name="user_date_of_birth" value="" />
                        </div>
                        <div class="form-group">
                            <label for=""><?php _e('Address', TEXTDOMAIN); ?></label>
                            <input type="text" class="form-control" name="user_address"
                                value="<?php echo esc_attr($user['address'] ?? ''); ?>" />
                        </div>


                        <!-- <input type="text" name="fullname" placeholder="Họ và tên" required>
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="text" name="phone" placeholder="Số điện thoại" required> -->
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-success btn-next">
                                <?php _e('Next', TEXTDOMAIN); ?>
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="form-step" data-step="2">
                        <h3>Bước 2: Kinh nghiệm</h3>

                        <textarea name="experience" placeholder="Mô tả kinh nghiệm" required></textarea>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-prev me-2">
                                <i class="fa-solid fa-arrow-left-long"></i>
                                <?php _e('Back', TEXTDOMAIN); ?>
                            </button>
                            <button type="button" class="btn btn-success btn-next">
                                <?php _e('Next', TEXTDOMAIN); ?>
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="form-step" data-step="3">
                        <h3>Bước 3: Sức khỏe</h3>

                        <select name="health" required>
                            <option value="">Chọn tình trạng sức khỏe</option>
                            <option value="good">Tốt</option>
                            <option value="normal">Bình thường</option>
                            <option value="weak">Yếu</option>
                        </select>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-prev me-2">
                                <i class="fa-solid fa-arrow-left-long"></i>
                                <?php _e('Back', TEXTDOMAIN); ?>
                            </button>
                            <button type="button" class="btn btn-success btn-next">
                                <?php _e('Next', TEXTDOMAIN); ?>
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </button>
                        </div>

                    </div>

                    <!-- STEP 4 -->
                    <div class="form-step" data-step="4">
                        <h3>Bước 4: Xác nhận</h3>

                        <div class="review-box"></div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-prev me-2">
                                <i class="fa-solid fa-arrow-left-long"></i>
                                <?php _e('Back', TEXTDOMAIN); ?>
                            </button>
                            <button type="button" class="btn btn-success btn-submit">
                                <i class="fa-regular fa-floppy-disk"></i>
                                <?php _e('Submit', TEXTDOMAIN); ?>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </section>
</div>
<script>
    jQuery(document).ready(function ($) {

        const totalSteps = 4;
        let currentStep = 1;

        /* ===============================
           STEP CONTROL
        =============================== */

        function showStep(step) {
            if (step < 1 || step > totalSteps) return;

            $('.form-step').removeClass('active');
            $('.form-step[data-step="' + step + '"]').addClass('active');

            currentStep = step;
            $('.progress').css('width', (step / totalSteps) * 100 + '%');

            localStorage.setItem('apply_step', step);

            if (step === 4) {
                renderReview();
            }
        }

        /* ===============================
           VALIDATE
        =============================== */

        function validateStep(step) {
            let isValid = true;
            return true;
            const box = $('.form-step[data-step="' + step + '"]');

            box.find('[required]').each(function () {
                const val = $(this).val().trim();

                if (val === '') {
                    $(this).addClass('error');
                    isValid = false;
                } else {
                    $(this).removeClass('error');
                }
            });

            if (step === 1) {
                const email = $('input[name="email"]').val();
                const phone = $('input[name="phone"]').val();

                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const phoneRegex = /^[0-9]{9,11}$/;

                if (!emailRegex.test(email)) {
                    alert('Email không hợp lệ');
                    isValid = false;
                }

                if (!phoneRegex.test(phone)) {
                    alert('Số điện thoại không hợp lệ');
                    isValid = false;
                }
            }

            return isValid;
        }

        /* ===============================
           LOCAL STORAGE SAVE
        =============================== */

        function saveForm() {
            const data = $('#recruitmentForm').serializeArray();
            localStorage.setItem('apply_form', JSON.stringify(data));
        }

        function loadForm() {
            const savedData = localStorage.getItem('apply_form');
            const savedStep = localStorage.getItem('apply_step');

            if (savedData) {
                const data = JSON.parse(savedData);
                data.forEach(function (item) {
                    $('[name="' + item.name + '"]').val(item.value);
                });
            }

            if (savedStep) {
                currentStep = parseInt(savedStep);
            }

            showStep(currentStep);

            // Sau khi restore xong mới show form
            setTimeout(function () {
                $('.form-loading').fadeOut(150);
                $('#recruitmentForm').removeClass('form-hidden');
            }, 150);
        }

        /* ===============================
           REVIEW STEP
        =============================== */

        function renderReview() {
            let html = '';
            $('#recruitmentForm').serializeArray().forEach(function (item) {
                if (item.name !== 'job_id') {
                    html += '<p><strong>' + item.name + ':</strong> ' + item.value + '</p>';
                }
            });
            $('.review-box').html(html);
        }

        /* ===============================
           EVENTS
        =============================== */

        loadForm();

        $('#recruitmentForm').on('input change', 'input, textarea, select', function () {
            saveForm();
        });

        $('.btn-next').on('click', function () {
            if (!validateStep(currentStep)) return;
            showStep(currentStep + 1);
        });

        $('.btn-prev').on('click', function () {
            showStep(currentStep - 1);
        });

        $('#recruitmentForm').on('submit', function (e) {
            e.preventDefault();

            if (!validateStep(currentStep)) return;

            const $btn = $('.btn-submit');
            $btn.addClass('loading').text('Đang gửi...');

            setTimeout(function () {
                alert('Ứng tuyển thành công!');

                localStorage.removeItem('apply_form');
                localStorage.removeItem('apply_step');

                $('#recruitmentForm')[0].reset();
                showStep(1);

                $btn.removeClass('loading').text('Xác nhận ứng tuyển');

            }, 1000);
        });

    });
</script>

<?php get_footer(); ?>