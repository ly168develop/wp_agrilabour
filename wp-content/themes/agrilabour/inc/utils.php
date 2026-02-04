<?php
if (!function_exists('get_introduce_template_page')) {
    function get_introduce_template_page($page_template, $fields = ['page_id', 'page_title', 'page_content', 'page_url', 'page_thumbnail_url'])
    {
        $default_fields = ['page_id', 'page_title', 'page_content', 'page_url', 'page_thumbnail_url'];
        $fields = array_unique(array_merge($default_fields, $fields));
        $result = new stdClass();
        foreach ($fields as $field) {
            $result->{$field} = '';
        }
        if ($page_template != '') {
            $data_page = get_data_page_by_page_template($page_template);
            $page_id = $data_page?->ID ?? 0;
            foreach ($fields as $field) {
                switch ($field) {
                    case 'page_id':
                        $result->page_id = $page_id;
                        break;
                    case 'page_title':
                        $result->page_title = $data_page?->post_title;
                        break;
                    case 'page_content':
                        $result->page_content = $data_page?->post_content;
                        break;
                    case 'page_url':
                        $result->page_url = $data_page?->url;
                        break;
                    case 'page_thumbnail_url':
                        $result->thumbnail_url = get_the_post_thumbnail_url($page_id, 'full');
                        break;
                    default:
                        $result->{$field} = get_custom_field_by_post_id($field, $page_id);
                        break;
                }
            }
        }
        return $result;
    }
}
if (!function_exists('get_banner_list')) {
    function get_banner_list()
    {
        $args = array(
            'post_type' => CPT_PAGE['BANNER'],
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'fields' => 'ids',
            'orderby' => 'menu_order',
            'order' => 'ASC'
        );
        $data_ids = get_posts($args);
        $results = [];
        foreach ($data_ids as $post_id) {
            $results[] = [
                'id' => $post_id,
                'title' => get_the_title($post_id),
                'banner_url' => get_the_post_thumbnail_url($post_id, 'full'),
                'url' => get_custom_field_by_post_id('url', $post_id),
                'title' => get_custom_field_by_post_id('title', $post_id),
                'subtitle' => get_custom_field_by_post_id('subtitle', $post_id),
            ];
        }
        return $results;
    }
}
if(!function_exists('get_job_list')){
    function get_job_list($limit, $paged = 1, $user_id = 0)
    {
        $args = [
            'post_type'      => CPT_PAGE['JOB'],
            'post_status'    => ['publish', 'pending', 'draft'],
            'posts_per_page' => max(1, intval($limit)),
            'paged'          => max(1, intval($paged)),
            'orderby'        => 'date',
            'order'          => 'DESC',
            'fields'         => 'ids',
        ];
    
        if ($user_id > 0) {
            $args['author'] = intval($user_id);
        }
    
        $query = new WP_Query($args);
    
        $results = [];
    
        foreach ($query->posts as $post_id) {
            $author_id = get_post_field('post_author', $post_id);
    
            $results[] = [
                'id' => $post_id,
                'url' => get_permalink($post_id),
                'post_title' => get_the_title($post_id),
                'short_description' => get_the_excerpt($post_id)
                    ?: wp_trim_words(get_post_field('post_content', $post_id), 20),
                'image_url' => get_the_post_thumbnail_url($post_id, 'full') ?: NONE_IMAGE,
                'author_thumbnail_url' => get_avatar_url($author_id),
                'post_date' => get_the_date('d/m/Y', $post_id),
            ];
        }
    
        return (object) [
            'data' => $results,
            'pagination' => (object) [
                'current_page' => (int) $paged,
                'per_page' => (int) $limit,
                'total_posts' => (int) $query->found_posts,
                'total_pages' => (int) $query->max_num_pages,
            ],
        ];
    }
}
if (!function_exists('handle_create_job')) {

    add_action('admin_post_create_job', 'handle_create_job');
    add_action('admin_post_nopriv_create_job', 'handle_create_job');

    function handle_create_job()
    {
        if (
            !isset($_POST['create_job_nonce']) ||
            !wp_verify_nonce($_POST['create_job_nonce'], 'create_job_action')
        ) {
            wp_die('Nonce invalid');
        }

        if (!is_user_logged_in()) {
            wp_die('Bạn chưa đăng nhập');
        }

        $job_id = wp_insert_post([
            'post_type'    => 'job_cpt',
            'post_title'   => sanitize_text_field($_POST['job_title'] ?? ''),
            'post_content' => sanitize_textarea_field($_POST['job_description'] ?? ''),
            'post_status'  => 'publish',
            'post_author'  => get_current_user_id(),
        ]);

        if (is_wp_error($job_id)) {
            wp_die($job_id->get_error_message());
        }

        // ===== ACF =====
        update_field('job_salary', sanitize_text_field($_POST['job_salary'] ?? ''), $job_id);
        update_field('job_slot', (int) ($_POST['job_slot'] ?? 0), $job_id);
        update_field('job_required', sanitize_textarea_field($_POST['job_required'] ?? ''), $job_id);
        update_field('job_interest', sanitize_textarea_field($_POST['job_interest'] ?? ''), $job_id);

        // ===== Taxonomy =====
        if (!empty($_POST['job_category'])) {
            wp_set_object_terms($job_id, (int) $_POST['job_category'], 'job_category');
        }
        if (!empty($_POST['job_type'])) {
            wp_set_object_terms($job_id, (int) $_POST['job_type'], 'job_type');
        }
        if (!empty($_POST['job_location'])) {
            wp_set_object_terms($job_id, (int) $_POST['job_location'], 'job_location');
        }

        // 👉 redirect về trang trước
        // wp_redirect(wp_get_referer() ?: home_url());
        // exit;
        wp_send_json_success([
            'job_id' => $job_id
        ]);
    }
}


?>