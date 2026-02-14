<?php
$banner = get_banner_list();
$job_cat = get_job_tax_list('job_category');
$job_obj = get_job_list(8);
$jobs = $job_obj?->data ?? [];

$workflow_page = get_introduce_template_page(TEMPLATES_PAGE . '-workflow.php', ['workflow']);
$workflows = $workflow_page?->workflow ?? [];

$brand_page = get_introduce_template_page(TEMPLATES_PAGE . '-brands.php', ['brands']);
$brands = $brand_page?->brands ?? [];

$news_page = get_introduce_template_page(TEMPLATES_PAGE . '-news.php');
$news_obj = get_news_list(3);
$news = $news_obj?->data ?? [];

$testimonial_page = get_introduce_template_page(TEMPLATES_PAGE . '-testimonial.php', ['testimonials']);
$testimonials = $testimonial_page?->testimonials ?? [];

$recruitment_page = get_introduce_template_page(TEMPLATES_PAGE . '-recruitment.php', ['recruitment_left', 'recruitment_right']);
$featured_job_page = get_introduce_template_page(TEMPLATES_PAGE . '-job.php');
$job_categories_page = get_introduce_template_page(TEMPLATES_PAGE . '-job-categories.php');

$employer_page = get_data_page_by_page_template(TEMPLATES_PAGE . '-employer.php');

