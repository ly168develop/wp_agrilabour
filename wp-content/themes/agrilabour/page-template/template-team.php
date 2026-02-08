<?php
/**
 * Template Name: Teams
 */
global $post;
$post_id = $post?->ID ?? 0;
$page_template = TEMPLATES_PAGE . '-team.php';

$current_page = get_data_page_by_page_template($page_template);
$banner_url = get_the_post_thumbnail_url($current_page?->ID ?? 0, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';

$teams = get_team_list();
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
                <div class="row">
                    <div class="col-12">
                        <div class="ckeditor-content">
                            <?php echo wpautop(wp_kses_post($post?->post_content)); ?>
                        </div>
                    </div>
                </div>
                <div class="row team">
                    <?php
                    if (!empty($teams) && is_array($teams)) {
                        foreach ($teams as $item) { ?>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="team__inner">
                                    <div class="team__item">
                                        <div class="team__img">
                                            <img src="<?php echo esc_url($item['banner_url']); ?>"
                                                alt="<?php echo esc_attr($item['title']); ?>">
                                            <?php
                                            if (!empty($item['socials']) && is_array($item['socials'])) { ?>
                                                <ul class="team__socials">
                                                    <?php
                                                    foreach ($item['socials'] as $social) {
                                                        if ($social['social_url'] != '') { ?>
                                                            <li>
                                                                <a href="<?php echo esc_url($social['social_url']); ?>" target="_blank">
                                                                    <?php echo wp_kses_post($social['social_icon']); ?>
                                                                </a>
                                                            </li>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </ul>
                                                <?php
                                            } ?>
                                        </div>
                                        <div class="team__content">
                                            <div class="team__title">
                                                <a href="<?php echo esc_url($item['url']); ?>" class="line-1">
                                                    <?php echo esc_html($item['title']); ?>
                                                </a>
                                            </div>
                                            <div class="team__position line-1">
                                                <?php echo esc_html($item['subtitle']); ?>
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