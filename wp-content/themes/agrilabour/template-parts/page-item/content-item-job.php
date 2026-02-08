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
            <div class="featured__option featured__type">
                <?php echo esc_html($item['job_type']); ?>
            </div>
            <div class="featured__option featured__salary">
                <p>Company:</p>
                <p>
                    <?php echo esc_html($item['company_name']); ?>
                </p>
            </div>
            <div class="featured__option featured__salary">
                <p>Salary:</p>
                <p>
                    <?php echo esc_html($item['job_salary']); ?>
                </p>
            </div>
            <div class="featured__option featured__date">
                <p>Start Date:</p>
                <p>
                    <?php echo esc_html($item['job_start_date']); ?>
                </p>
            </div>
            <div class="featured__option featured__location">
                <p>Location:</p>
                <p>
                    <?php echo esc_html($item['location_name']); ?>
                </p>
            </div>
        </div>
        <div class="featured__act">
            <a href="<?php echo esc_url($item['url']); ?>" class="btn">
                Apply Now
                <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>
    </div>
</div>