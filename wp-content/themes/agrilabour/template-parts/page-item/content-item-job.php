<?php
$item = $args['item'] ?? null;
$key = $args['key'] ?? 0;

if (empty($item)) {
    return;
}
?>
<div class="featured__inner" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($key + 1 . '00'); ?>">
    <div class="featured__item">
        <div class="featured__title">
            <h4 class="line-2">
                <a href="<?php echo esc_url($item['url']); ?>">
                    <?php echo esc_html($item['post_title']); ?>
                </a>
            </h4>
        </div>
        <div class="featured__content">
            <?php
            if (!empty($item['job_type']) && is_array($item['job_type'])) {
                ?>
                <div class="d-flex">
                    <?php
                    foreach ($item['job_type'] as $key => $type) {
                        if ($key <= 1) { ?>
                            <div class="featured__option featured__type me-1">
                                <?php echo esc_html($type['name']); ?>
                            </div>
                            <?php
                        }
                    } ?>
                </div>
                <?php
            } ?>
            <div class="featured__option featured__salary">
                <p><?php _e('Company', 'damigoo-team'); ?>:</p>
                <p>
                    <?php echo esc_html($item['company_name']); ?>
                </p>
            </div>
            <div class="featured__option featured__salary">
                <p><?php _e('Salary', 'damigoo-team'); ?>:</p>
                <p>
                    <?php echo esc_html($item['job_salary']); ?>
                </p>
            </div>
            <div class="featured__option featured__date">
                <p><?php _e('Start Date', 'damigoo-team'); ?>:</p>
                <p>
                    <?php echo esc_html($item['job_start_date']); ?>
                </p>
            </div>
            <div class="featured__option featured__location">
                <p><?php _e('Location', 'damigoo-team'); ?>:</p>
                <p>
                    <?php echo esc_html($item['location_name']); ?>
                </p>
            </div>
        </div>
        <div class="featured__act">
            <a href="<?php echo esc_url($item['url']); ?>" class="btn">
                <?php _e('Apply Now', 'damigoo-team'); ?>
                <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>
    </div>
</div>