$locations = get_location_list();
?>
<div class="front-page">
    <?php
    if (!empty($banner) && is_array($banner)) { ?>
        <section class="section-wrapper banner"
            style="background-image: url(<?php echo esc_url($banner[0]['banner_url']); ?>);">
            <?php
            if ($banner[0]['banner_video_url']) { ?>
                <video class="banner__video" autoplay muted loop playsinline>
                    <source src="<?php echo esc_url($banner[0]['banner_video_url']); ?>" type="video/mp4">
                </video>
                <div class="banner__overlay"></div>
                <?php
            } ?>

            <div class="banner__content">
                <div class="banner__title">
                    <h1 <?php echo $banner[0]['banner_video_url'] !== '' ? 'class="text-white"' : '' ?>>
                        <?php echo esc_html($banner[0]['title']); ?>
                    </h1>
                </div>
                <div class="banner__subtitle">
                    <h3 <?php echo $banner[0]['banner_video_url'] !== '' ? 'class="text-white"' : '' ?>>
                        <?php echo esc_html($banner[0]['subtitle']); ?>
                    </h3>
                </div>
                <form action="<?php echo esc_attr($recruitment_page?->page_url); ?>" method="GET">
                    <div class="banner__search">
                        <div class="banner__input">
                            <div class="banner__input-icon">
                                <i class="fa-solid fa-hand-holding-droplet"></i>
                            </div>
                            <select name="locids">
                                <?php
                                if (!empty($job_cat) && is_array($job_cat)) {
                                    foreach ($job_cat as $item) { ?>
                                        <option value="<?php echo esc_attr($item->term_id); ?>">
                                            <?php echo esc_html($item->name); ?>
                                        </option>
                                        <?php
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="banner__input">
                            <div class="banner__input-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <select name="locids">
                                <?php
                                if (!empty($locations) && is_array($locations)) {
                                    foreach ($locations as $item) { ?>
                                        <option value="<?php echo esc_attr($item['id']); ?>"><?php echo esc_html($item['title']); ?>
                                        </option>
                                        <?php
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="banner__input">
                            <button class="btn" id="btn_search_job">
                                <?php _e('Search Jobs', TEXTDOMAIN); ?>
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
        <?php
    } ?>
    <section class="section-wrapper action">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="action__inner" data-aos="fade-up" data-aos-delay="100">
                        <div class="action__item">
                            <div class="action__img">
                                <img src="<?php echo esc_url($recruitment_page->recruitment_left['recruitment_left_picture']['url'] ?? ''); ?>"
                                    alt="recruitment left banner">
                            </div>
                            <div class="action__content">
                                <div class="action__title">
                                    <h4 class="line-1">
                                        <?php echo esc_html($recruitment_page->recruitment_left['recruitment_left_title'] ?? ''); ?>
                                    </h4>
                                </div>
                                <div class="action__btns">
                                    <div class="action__btn action__left">
                                        <a href="javascript: void(0);" class="btn btn-thirt">
                                            <?php _e('Upload Your CV', TEXTDOMAIN); ?>
                                            <i class="fa-solid fa-arrow-right-long"></i>
                                        </a>
                                    </div>
                                    <div class="action__btn action__left">
                                        <a href="<?php echo esc_url($featured_job_page?->page_url); ?>"
                                            class="btn btn-secondary">
                                            <?php _e('Browse Jobs', TEXTDOMAIN); ?>
                                            <i class="fa-solid fa-arrow-right-long"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="action__inner" data-aos="fade-up" data-aos-delay="200">
                        <div class="action__item">
                            <div class="action__img">
                                <img src="<?php echo esc_url($recruitment_page->recruitment_right['recruitment_right_picture']['url'] ?? ''); ?>"
                                    alt="recruitment right banner">
                            </div>
                            <div class="action__content">
                                <div class="action__title">
                                    <h4 class="line-1">
                                        <?php echo esc_html($recruitment_page->recruitment_left['recruitment_right_title'] ?? ''); ?>
                                    </h4>
                                </div>
                                <div class="action__btns">
                                    <div class="action__btn action__left">
                                        <a href="<?php echo esc_url($employer_page?->url); ?>" class="btn btn-thirt">
                                            <?php _e('Post a Job', TEXTDOMAIN); ?>
                                            <i class="fa-solid fa-arrow-right-long"></i>
                                        </a>
                                    </div>
                                    <div class="action__btn action__left">
                                        <a href="javascript: void(0);" class="btn btn-secondary">
                                            <?php _e('Find Candidates', TEXTDOMAIN); ?>
                                            <i class="fa-solid fa-arrow-right-long"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="job-categories">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title section-title-center">
                    <p class="section-line"></p>
                    <?php echo esc_html(wp_kses_post($job_categories_page?->title)); ?>
                    <p class="section-line"></p>
                </h3>
                <p class="section-subtitle text-center">
                    <?php echo esc_html(wp_kses_post($job_categories_page?->subtitle)); ?>
                </p>
            </div>
            <div class="section-content">
                <div class="swiper categories__job_swiper">
                    <div class="swiper-wrapper job-categories__list">
                        <?php
                        if (!empty($job_cat) && is_array($job_cat)) {
                            foreach ($job_cat as $item) { ?>
                                <div class="swiper-slide" data-aos="fade-up" data-aos-delay="100">
                                    <a href="<?php echo get_term_url_by_id($item->term_id, $taxonomy = 'job_category'); ?>"
                                        class="job-category">
                                        <div class="job-category__icon">
                                            <i class="fa-solid fa-code"></i>
                                        </div>
                                        <h3 class="job-category__title line-1"><?php echo esc_html($item->name); ?></h3>
                                        <span class="job-category__count line-1"><?php echo esc_html($item->count); ?>
                                            <?php _e('Jobs', TEXTDOMAIN); ?></span>
                                    </a>
                                </div>
                                <?php
                            }
                        } ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- finished -->
    <section class="section-wrapper featured">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title">
                    <?php echo esc_html(wp_kses_post($featured_job_page?->title)); ?>
                    <p class="section-line"></p>
                </h3>
                <p class="section-subtitle">
                    <?php echo esc_html(wp_kses_post($featured_job_page?->subtitle)); ?>
                </p>
            </div>
            <div class="section-content">
                <div class="row">
                    <?php
                    if (!empty($jobs) && is_array($jobs)) {
                        foreach ($jobs as $key => $item) { ?>
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                                <?php get_template_part(TEMPLATES_PARTS_ITEM, 'item-job', ['item' => $item, 'key' => $key]); ?>
                            </div>
                            <?php
                        }
                    } ?>
                </div>
            </div>
        </div>
    </section>
    <!-- finished -->
    <section class="section-wrapper work">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title section-title-center">
                    <p class="section-line"></p>
                    <?php echo esc_html(wp_kses_post($workflow_page?->title)); ?>
                    <p class="section-line"></p>
                </h3>
                <p class="section-subtitle">
                    <?php echo esc_html(wp_kses_post($workflow_page?->subtitle)); ?>
                </p>
            </div>
            <div class="section-content">
                <div class="row">
                    <?php
                    if (!empty($workflows) && is_array($workflows)) {
                        foreach ($workflows as $key => $item) { ?>
                            <div class="col-md-4 col-sm-12">
                                <div class="work__inner" data-aos="fade-up"
                                    data-aos-delay="<?php echo esc_html($key + 2); ?>00">
                                    <div class="work__item">
                                        <div class="work__count">
                                            <div class="work__count-number">
                                                <?php echo esc_html($key + 1); ?>
                                            </div>
                                        </div>
                                        <div class="work__content">
                                            <div class="work__title">
                                                <h4><?php echo esc_html($item['workflow_title']); ?></h4>
                                            </div>
                                            <div class="work__subtitle">
                                                <?php echo esc_html(wp_kses_post($item['workflow_subtitle'])); ?>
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
    <section class="section-wrapper employer-cta"
        style="background-image: url(<?php echo esc_url($recruitment_page?->thumbnail_url); ?>);">
        <div class="employer-cta__overlay"></div>
        <div class="container">
            <div class="employer-cta__content">
                <h2 class="employer-cta__title">
                    <?php echo esc_html($recruitment_page?->title); ?>
                </h2>
                <p class="employer-cta__desc">
                    <?php echo esc_html(wp_kses_post($recruitment_page?->subtitle)); ?>
                </p>
                <?php
                if (!is_user_logged_in()) { ?>
                    <a href="#" class="btn btn-thirt">
                        <?php _e('Create a new Account', TEXTDOMAIN); ?>
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                    <?php
                } else {
                    $user = wp_get_current_user();
                    if (
                        !current_user_can('administrator') &&
                        !in_array('employer', $user->roles, true)
                    ) { ?>
                        <a href="#" class="btn btn-secondary">
                            <?php _e('Find a Job', TEXTDOMAIN); ?>
                            <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                        <?php
                    } else { ?>
                        <div class="employer-cta__actions">
                            <a href="#" class="btn btn-secondary">
                                <?php _e('Post a Job', TEXTDOMAIN); ?>
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                        <?php
                    }
                } ?>
            </div>
        </div>
    </section>
    <!-- finished -->
    <section class="section-wrapper testimonial">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-6 col-sm-12">
                    <div class="swiper testimonial__swiper">
                        <div class="swiper-wrapper">
                            <?php
                            if (!empty($testimonials) && is_array($testimonials)) {
                                foreach ($testimonials as $item) {
                                    $testimonial_thumbnail = AVATAR_NONE_IMAGE;

                                    if (
                                        !empty($item['testimonial_thumbnail']) &&
                                        !empty($item['testimonial_thumbnail']['sizes']) &&
                                        !empty($item['testimonial_thumbnail']['sizes']['thumbnail'])
                                    ) {
                                        $testimonial_thumbnail = $item['testimonial_thumbnail']['sizes']['thumbnail'];
                                    }

                                    ?>
                                    <div class="swiper-slide">
                                        <div class="testimonial__left">
                                            <div class="testimonial__content">
                                                <div class="section-header">
                                                    <h3 class="section-title">
                                                        <?php echo esc_html($testimonial_page?->page_title); ?>
                                                        <p class="section-line"></p>
                                                    </h3>
                                                </div>
                                                <blockquote class="testimonial__quote line-2">
                                                    <?php echo esc_html(wp_kses_post("“" . $item['testimonial_content'] . "”")); ?>
                                                </blockquote>
                                                <p class="testimonial__author">
                                                    <strong>
                                                        <?php echo esc_html($item['testimonial_name']); ?>
                                                    </strong> –
                                                    <?php echo esc_html($item['testimonial_organization']); ?>
                                                </p>
                                            </div>
                                            <div class="testimonial__image">
                                                <img src="<?php echo esc_url($testimonial_thumbnail); ?>"
                                                    alt="<?php echo esc_attr($item['testimonial_name']); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="testimonial__right">
                        <div class="testimonial__right-content">
                            <h3 class="line-1">
                                <?php echo esc_html($testimonial_page?->title); ?>
                            </h3>
                            <p class="line-2">
                                <?php echo esc_html($testimonial_page?->subtitle); ?>
                            </p>

                            <a href="#" class="btn">
                                Get Started Now
                                <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- finished -->
    <section class="section-wrapper brands">
        <div class="container">
            <div class="section-header mb-5">
                <h3 class="section-title section-title-center">
                    <p class="section-line"></p>
                    <?php echo esc_html(wp_kses_post($brand_page?->title)); ?>
                    <p class="section-line"></p>
                </h3>
                <p class="section-subtitle text-center">
                    <?php echo esc_html(wp_kses_post($brand_page?->subtitle)); ?>
                </p>
            </div>
            <div class="swiper brands__swiper">
                <div class="swiper-wrapper">
                    <?php
                    if (!empty($brands) && is_array($brands)) {
                        foreach ($brands as $key => $item) { ?>
                            <div class="swiper-slide">
                                <a href="<?php echo esc_url($item['brand_url']); ?>">
                                    <img src="<?php echo esc_url($item['brand_logo']); ?>"
                                        alt="Brand <?php echo esc_attr($key + 1); ?>">
                                </a>
                            </div>
                            <?php
                        }
                    } ?>
                </div>
            </div>
        </div>
    </section>
    <!-- finished -->
    <section class="section-wrapper news">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title">
                    <?php echo esc_html(wp_kses_post($news_page?->title)); ?>
                    <p class="section-line"></p>
                </h3>
                <p class="section-subtitle">
                    <?php echo esc_html(wp_kses_post($news_page?->subtitle)); ?>
                </p>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="<?php echo esc_url($news_page?->page_url); ?>" class="news__view-all">
                            View all articles
                            <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                if (!empty($news) && is_array($news)) {
                    foreach ($news as $key => $item) { ?>
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <?php get_template_part(TEMPLATES_PARTS_ITEM, 'item-news', ['item' => $item, 'key' => $key]); ?>
                        </div>
                        <?php
                    }
                } ?>
            </div>
        </div>
    </section>
</div>