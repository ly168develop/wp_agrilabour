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
                        <?php echo esc_html($GLOBALS['infor']['slogan']); ?>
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
                        <?php _e('Socials', 'damigoo-team'); ?>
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
<audio id="bgMusic" preload="auto"></audio>
<?php
if ($GLOBALS['infor']['mp3_file_url'] !== '') { ?>
    <audio id="bgMusic" autoplay loop>
        <source src="<?php echo esc_url($GLOBALS['infor']['mp3_file_url']); ?>" type="audio/mpeg">
    </audio>
    <?php
} ?>
</body>
<?php wp_footer(); ?>
<script>
    $(document).ready(function() {
        mp3.init(<?= json_encode($GLOBALS['infor']['mp3_files'], JSON_UNESCAPED_SLASHES); ?>);
    });
</script>
</html>