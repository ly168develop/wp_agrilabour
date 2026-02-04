<?php

?>
<div class="front-page">
    <section class="section-wrapper banner">
        <div class="banner__content">
            <div class="banner__title">
                <h1>FIND YOUR DREAM JOB TODAY!</h1>
            </div>
            <div class="banner__subtitle">
                <h3>Browse Thousands of Job Opportunities</h3>
            </div>
            <form>
                <div class="banner__search">
                    <div class="banner__input">
                        <input type="text" name="search_job_keyword" placeholder="Job title or Keywords" />
                    </div>
                    <div class="banner__input">
                        <div class="banner__input-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <select name="search_job_location" id="">
                            <option value="">Location</option>
                            <option value="">Cần Thơ</option>
                            <option value="">TP.Hồ Chí Minh</option>
                        </select>
                    </div>
                    <div class="banner__input">
                        <button class="btn"> Search Jobs <i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </section>
    <section class="section-wrapper action">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="action__inner" data-aos="fade-up" data-aos-delay="100">
                        <div class="action__item">
                            <div class="action__img">
                                <img src="<?php echo DEF_IMAGES; ?>/template/action-02.png" alt="">
                            </div>
                            <div class="action__content">
                                <div class="action__title">
                                    <h4 class="line-1">Looking for a Job?</h4>
                                </div>
                                <div class="action__btns">
                                    <div class="action__btn action__left">
                                        <a href="" class="btn btn-thirt">
                                            Upload Your CV
                                            <i class="fa-solid fa-arrow-right-long"></i>
                                        </a>
                                    </div>
                                    <div class="action__btn action__left">
                                        <a href="" class="btn btn-secondary">
                                            Browse Jobs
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
                                <img src="<?php echo DEF_IMAGES; ?>/template/action-01.png" alt="">
                            </div>
                            <div class="action__content">
                                <div class="action__title">
                                    <h4 class="line-1">Hiring Talents</h4>
                                </div>
                                <div class="action__btns">
                                    <div class="action__btn action__left">
                                        <a href="" class="btn btn-thirt">
                                            Post a Job
                                            <i class="fa-solid fa-arrow-right-long"></i>
                                        </a>
                                    </div>
                                    <div class="action__btn action__left">
                                        <a href="" class="btn btn-secondary">
                                            Find Candidates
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
                    Job Categories
                    <p class="section-line"></p>
                </h3>
                <p class="section-subtitle text-center">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti quam accusamus eveniet rem.
                    Debitis
                    quibusdam, repellendus, minus illo dolorem nobis inventore nisi, cumque possimus provident adipisci
                    sunt
                    modi amet nesciunt.
                </p>
            </div>
            <div class="section-content">
                <div class="swiper categories__job_swiper">
                    <div class="swiper-wrapper job-categories__list">
                        <?php
                        for ($i = 0; $i < 8; $i++) { ?>
                            <div class="swiper-slide" data-aos="fade-up" data-aos-delay="100">
                                <a href="#" class="job-category">
                                    <div class="job-category__icon">
                                        <i class="fa-solid fa-code"></i>
                                    </div>
                                    <h3 class="job-category__title line-1">Công nghệ thông tin</h3>
                                    <span class="job-category__count line-1">1.240 việc làm</span>
                                </a>
                            </div>
                            <?php
                        } ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-wrapper featured">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title">
                    Featured Jobs
                    <p class="section-line"></p>
                </h3>
                <p class="section-subtitle">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti quam accusamus eveniet rem.
                    Debitis
                    quibusdam, repellendus, minus illo dolorem nobis inventore nisi, cumque possimus provident adipisci
                    sunt
                    modi amet nesciunt.
                </p>
            </div>
            <div class="section-content">
                <div class="row">
                    <?php
                    for ($i = 0; $i < 8; $i++) { ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                            <div class="featured__inner">
                                <div class="featured__item" data-aos="fade-up" data-aos-delay="200">
                                    <div class="featured__title">
                                        <h4 class="line-2">
                                            <a href="">
                                                Lab Assistant - Wee Waa, NSW
                                            </a>
                                        </h4>
                                    </div>
                                    <div class="featured__content">
                                        <div class="featured__option featured__type">
                                            Casual
                                        </div>
                                        <div class="featured__option featured__location">
                                            <p>Location:</p>
                                            <p>Narrabri, NSW</p>
                                        </div>
                                        <div class="featured__option featured__date">
                                            <p>Start Date:</p>
                                            <p>ASAP</p>
                                        </div>
                                        <div class="featured__option featured__salary">
                                            <p>Salary:</p>
                                            <p>$36.25 per hour</p>
                                        </div>
                                    </div>
                                    <div class="featured__act">
                                        <a href="" class="btn">
                                            Apply Now
                                            <i class="fa-solid fa-arrow-right-long"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
    <section class="section-wrapper work">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title section-title-center">
                    <p class="section-line"></p>
                    How It Works
                    <p class="section-line"></p>
                </h3>
                <p class="section-subtitle">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti quam accusamus eveniet rem.
                    Debitis
                    quibusdam, repellendus, minus illo dolorem nobis inventore nisi, cumque possimus provident adipisci
                    sunt
                    modi amet nesciunt.
                </p>
            </div>
            <div class="section-content">
                <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <div class="work__inner" data-aos="fade-up" data-aos-delay="100">
                            <div class="work__item">
                                <div class="work__count">
                                    <div class="work__count-number">
                                        1
                                    </div>
                                </div>
                                <div class="work__content">
                                    <div class="work__title">
                                        <h4>Create an Account</h4>
                                    </div>
                                    <div class="work__subtitle">
                                        Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="work__inner" data-aos="fade-up" data-aos-delay="200">
                            <div class="work__item">
                                <div class="work__count">
                                    <div class="work__count-number">
                                        2
                                    </div>
                                </div>
                                <div class="work__content">
                                    <div class="work__title">
                                        <h4>Search and Aplly</h4>
                                    </div>
                                    <div class="work__subtitle">
                                        Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="work__inner" data-aos="fade-up" data-aos-delay="300">
                            <div class="work__item">
                                <div class="work__count">
                                    <div class="work__count-number">
                                        3
                                    </div>
                                </div>
                                <div class="work__content">
                                    <div class="work__title">
                                        <h4>Get Hired</h4>
                                    </div>
                                    <div class="work__subtitle line-2">
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Magnam, nisi id saepe
                                        illum
                                        blanditiis, quos odio dicta maiores voluptatum eum a ipsum laudantium
                                        dignissimos
                                        aperiam labore eaque, accusamus aliquam doloribus!
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-wrapper employer-cta"
        style="background-image: url(<?php echo DEF_IMAGES; ?>/template/employer-overlay.jpg);">
        <div class="employer-cta__overlay"></div>
        <div class="container">
            <div class="employer-cta__content">
                <h2 class="employer-cta__title">
                    Hire the Right Talent, Faster
                </h2>
                <p class="employer-cta__desc">
                    Post jobs for free, reach thousands of qualified candidates,
                    and manage your hiring process easily in one powerful platform.
                </p>
                <div class="employer-cta__actions">
                    <a href="#" class="btn btn-secondary">
                        Post a Job
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                    <a href="#" class="btn btn-thirt">
                        Create Employer Account
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="section-wrapper testimonial">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-6 col-sm-12">
                    <div class="swiper testimonial__swiper">
                        <div class="swiper-wrapper">
                            <?php
                            for ($i = 0; $i < 8; $i++) { ?>
                                <div class="swiper-slide">
                                    <div class="testimonial__left">
                                        <div class="testimonial__content">
                                            <div class="section-header">
                                                <h3 class="section-title">
                                                    Testimonials
                                                    <p class="section-line"></p>
                                                </h3>
                                            </div>
                                            <blockquote class="testimonial__quote line-2">
                                                “Thanks to this site, I found the perfect job in no time!
                                                Highly recommended.Thanks to this site, I found the perfect job in no time!
                                                Highly recommended.Thanks to this site, I found the perfect job in no time!
                                                Highly recommended.Thanks to this site, I found the perfect job in no time!
                                                Highly recommended.”
                                            </blockquote>
                                            <p class="testimonial__author">
                                                <strong>Sarah M.</strong> – Marketing Specialist
                                            </p>
                                        </div>
                                        <div class="testimonial__image">
                                            <img src="<?php echo DEF_IMAGES; ?>/template/testi-01.png" alt="Testimonial">
                                        </div>
                                    </div>
                                </div>
                                <?php
                            } ?>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="testimonial__right">
                        <div class="testimonial__right-content">
                            <h3 class="line-1">Start Your Career Today!</h3>
                            <p class="line-2">
                                Join thousands of job seekers and find your next opportunity.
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
    <section class="section-wrapper brands">
        <div class="container">
            <div class="section-header mb-5">
                <h3 class="section-title section-title-center">
                    <p class="section-line"></p>
                    Trusted by Leading Companies
                    <p class="section-line"></p>
                </h3>
            </div>
            <div class="swiper brands__swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-01.avif" alt="Brand 1">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-02.avif" alt="Brand 2">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-01.avif" alt="Brand 1">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-02.avif" alt="Brand 2">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-01.avif" alt="Brand 1">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-02.avif" alt="Brand 2">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-01.avif" alt="Brand 1">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-02.avif" alt="Brand 2">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-01.avif" alt="Brand 1">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo DEF_IMAGES; ?>/template/brand-02.avif" alt="Brand 2">
                    </div>

                </div>
            </div>
        </div>
    </section>
    <section class="section-wrapper news">
        <div class="container">
            <div class="section-header">
                <h3 class="section-title">
                    Latest Career Insights
                    <p class="section-line"></p>
                </h3>
                <p class="section-subtitle">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti quam accusamus eveniet rem.
                    Debitis
                    quibusdam, repellendus, minus illo dolorem nobis inventore nisi, cumque possimus provident adipisci
                    sunt
                    modi amet nesciunt.
                </p>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="#" class="news__view-all">View all articles →</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="news__item">
                        <a href="#" class="news__image">
                            <img src="<?php echo NONE_IMAGE; ?>" alt="How to Hire Top Talent">
                        </a>
                        <div class="news__content">
                            <span class="news__category">Recruitment</span>
                            <h4 class="news__title">
                                <a href="#" class="line-2">How to Hire Top Talent in a Competitive Market</a>
                            </h4>
                            <p class="news__excerpt line-2">
                                Discover proven strategies to attract, evaluate,
                                and hire high-quality candidates faster.
                            </p>
                            <div class="news__meta">
                                <span>Jan 12, 2026</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="news__item">
                        <a href="#" class="news__image">
                            <img src="<?php echo NONE_IMAGE; ?>" alt="Employer Branding">
                        </a>
                        <div class="news__content">
                            <span class="news__category">Employer Branding</span>
                            <h4 class="news__title">
                                <a href="#">Why Employer Branding Matters More Than Ever</a>
                            </h4>
                            <p class="news__excerpt line-2">
                                Learn how strong employer branding can help you
                                attract and retain top candidates.
                            </p>
                            <div class="news__meta">
                                <span>Jan 08, 2026</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="news__item">
                        <a href="#" class="news__image">
                            <img src="<?php echo NONE_IMAGE; ?>" alt="Remote Hiring" />
                        </a>
                        <div class="news__content">
                            <span class="news__category">Hiring Trends</span>
                            <h4 class="news__title">
                                <a href="#">Remote Hiring Trends to Watch in 2026</a>
                            </h4>
                            <p class="news__excerpt line-2">
                                From global talent pools to async interviews,
                                explore the future of remote recruitment.
                            </p>
                            <div class="news__meta">
                                <span>Jan 02, 2026</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>