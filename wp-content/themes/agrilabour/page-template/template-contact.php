<?php
/**
 * Template Name: Contact
 */
global $post;
$post_id = $post?->ID ?? 0;

$banner_url = get_the_post_thumbnail_url($post_id, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';

$offices = get_custom_field_by_post_id('offices', $post_id) ?? [];

?>
<?php get_header(); ?>
<div class="template-single-page">
    <section class="template-header" <?php echo $banner_attr; ?>>
        <div class="template-header__overlay"></div>
        <div class="container">
            <div class="template-header__content">
                <h2><?php echo esc_html($post?->post_title); ?></h2>
            </div>
            <?php create_custom_breadcrumb(); ?>
        </div>
    </section>
    <section class="section-wrapper">
        <div class="container">
            <div class="article">
                <div class="contact">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="contact__infor">
                                    <div class="ckeditor-content">
                                        <?php echo wpautop(wp_kses_post($post?->post_content)); ?>
                                    </div>
                                    <ul class="contact__links mt-4">
                                        <li>
                                            <i class="fa-solid fa-envelope"></i>
                                            <a
                                                href="mailto:<?php echo esc_attr($GLOBALS['infor']['email']); ?>">
                                                <?php echo esc_html($GLOBALS['infor']['email']); ?>
                                            </a>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-headphones"></i>
                                            <a
                                                href="<?php echo esc_attr(format_phone($GLOBALS['infor']['phone'], 'tel')); ?>">
                                                <?php echo esc_html(format_phone($GLOBALS['infor']['phone'])); ?>
                                            </a>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-location-dot"></i>
                                            <a href="<?php echo $GLOBALS['infor']['maps_url']; ?>" target="_blank">
                                                <?php echo $GLOBALS['infor']['address']; ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="contact__form">
                                    <h3 class="text-center text-primary"><?php _e('SEND US AN ENQUIRY', 'damigoo-team'); ?>
                                    </h3>
                                    <?php echo do_shortcode($GLOBALS['infor']['form_id']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-wrapper offices py-0">
        <div class="container">
            <div class="swiper office__swiper">
                <div class="swiper-wrapper">
                    <?php
                    if (!empty($offices) && is_array($offices)) {
                        foreach ($offices as $item) {
                            $url_google_map = $item['office_address_url'];
                            $url_google_map_blank = $url_google_map != '' ? 'target="_blank"' : '';
                            $url_google_map = $url_google_map != '' ? $url_google_map : 'javascript: void(0);';

                            ?>
                            <div class="swiper-slide">
                                <div class="office_inner">
                                    <div class="office__item">
                                        <div class="office__title">
                                            <a href="<?php echo $url_google_map; ?>" class="line-1" <?php echo $url_google_map_blank; ?>>
                                                <?php echo esc_html($item['office_address']); ?>
                                            </a>
                                        </div>
                                        <div class="office__subtitle">
                                            <a href="<?php echo $url_google_map; ?>" class="line-2" <?php echo $url_google_map_blank; ?>>
                                                <?php echo esc_html($item['office_address_detail']); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>
    <section class="map">
        <div class="contact__map">
            <?php echo $GLOBALS['infor']['maps']; ?>
        </div>
    </section>
</div>
<?php get_footer(); ?>