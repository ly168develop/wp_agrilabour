<?php
global $post;
$post_id = $post?->ID ?? 0;

$banner_url = get_the_post_thumbnail_url($post_id, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url('. esc_url($banner_url) .'); "' : '';
?>
<div class="template-single-page">
    <section class="template-header" <?php echo $banner_attr; ?>>
        <div class="template-header__overlay"></div>
        <div class="container">
            <div class="template-header__content">
                <h2><?php echo esc_html($post?->post_title); ?></h2>
                <p><?php echo esc_html(format_date($post?->post_date)); ?></p>
            </div>
        </div>
    </section>
    <section class="section-wrapper none-bg">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php create_custom_breadcrumb(); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 col-md-6 col-sm-12">
                    <div class="article">
                        <div class="ckeditor-content">
                            <?php echo wpautop(wp_kses_post($post?->post_content)); ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <?php echo get_template_part(TEMPLATES_PARTS, 'sidebar'); ?>
                </div>
            </div>
        </div>
    </section>
</div>