<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_output_seo_meta')) {
    add_action('wp_head', 'theme_output_seo_meta', 5);
    function theme_output_seo_meta()
    {
        /* ================= HOME ================= */
        if (is_front_page()) {
            theme_seo_render([
                'title' => get_admin_setting_options('setting_seo_title'),
                'description' => get_admin_setting_options('setting_seo_description'),
                'image' => get_admin_setting_options('setting_seo_image'),
                'url' => home_url('/'),
                'type' => 'website',
            ]);
            return;
        }

        /* ================= TAXONOMY ================= */
        if (is_category() || is_tag() || is_tax()) {

            $term = get_queried_object();
            if (!$term || empty($term->term_id)) {
                return;
            }

            theme_seo_render([
                'title' => single_term_title('', false),
                'description' => !empty($term->description)
                    ? wp_strip_all_tags($term->description)
                    : get_admin_setting_options('setting_seo_description'),
                'image' => get_admin_setting_options('setting_seo_image'),
                'url' => get_term_link($term),
                'type' => 'website',
            ]);
            return;
        }

        /* ================= POST TYPE ARCHIVE ================= */
        if (is_post_type_archive()) {

            $pt = get_queried_object();
            if (!$pt || empty($pt->name)) {
                return;
            }

            theme_seo_render([
                'title' => $pt->label,
                'description' => get_admin_setting_options('setting_seo_description'),
                'image' => get_admin_setting_options('setting_seo_image'),
                'url' => get_post_type_archive_link($pt->name),
                'type' => 'website',
            ]);
            return;
        }

        /* ================= SINGLE ================= */
        if (!is_singular()) {
            return;
        }

        $post_id = get_queried_object_id();

        theme_seo_render([
            'title' => get_the_title($post_id),
            'description' => has_excerpt($post_id)
                ? get_the_excerpt($post_id)
                : wp_trim_words(
                    wp_strip_all_tags(get_post_field('post_content', $post_id)),
                    30
                ),
            'image' => has_post_thumbnail($post_id)
                ? get_the_post_thumbnail_url($post_id, 'full')
                : get_admin_setting_options('setting_seo_image_post'),
            'url' => get_permalink($post_id),
            'type' => 'article',
        ]);
    }
}
if (!function_exists('theme_seo_render')) {
    function theme_seo_render(array $args)
    {
        $defaults = [
            'title' => get_bloginfo('name'),
            'description' => '',
            'image' => get_admin_setting_options('setting_seo_image'),
            'url' => home_url('/'),
            'type' => 'website',
        ];

        $data = wp_parse_args($args, $defaults);

        if (empty($data['image'])) {
            return;
        }
        ?>
        <!-- SEO META -->
        <meta name="description" content="<?php echo esc_attr($data['description']); ?>" />

        <meta property="og:title" content="<?php echo esc_attr($data['title']); ?>" />
        <meta property="og:description" content="<?php echo esc_attr($data['description']); ?>" />
        <meta property="og:image" content="<?php echo esc_url($data['image']); ?>" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="630" />
        <meta property="og:url" content="<?php echo esc_url($data['url']); ?>" />
        <meta property="og:type" content="<?php echo esc_attr($data['type']); ?>" />
        <meta property="og:site_name" content="<?php bloginfo('name'); ?>" />
        <!-- /SEO META -->
        <?php
    }
}

if (!function_exists('theme_custom_meta')) {
    add_action('wp_head', 'theme_custom_meta', 6);
    function theme_custom_meta()
    {
        ?>
        <meta name="keywords" content="<?php echo esc_attr(
            get_admin_setting_options('setting_seo_keyword', 'website')
        ); ?>">
        <meta name="author" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
        <?php
        // tracking / analytics (GA, FB, GTM...)
        echo get_admin_setting_options('setting_seo_tracking');
    }
}
