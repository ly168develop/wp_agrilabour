<?php
/**
 * Template Name: Location
 */

global $post;
$post_id = $post?->ID ?? 0;
$page_template = TEMPLATES_PAGE . '-location.php';

$current_page = get_data_page_by_page_template($page_template);
$banner_url = get_the_post_thumbnail_url($current_page?->ID ?? 0, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';

$locations = get_location_list();
?>
<?php get_header(); ?>
<div class="template-single-page">
    <section class="template-header" <?php echo $banner_attr; ?>>
        <div class="template-header__overlay"></div>
        <div class="container">
            <div class="template-header__content">
                <h2><?php echo esc_html($current_page?->post_title); ?></h2>
            </div>
            <?php create_custom_breadcrumb(); ?>
        </div>
    </section>
    <section class="section-wrapper">
        <div class="container">
            <div class="article">
                <div class="row">
                    <div class="col-12">
                        <div class="ckeditor-content">
                            <?php echo wpautop(wp_kses_post($current_page?->post_content)); ?>
                        </div>
                    </div>
                </div>
                <div class="row cards">
                    <?php
                    if (!empty($locations) && is_array($locations)) {
                        foreach ($locations as $item) { ?>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="card__inner">
                                    <div class="card__item">
                                        <div class="card__img">
                                            <img src="<?php echo esc_url($item['banner_url']); ?>"
                                                alt="<?php echo esc_attr($item['title']); ?>">
                                        </div>
                                        <div class="card__content">
                                            <div class="card__title">
                                                <a href="<?php echo esc_url($item['url']); ?>" class="line-1">
                                                    <?php echo esc_html($item['title']); ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?php get_footer(); ?>