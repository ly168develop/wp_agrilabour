<?php
$item = $args['item'] ?? null;
$key = $args['key'] ?? 0;

if (empty($item)) {
    return;
}
?>
<div class="news__item" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($key + 1 . '00'); ?>">
    <a href="<?php echo esc_url($item['url']); ?>" class="news__image">
        <img src="<?php echo esc_url($item['image_url']); ?>" alt="<?php echo esc_attr($item['post_title']); ?>">
    </a>
    <div class="news__content">
        <?php
        if (!empty($item['categories']) && is_array($item['categories'])) { ?>
            <span class="news__category">
                <?php echo $item['categories'][0]['name']; ?>
            </span>
            <?php
        } ?>
        <h4 class="news__title">
            <a href="<?php echo esc_url($item['url']); ?>" class="line-3">
                <?php echo esc_html($item['post_title']); ?>
            </a>
        </h4>
        <p class="news__excerpt line-2">
            <?php echo esc_html($item['short_description']); ?>
        </p>
        <div class="news__meta">
            <span>
                <?php echo esc_html($item['post_date']); ?>
            </span>
        </div>
    </div>
</div>