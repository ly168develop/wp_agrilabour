<?php
/**
 * content-none.php
 */
?>
<div class="template-single-page">
    <section class="error-404">
        <div class="error-404__container">
            <div class="error-404__image">
                <img src="<?php echo DEF_IMAGES; ?>/404.svg" alt="404 Not Found">
            </div>
            <h1 class="error-404__title">404</h1>
            <p class="error-404__text">
                <?php _e("Oops! The page you're looking for either doesn't exist or has been moved.", 'damigoo-team'); ?>
            </p>
            <a href="<?php echo esc_url(home_url()); ?>" class="btn error-404__button">
                <i class="fa-solid fa-arrow-left-long"></i>
                <?php _e('Back To Home', 'damigoo-team'); ?>
            </a>
        </div>
    </section>
</div>