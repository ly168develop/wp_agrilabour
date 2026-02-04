<?php
/**
 * content-none.php
 */

$current_page = get_introduce_template_page(TEMPLATES_PAGE . '-none.php');

$page_id = $current_page?->page_id ?? 0;
$banner_url = get_the_post_thumbnail_url($page_id, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url('. esc_url($banner_url) .'); "' : '';
?>
<div class="template-single-page">
    <section class="section-wrapper page-404" <?php echo $banner_attr; ?>>
        <div class="page-404__overlay"></div>
        <div class="page-404__content">
            <span class="page-404__code">404</span>
            <div class="ckeditor-content">
                <?php echo wpautop(wp_kses_post($current_page?->page_content)); ?>
            </div>
            <div class="page-404__actions">
                <a href="<?php echo esc_url(home_url()); ?>" class="btn">
                    Về trang chủ
                    <i class="fa-solid fa-share"></i>
                </a>
            </div>
        </div>
    </section>
</div>