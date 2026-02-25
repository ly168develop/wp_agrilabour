<?php
$news = get_random_posts(0, CPT_PAGE['POST'], 4);
$tax = get_all_categories_and_tags();
$categories = (!empty($tax) && is_array($tax)) ? $tax['categories'] : [];
$tags = (!empty($tax) && is_array($tax)) ? $tax['tags'] : [];
?>
<aside class="sidebar">
    <?php echo get_template_part(TEMPLATES_PARTS, 'search-form'); ?>
    <div class="sidebar-box sidebar-category">
        <h3 class="sidebar-title"><?php _e('Categories', 'damigoo-team'); ?></h3>
        <ul class="sidebar-list">
            <?php
            if (!empty($categories) && is_array($categories)) {
                foreach ($categories as $item) { ?>
                    <li class="ps-4">
                        <a href="<?php echo esc_url(get_term_url_by_id($item->term_id)); ?>">
                            <?php echo esc_html($item->name); ?>
                        </a>
                    </li>
                    <?php
                }
            } ?>
        </ul>
    </div>
    <div class="sidebar-box sidebar-post">
        <h3 class="sidebar-title"><?php _e('Related post', 'damigoo-team'); ?></h3>
        <?php
        if (!empty($news) && is_array($news)) {
            foreach ($news as $item) { ?>
                <div class="post-item">
                    <img src="<?php echo esc_url($item['thumbnail']); ?>" alt="<?php echo esc_attr($item['title']); ?>">
                    <div class="post-info">
                        <div class="line-2">
                            <a href="<?php echo esc_url($item['url']); ?>">
                                <?php echo esc_html($item['title']); ?>
                            </a>
                        </div>
                        <span>
                            <?php echo esc_html(format_date($item['post_date'], 'd/m/Y')); ?>
                        </span>
                    </div>
                </div>
                <?php
            }
        } ?>
    </div>
    <div class="sidebar-box sidebar-category">
        <h3 class="sidebar-title"><?php _e('Tags', 'damigoo-team'); ?></h3>
        <ul class="sidebar-list">
            <?php
            if (!empty($tags) && is_array($tags)) {
                foreach ($tags as $item) { ?>
                    <li>
                        <a href="<?php echo esc_url(get_term_url_by_id($item->term_id, 'post_tag')); ?>">
                            <?php echo esc_html($item->name); ?>
                        </a>
                    </li>
                    <?php
                }
            } ?>
        </ul>
    </div>
</aside>