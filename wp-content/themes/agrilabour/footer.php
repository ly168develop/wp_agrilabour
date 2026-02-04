<footer class="footer">
    <div class="footer__content">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="footer__logo">
                        <a href="<?php echo esc_url(home_url()); ?>">
                            <img src="<?php echo esc_url(get_logo_url()); ?>" alt="footer logo">
                        </a>
                    </div>
                    <div class="footer__slogan">
                        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Autem, veniam odit totam saepe repudiandae
                        aliquam explicabo ipsa iure qui quis, nulla sunt. Ex soluta accusamus amet cumque suscipit officia
                        vel.
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <?php if (is_active_sidebar('footer-column-one')): ?>
                        <?php dynamic_sidebar('footer-column-one'); ?>
                    <?php endif; ?>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <?php if (is_active_sidebar('footer-column-two')): ?>
                        <?php dynamic_sidebar('footer-column-two'); ?>
                    <?php endif; ?>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <h3 class="footer__title">
                        <?php _e('Socials', TEXTDOMAIN); ?>
                    </h3>
                    <ul class="footer__socials">
                        <?php
                        if (!empty($GLOBALS['infor']['socials']) && is_array($GLOBALS['infor']['socials'])) {
                            foreach ($GLOBALS['infor']['socials'] as $item) { ?>
                                <li>
                                    <a href="<?php echo esc_url($item['contact_social_url']); ?>" target="_blank">
                                        <?php echo $item['contact_social_icon']; ?>
                                    </a>
                                </li>
                                <?php
                            }
                        } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="">
        <p class="footer__copyright">
            &copy;
            <?= date('Y'); ?>
            <a href="<?php echo esc_url(home_url()); ?>">
                <?php bloginfo('name'); ?>
            </a> All Rights Reserved. Designed by
            <a href="https://damigoo.com/" target="_blank">Damigoo </a>Team.
        </p>
    </div>
</footer>
<a href="javascript:void(0)" id="scroll-top" class="scroll-top">
    <i class="fa-solid fa-arrow-up"></i>
</a>
</body>

<?php wp_footer(); ?>

</html>