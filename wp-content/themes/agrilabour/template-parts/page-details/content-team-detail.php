<?php
global $post;
$post_id = $post?->ID ?? 0;

$team_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-team.php');
$banner_url = get_the_post_thumbnail_url($team_page?->ID ?? 0, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';

$thumbnail_url = get_the_post_thumbnail_url($post_id, 'full') ?? '';

$socials = get_custom_field_by_post_id('socials', $post_id) ?? [];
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
                    <div class="team">
                        <div class="team__inner">
                            <div class="team__item">
                                <div class="team__img">
                                    <img src="<?php echo esc_url($thumbnail_url); ?>"
                                        alt="<?php echo esc_attr($post?->post_title); ?>">
                                    <?php
                                    if (!empty($socials) && is_array($socials)) { ?>
                                        <ul class="team__socials">
                                            <?php
                                            foreach ($socials as $social) {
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
                                        <a href="javascript: void(0);" class="line-1">
                                            <?php echo esc_html($post?->post_title); ?>
                                        </a>
                                    </div>
                                    <div class="team__position line-1">
                                        <?php echo esc_html($post?->post_excerpt); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>