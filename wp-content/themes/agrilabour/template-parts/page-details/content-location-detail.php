<?php
global $post;
$post_id = $post?->ID ?? 0;

$banner_url = get_the_post_thumbnail_url($post_id, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';

$locations = get_location_list();

?>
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
            <div class="row">
                <div class="col-lg-9 col-md-6 col-sm-12">
                    <div class="article">
                        <div class="ckeditor-content">
                            <?php echo wpautop(wp_kses_post($post?->post_content)); ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <aside class="sidebar">
                        <div class="sidebar-box sidebar-category">
                            <h3 class="sidebar-title">
                                <?php echo _e('Locations', 'damigoo-team'); ?>
                            </h3>
                            <ul class="sidebar-list">
                                <?php
                                if (!empty($locations) && is_array($locations)) {
                                    foreach ($locations as $item) { ?>
                                        <li class="ps-4">
                                            <a href="<?php echo esc_url($item['url']); ?>" <?php echo $post_id == $item['id'] ? 'class="active"' : ''; ?>>
                                                <?php echo esc_html($item['title']); ?>
                                            </a>
                                        </li>
                                        <?php
                                    }
                                } ?>
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</div>