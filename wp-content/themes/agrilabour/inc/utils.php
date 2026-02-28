<?php
if (!function_exists('get_introduce_template_page')) {
    function get_introduce_template_page($page_template, $fields = ['page_id', 'page_title', 'page_content', 'page_url', 'page_thumbnail_url', 'title', 'subtitle'])
    {
        $default_fields = ['page_id', 'page_title', 'page_content', 'page_url', 'page_thumbnail_url', 'title', 'subtitle'];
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
                'subtitle' => get_the_excerpt($post_id),
                'banner_url' => get_the_post_thumbnail_url($post_id, 'full'),
                'banner_video_url' => get_custom_field_by_post_id('banner_video_url', $post_id),
            ];
        }
        return $results;
    }
}

if (!function_exists('get_team_list')) {
    function get_team_list()
    {
        $args = array(
            'post_type' => CPT_PAGE['TEAM'],
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'orderby' => 'menu_order',
            'order' => 'ASC'
        );
        $data_ids = get_posts($args);
        $results = [];
        foreach ($data_ids as $post_id) {
            $results[] = [
                'id' => $post_id,
                'url' => get_permalink($post_id),
                'title' => get_the_title($post_id),
                'subtitle' => get_the_excerpt($post_id),
                'banner_url' => get_the_post_thumbnail_url($post_id, 'medium'),
                'socials' => get_custom_field_by_post_id('socials', $post_id),
            ];
        }
        return $results;
    }
}

if (!function_exists('get_location_list')) {
    function get_location_list()
    {
        $args = array(
            'post_type' => CPT_PAGE['LOCATION'],
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'orderby' => 'menu_order',
            'order' => 'ASC'
        );
        $data_ids = get_posts($args);
        $results = [];
        foreach ($data_ids as $post_id) {
            $banner_url = get_the_post_thumbnail_url($post_id, 'medium');
            $banner_url = $banner_url != '' ? $banner_url : NONE_IMAGE;
            $results[] = [
                'id' => $post_id,
                'url' => get_permalink($post_id),
                'title' => get_the_title($post_id),
                'subtitle' => get_the_excerpt($post_id),
                'banner_url' => $banner_url,
            ];
        }
        return $results;
    }
}

if (!function_exists('get_job_tax_list')) {
    function get_job_tax_list($tax_name)
    {
        if (empty($tax_name)) {
            return [];
        }
        $data = get_all_custom_taxonomies_terms([CPT_PAGE['JOB']]);
        if (
            empty($data) ||
            !is_array($data) ||
            !isset($data[$tax_name])
        ) {
            return [];
        }

        if (function_exists('pll_current_language')) {
            $current_lang = pll_current_language();

            $data[$tax_name] = array_filter($data[$tax_name], function ($term) use ($current_lang) {
                return pll_get_term_language($term->term_id) === $current_lang;
            });
        }

        return $data[$tax_name];
    }
}

if (!function_exists('get_job_list')) {
    function get_job_list($limit, $paged = 1, $filters = [], $meta_filters = [], $keyword = '')
    {
        $args = [
            'post_type' => CPT_PAGE['JOB'],
            'post_status' => 'publish',
            'posts_per_page' => max(1, (int) $limit),
            'paged' => max(1, (int) $paged),
            'orderby' => 'date',
            'order' => 'DESC',
            'fields' => 'ids',
        ];

        if (!empty($keyword)) {
            $args['s'] = sanitize_text_field($keyword);
        }

        /**
         * =========================
         * POLYLANG – FILTER LANGUAGE
         * =========================
         */
        if (function_exists('pll_current_language')) {
            $args['lang'] = pll_current_language();
        }

        /**
         * =========================
         * TAX QUERY (category, type…)
         * =========================
         */
        if (!empty($filters)) {
            $tax_query = ['relation' => 'AND'];

            foreach ($filters as $taxonomy => $terms) {
                if (!taxonomy_exists($taxonomy) || empty($terms)) {
                    continue;
                }

                // Map term theo Polylang nếu cần
                if (function_exists('pll_get_term')) {
                    $terms = array_map(
                        fn($id) => pll_get_term((int) $id, pll_current_language()) ?: (int) $id,
                        (array) $terms
                    );
                }

                $tax_query[] = [
                    'taxonomy' => $taxonomy,
                    'field' => 'term_id',
                    'terms' => array_map('intval', (array) $terms),
                ];
            }

            if (count($tax_query) > 1) {
                $args['tax_query'] = $tax_query;
            }
        }

        /**
         * =========================
         * META QUERY (ACF Post Object – LOCATION)
         * =========================
         */
        if (!empty($meta_filters)) {
            $meta_query = ['relation' => 'AND'];

            foreach ($meta_filters as $meta_key => $values) {
                if (empty($values)) {
                    continue;
                }

                // ACF Post Object → cần map Polylang
                if ($meta_key === 'job_location') {
                    $values = pll_map_post_ids((array) $values);
                }

                $sub_query = ['relation' => 'OR'];

                foreach ((array) $values as $val) {
                    $sub_query[] = [
                        'key' => 'job_location',
                        'value' => (string) (int) $val,
                        'compare' => 'LIKE',
                    ];
                }

                if (count($sub_query) > 1) {
                    $meta_query[] = $sub_query;
                }
            }

            if (count($meta_query) > 1) {
                $args['meta_query'] = $meta_query;
            }
        }
        /**
         * =========================
         * FORCE FILTER job_status = open
         * =========================
         */
        if (empty($args['meta_query'])) {
            $args['meta_query'] = [];
        }

        $args['meta_query'][] = [
            'key' => 'job_status',
            'value' => 'open',
            'compare' => '=',
        ];

        /**
         * =========================
         * QUERY
         * =========================
         */
        $query = new WP_Query($args);
        $results = [];

        foreach ($query->posts as $post_id) {
            $author_id = get_post_field('post_author', $post_id);
            $job_category = get_categories_by_post_id($post_id, 'job_category');
            $job_type = get_categories_by_post_id($post_id, 'job_type');
            $company_name = get_custom_field_by_post_id('company', 'user_' . $author_id) ?? '';
            $location_id = get_custom_field_by_post_id('job_location', $post_id) ?? 0;
            $location_name = get_acf_post_titles($location_id);
            $results[] = [
                'id' => $post_id,
                'url' => get_permalink($post_id),
                'post_title' => get_the_title($post_id),
                'short_description' => get_the_excerpt($post_id)
                    ?: wp_trim_words(get_post_field('post_content', $post_id), 20),
                'image_url' => get_the_post_thumbnail_url($post_id, 'full') ?: NONE_IMAGE,
                'author_thumbnail_url' => get_avatar_url($author_id),
                'post_date' => get_the_date('d/m/Y', $post_id),

                'job_salary' => get_custom_field_by_post_id('job_salary', $post_id),
                'job_slot' => get_custom_field_by_post_id('job_slot', $post_id),
                'job_start_date' => get_custom_field_by_post_id('job_start_date', $post_id),

                'job_category' => $job_category[0]['name'] ?? '',
                'job_type' => $job_type,
                'company_name' => $company_name,
                'location_name' => $location_name,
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
    function get_acf_post_titles($field_value): string
    {
        if (empty($field_value)) {
            return '';
        }

        $ids = [];

        $items = is_array($field_value) ? $field_value : [$field_value];

        foreach ($items as $item) {
            if (is_object($item) && isset($item->ID)) {
                $ids[] = (int) $item->ID;
            } elseif (is_numeric($item)) {
                $ids[] = (int) $item;
            }
        }

        if (empty($ids)) {
            return '';
        }

        return implode(', ', array_map('get_the_title', $ids));
    }
}
if (!function_exists('get_related_jobs')) {
    function get_related_jobs($post_id, $limit = 3)
    {
        if (!$post_id)
            return [];

        $terms = wp_get_post_terms($post_id, 'job_category', ['fields' => 'ids']);
        $args = [
            'post_type' => CPT_PAGE['JOB'],
            'post_status' => 'publish',
            'posts_per_page' => $limit,
            'post__not_in' => [$post_id],
            'orderby' => 'date',
            'order' => 'DESC',
            'fields' => 'ids',
        ];

        // Polylang
        if (function_exists('pll_current_language')) {
            $args['lang'] = pll_current_language();
        }

        // Filter theo category
        if (!empty($terms)) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'job_category',
                    'field' => 'term_id',
                    'terms' => $terms,
                ]
            ];
        }

        // job_status = open
        $args['meta_query'] = [
            [
                'key' => 'job_status',
                'value' => 'open',
                'compare' => '='
            ]
        ];

        $query = new WP_Query($args);
        $results = [];

        foreach ($query->posts as $id) {
            $author_id = get_post_field('post_author', $id);
            $job_category = get_categories_by_post_id($id, 'job_category');
            $job_type = get_categories_by_post_id($id, 'job_type');
            $company_name = get_custom_field_by_post_id('company', 'user_' . $author_id) ?? '';
            $location_id = get_custom_field_by_post_id('job_location', $id) ?? 0;
            $location_name = get_acf_post_titles($location_id);

            $results[] = [
                'id' => $id,
                'url' => get_permalink($id),
                'post_title' => get_the_title($id),
                'short_description' => get_the_excerpt($id)
                    ?: wp_trim_words(get_post_field('post_content', $id), 20),
                'image_url' => get_the_post_thumbnail_url($id, 'full') ?: NONE_IMAGE,
                'author_thumbnail_url' => get_avatar_url($author_id),
                'post_date' => get_the_date('d/m/Y', $id),

                'job_salary' => get_custom_field_by_post_id('job_salary', $id),
                'job_slot' => get_custom_field_by_post_id('job_slot', $id),
                'job_start_date' => get_custom_field_by_post_id('job_start_date', $id),

                'job_category' => $job_category[0]['name'] ?? '',
                'job_type' => $job_type,
                'company_name' => $company_name,
                'location_name' => $location_name,
            ];
        }

        return $results;
    }
}

if (!function_exists('get_job_list_current_user')) {
    function get_job_list_current_user($limit, $paged = 1, $user_id = 0)
    {
        $args = [
            'post_type' => CPT_PAGE['JOB'],
            'post_status' => ['publish', 'pending', 'draft'],
            'posts_per_page' => max(1, intval($limit)),
            'paged' => max(1, intval($paged)),
            'orderby' => 'date',
            'order' => 'DESC',
            'fields' => 'ids',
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
                'job_start_date' => get_custom_field_by_post_id('job_start_date', $post_id),
                'job_status' => get_custom_field_by_post_id('job_status', $post_id),
                'application_start_date' => get_custom_field_by_post_id('job_application_start_date', $post_id),
                'application_end_date' => get_custom_field_by_post_id('job_application_end_date', $post_id),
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

if (!function_exists('get_total_job')) {
    function get_total_job($user_id = 0)
    {
        $post_type = CPT_PAGE['JOB'] ?? 'post';
        if (!empty($user_id)) {
            return (int) count_user_posts($user_id, $post_type, true);
        }
        $counts = wp_count_posts($post_type);
        if (!$counts) {
            return 0;
        }
        return (int) array_sum((array) $counts);
    }
}

if (!function_exists('get_total_apply_jobs')) {
    function get_total_apply_jobs($employer_id = 0)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'apply_jobs';
        if (!empty($employer_id)) {
            $sql = $wpdb->prepare(
                "SELECT COUNT(*) FROM {$table} WHERE employer_id = %d",
                $employer_id
            );
        } else {
            $sql = "SELECT COUNT(*) FROM {$table}";
        }
        return (int) $wpdb->get_var($sql);
    }
}

if (!function_exists('get_job_detail')) {
    function get_job_detail($post_id, $user_id = 0)
    {
        $post_id = intval($post_id);
        if ($post_id <= 0) {
            return null;
        }

        $post = get_post($post_id);

        if (!$post) {
            return null;
        }

        if ($post->post_type !== CPT_PAGE['JOB']) {
            return null;
        }

        if ($post->post_status !== 'publish') {
            return null;
        }

        if ($user_id > 0 && (int) $post->post_author !== (int) $user_id) {
            return null;
        }

        return (object) [
            'id' => $post_id,
            'employer_id' => $post->post_author,
            'post_title' => get_the_title($post_id),
            'content' => apply_filters('the_content', $post->post_content),
            'job_salary' => get_custom_field_by_post_id('job_salary', $post_id),
            'job_slot' => get_custom_field_by_post_id('job_slot', $post_id),
            'location_ids' => get_custom_field_by_post_id('job_location', $post_id) ?? [],
            'job_start_date' => get_custom_field_by_post_id('job_start_date', $post_id),
            'job_status' => get_custom_field_by_post_id('job_status', $post_id),
            'application_start_date' => get_custom_field_by_post_id('job_application_start_date', $post_id),
            'application_end_date' => get_custom_field_by_post_id('job_application_end_date', $post_id),
            'job_category' => get_categories_by_post_id($post_id, 'job_category'),
            'job_type' => get_categories_by_post_id($post_id, 'job_type'),
        ];
    }
}

if (!function_exists('handle_create_job')) {
    add_action('admin_post_create_job', 'handle_create_job');
    function handle_create_job()
    {
        if (
            !isset($_POST['create_job_nonce']) ||
            !wp_verify_nonce($_POST['create_job_nonce'], 'create_job_action')
        ) {
            WP_Flash_Message::set('Nonce invalid.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        if (!is_user_logged_in()) {
            WP_Flash_Message::set('You have to login first.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        $company = get_company_infor();

        if (!$company) {
            WP_Flash_Message::set('You have to enter your company first.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        $job_id = wp_insert_post([
            'post_type' => CPT_PAGE['JOB'],
            'post_title' => sanitize_text_field($_POST['job_title'] ?? ''),
            'post_content' => wp_kses_post($_POST['job_description'] ?? ''),
            'post_status' => 'publish',
            'post_author' => get_current_user_id(),
        ]);

        if (is_wp_error($job_id)) {
            wp_die($job_id->get_error_message());
        }

        // ===== ACF =====
        update_field('job_salary', sanitize_text_field($_POST['job_salary'] ?? ''), $job_id);
        update_field('job_slot', (int) ($_POST['job_slot'] ?? 0), $job_id);
        update_field('job_company', $company?->id, $job_id);
        update_field('job_status', sanitize_text_field($_POST['job_status'] ?? ''), $job_id);

        if (!empty($_POST['job_start_date'])) {
            $job_start_date = str_replace('-', '', sanitize_text_field($_POST['job_start_date']));
            update_field('job_start_date', $job_start_date, $job_id);
        }
        if (!empty($_POST['application_start_date'])) {
            $job_application_start_date = str_replace('-', '', sanitize_text_field($_POST['application_start_date']));
            update_field('job_application_start_date', $job_application_start_date, $job_id);
        }
        if (!empty($_POST['application_end_date'])) {
            $job_application_end_date = str_replace('-', '', sanitize_text_field($_POST['application_end_date']));
            update_field('job_application_end_date', $job_application_end_date, $job_id);
        }

        // ===== Taxonomy =====
        if (!empty($_POST['job_category'])) {
            // wp_set_object_terms($job_id, (int) $_POST['job_category'], 'job_category');
            $categories = array_map('intval', (array) $_POST['job_category']);
            wp_set_object_terms($job_id, $categories, 'job_category');
        }
        if (!empty($_POST['job_type'])) {
            // wp_set_object_terms($job_id, (int) $_POST['job_type'], 'job_type');
            $types = array_map('intval', (array) $_POST['job_type']);
            wp_set_object_terms($job_id, $types, 'job_type');
        }
        if (!empty($_POST['job_location'])) {
            $locations = array_map('intval', (array) ($_POST['job_location'] ?? []));
            update_post_meta($job_id, 'job_location', $locations);
        }

        WP_Flash_Message::set('Created successfully.', 'success');
        wp_safe_redirect(wp_get_referer());
        exit;
    }
}

if (!function_exists('handle_update_job')) {
    add_action('admin_post_update_job', 'handle_update_job');
    function handle_update_job()
    {
        if (
            !isset($_POST['update_job_nonce']) ||
            !wp_verify_nonce($_POST['update_job_nonce'], 'update_job_action')
        ) {
            WP_Flash_Message::set('Nonce invalid.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        if (!is_user_logged_in()) {
            WP_Flash_Message::set('You have to login first.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        // check post_author
        $inp_job_id = intval($_POST['job_id'] ?? 0);
        if ($inp_job_id === 0) {
            WP_Flash_Message::set('Updated failed.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }
        $job = get_job_detail($inp_job_id, get_current_user_id());
        $job_id = $job?->id ?? 0;

        if ($job_id === 0) {
            WP_Flash_Message::set('Updated failed.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        wp_update_post([
            'ID' => $job_id,
            'post_title' => sanitize_text_field($_POST['job_title'] ?? ''),
            'post_content' => wp_kses_post($_POST['job_description'] ?? ''),
            'post_name' => sanitize_title($_POST['job_title'] ?? ''),
        ]);

        // ===== ACF =====
        update_field('job_salary', sanitize_text_field($_POST['job_salary'] ?? ''), $job_id);
        update_field('job_slot', (int) ($_POST['job_slot'] ?? 0), $job_id);
        update_field('job_status', sanitize_text_field($_POST['job_status'] ?? 'Draft'), $job_id);
        if (!empty($_POST['job_start_date'])) {
            $job_start_date = str_replace('-', '', sanitize_text_field($_POST['job_start_date']));
            update_field('job_start_date', $job_start_date, $job_id);
        }
        if (!empty($_POST['application_start_date'])) {
            $job_application_start_date = str_replace('-', '', sanitize_text_field($_POST['application_start_date']));
            update_field('job_application_start_date', $job_application_start_date, $job_id);
        }
        if (!empty($_POST['application_end_date'])) {
            $job_application_end_date = str_replace('-', '', sanitize_text_field($_POST['application_end_date']));
            update_field('job_application_end_date', $job_application_end_date, $job_id);
        }

        // ===== Taxonomy =====
        if (!empty($_POST['job_category'])) {
            $categories = array_map('intval', (array) $_POST['job_category']);
            wp_set_object_terms($job_id, $categories, 'job_category');
        }
        if (!empty($_POST['job_type'])) {
            $types = array_map('intval', (array) $_POST['job_type']);
            wp_set_object_terms($job_id, $types, 'job_type');
        }
        if (!empty($_POST['job_location'])) {
            $locations = array_map('intval', (array) ($_POST['job_location'] ?? []));
            update_post_meta($job_id, 'job_location', $locations);
        }

        WP_Flash_Message::set('Updated successfully.', 'success');
        wp_safe_redirect(wp_get_referer());
        exit;
    }
}

if (!function_exists('handle_delete_job')) {
    add_action('admin_post_delete_job', 'handle_delete_job');
    function handle_delete_job()
    {
        if (
            !isset($_POST['nonce']) ||
            !wp_verify_nonce($_POST['nonce'], 'delete_job_action')
        ) {
            WP_Flash_Message::set('Nonce invalid.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        if (!is_user_logged_in()) {
            WP_Flash_Message::set('You have to login first.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        $inp_job_id = intval($_POST['id'] ?? 0);
        if ($inp_job_id === 0) {
            WP_Flash_Message::set('Deleted failed.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }
        $job = get_job_detail($inp_job_id, get_current_user_id());
        $job_id = $job?->id ?? 0;
        wp_delete_post($job_id, true);
        WP_Flash_Message::set('Deleted successfully.', 'success');
        wp_safe_redirect(wp_get_referer());
        exit;
    }
}

if (!function_exists('get_news_list')) {
    function get_news_list($limit, $paged = 1, $term_id = 0, $keyword = '')
    {
        $args = array(
            'post_type' => CPT_PAGE['POST'],
            'post_status' => 'publish',
            'posts_per_page' => intval($limit),
            'paged' => max(1, intval($paged)),
            'fields' => 'ids',
            'orderby' => 'date',
            'order' => 'DESC',
        );
        if (!empty($keyword)) {
            $args['s'] = sanitize_text_field($keyword);
        }
        if (!empty($term_id) && intval($term_id) > 0) {
            $args['tax_query'] = [
                'relation' => 'OR',
                [
                    'taxonomy' => 'category',
                    'field' => 'term_id',
                    'terms' => intval($term_id),
                ],
                [
                    'taxonomy' => 'post_tag',
                    'field' => 'term_id',
                    'terms' => intval($term_id),
                ],
            ];
        }
        $query = new WP_Query($args);
        $results = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();
                $author_id = get_post_field('post_author', $post_id);
                $terms = get_the_terms($post_id, 'category');
                $categories = [];
                if (!empty($terms) && !is_wp_error($terms)) {
                    $categories = array_values(array_map(function ($term) {
                        return [
                            'term_id' => $term->term_id,
                            'name' => $term->name,
                            'slug' => $term->slug,
                            'count' => $term->count,
                            'url' => get_term_link($term),
                        ];
                    }, array_filter($terms, function ($term) {
                        return $term->slug !== 'uncategorized';
                    })));
                }
                $results[] = [
                    'id' => $post_id,
                    'url' => get_permalink($post_id),
                    'post_title' => get_the_title($post_id),
                    'short_description' => get_the_excerpt($post_id),
                    'image_url' => get_the_post_thumbnail_url($post_id, 'full') ?: NONE_IMAGE,
                    'author_name' => get_the_author_meta('display_name', $author_id),
                    'author_thumbnail_url' => get_avatar_url($author_id),
                    'post_date' => get_the_date('d/m/Y', $post_id),
                    'comment_count' => get_comments_number($post_id),
                    'categories' => $categories
                ];
            }
            wp_reset_postdata();
        }
        $pagination = (object) [
            'current_page' => (int) $paged,
            'per_page' => (int) $limit,
            'total_posts' => (int) $query->found_posts,
            'total_pages' => (int) $query->max_num_pages,
        ];
        return (object) [
            'data' => $results,
            'pagination' => $pagination
        ];
    }
}

if (!function_exists('get_company_infor')) {
    function get_company_infor($user_id = 0)
    {
        if ($user_id > 0) {
            $current_user_id = $user_id;
        } else {
            $current_user_id = get_current_user_id();
        }
        if (!$current_user_id) {
            return null;
        }

        $companies = get_posts([
            'post_type' => CPT_PAGE['COMPANY'],
            'author' => $current_user_id,
            'posts_per_page' => 1,
            'post_status' => 'any',
        ]);

        if (empty($companies)) {
            return null;
        }

        $company = $companies[0];

        return (object) [
            'id' => $company->ID,
            'title' => $company->post_title,
            'author' => $company->post_author,
            'content' => $company->post_content,
            'url' => $company->post_excerpt,
        ];
    }
}

if (!function_exists('update_infor_user')) {
    add_action('admin_post_update_infor_user', 'handle_update_infor_user');
    function handle_update_infor_user()
    {
        if (
            !isset($_POST['update_infor_user_nonce']) ||
            !wp_verify_nonce($_POST['update_infor_user_nonce'], 'update_infor_user_action')
        ) {
            WP_Flash_Message::set('Nonce invalid.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        if (!is_user_logged_in()) {
            WP_Flash_Message::set('You have to login first.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        $current_user_id = get_current_user_id();

        if (!current_user_can('edit_user', $current_user_id)) {
            WP_Flash_Message::set('Permission denied.', 'error');
            wp_safe_redirect(wp_get_referer());
            exit;
        }

        $user_display_name = sanitize_text_field($_POST['user_display_name'] ?? '');
        $user_description = wp_kses_post($_POST['user_description'] ?? '');

        $user = get_current_user_information();
        if ($user['is_employer']) {
            $company = get_company_infor();
            $company_name = sanitize_text_field($_POST['employeer_company'] ?? '');
            $company_desc = sanitize_textarea_field($_POST['employeer_company_description'] ?? '');
            $company_url = sanitize_textarea_field($_POST['employeer_company_url'] ?? '');

            if (empty($company)) {
                wp_insert_post([
                    'post_type' => CPT_PAGE['COMPANY'],
                    'post_title' => $company_name,
                    'post_content' => $company_desc,
                    'post_excerpt' => $company_url,
                    'post_status' => 'publish',
                    'post_author' => $current_user_id,
                ]);
            }

            if (!(int) $company->author !== $current_user_id) {
                wp_update_post([
                    'ID' => $company->id,
                    'post_title' => $company_name,
                    'post_name' => sanitize_title($company_name),
                    'post_content' => $company_desc,
                    'post_excerpt' => $company_url,
                ]);
            }
        } else {
            upload_user_file_to_acf(
                'user_cv_file',
                $current_user_id,
                'cv_file'
            );
        }

        // ACF
        update_acf_if_exists('phone_number', 'user_phone_number', 'user_' . $current_user_id);
        update_acf_if_exists('address', 'user_address', 'user_' . $current_user_id);
        update_acf_if_exists('date_of_birth', 'user_birth', 'user_' . $current_user_id);
        update_acf_if_exists('gender', 'user_gender', 'user_' . $current_user_id);

        wp_update_user([
            'ID' => $current_user_id,
            'display_name' => $user_display_name,
            'description' => $user_description,
        ]);

        WP_Flash_Message::set('Updated successfully.', 'success');
        wp_safe_redirect(wp_get_referer());
        exit;
    }
}

if (!function_exists('get_current_user_information')) {
    function get_current_user_information()
    {
        if (!is_user_logged_in()) {
            return null;
        }

        $user_id = get_current_user_id();
        $user = get_userdata($user_id);

        if (!$user) {
            return null;
        }

        return [
            'ID' => $user->ID,
            'username' => $user->user_login,
            'email' => $user->user_email,
            'display_name' => $user->display_name,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'description' => $user->description,
            'role' => $user->roles[0] ?? '',
            'is_employer' => current_user_can('administrator') || current_user_can('employer'),
            'phone' => get_custom_field_by_post_id('phone_number', 'user_' . $user_id) ?? '',
            'address' => get_custom_field_by_post_id('address', 'user_' . $user_id) ?? '',
            'birth' => get_custom_field_by_post_id('date_of_birth', 'user_' . $user_id) ?? '',
            'gender' => get_custom_field_by_post_id('gender', 'user_' . $user_id) ?? '',
            'company' => get_company_infor() ?? '',
        ];
    }
}

if (!function_exists('get_employer_infor')) {
    function get_employer_infor($user_id = 0)
    {
        if ($user_id === 0) {
            return null;
        }
        $user = get_user_by('id', $user_id);
        if (!$user) {
            return null;
        }
        return [
            'id' => $user->ID,
            'name' => $user->display_name,
            'email' => $user->user_email,
            'phone' => get_custom_field_by_post_id('phone_number', 'user_' . $user_id),
            'address' => get_custom_field_by_post_id('address', 'user_' . $user_id),
            'company' => get_custom_field_by_post_id('company', 'user_' . $user_id),
            'company_url' => get_custom_field_by_post_id('company_url', 'user_' . $user_id),
        ];
    }
}

if (!function_exists('require_page_access')) {
    function require_page_access($page, $roles = [])
    {
        if (!is_user_logged_in() || !is_page($page)) {
            WP_Flash_Message::set('You do not have permission to access this page.', 'error');
            wp_redirect(home_url('/'));
            exit;
        }

        if (empty($roles)) {
            return;
        }

        $roles = (array) $roles;

        foreach ($roles as $role) {
            if (current_user_can($role)) {
                return;
            }
        }

        WP_Flash_Message::set('You do not have permission to access this page.', 'error');
        wp_redirect(home_url('/'));
        exit;
    }
}

if (!function_exists('create_apply_the_job')) {
    add_action('wp_ajax_apply_the_job', 'create_apply_the_job');
    function create_apply_the_job()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'apply_jobs';

        $candidate_id = intval($_POST['candidate_id'] ?? 0);
        $employer_id = intval($_POST['employer_id'] ?? 0);
        $job_id = intval($_POST['job_id'] ?? 0);

        if ($candidate_id === $employer_id) {
            echo return_json_result(false, 'Application failed. You are the employer of this job.');
            wp_die();
        }

        $inserted = $wpdb->insert(
            $table_name,
            [
                'candidate_id' => $candidate_id,
                'employer_id' => $employer_id,
                'job_id' => $job_id,
                'status' => 'applied',
                'experience' => sanitize_text_field($_POST['apply_experience_level'] ?? ''),
                'resume_url' => esc_url_raw($_POST['apply_resume'] ?? ''),
                'most_recent_job' => sanitize_text_field($_POST['apply_recent_job'] ?? ''),
                'has_license' => sanitize_text_field($_POST['apply_license'] ?? ''),
                'physically_fit' => !empty($_POST['apply_physical_fitness']) ? 1 : 0,
                'start_work_date' => sanitize_text_field($_POST['apply_start_date'] ?? ''),
                'can_work_shifts' => !empty($_POST['apply_shift_work']) ? 1 : 0,
                'willing_overtime' => !empty($_POST['apply_overtime']) ? 1 : 0,
                'created_at' => current_time('mysql')
            ],
            [
                '%d',
                '%d',
                '%d',
                '%s',
                '%s',
                '%s',
                '%s',
                '%s',
                '%d',
                '%s',
                '%d',
                '%d',
                '%s'
            ]
        );

        if ($inserted === false) {
            // Nếu bị duplicate (đã apply rồi)
            if (strpos($wpdb->last_error, 'Duplicate entry') !== false) {
                echo return_json_result(false, 'You have already applied for this job.');
                wp_die();
            }
            echo return_json_result(false, $wpdb->last_error);
            wp_die();
        }
        echo return_json_result(true, 'You have successfully applied for this position.');
        wp_die();
    }
}

if (!function_exists('get_applications')) {
    function get_applications($user_id, $type = 'employer', $id = 0)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'apply_jobs';
        $where = '';
        $params = [];
        if ($type === 'candidate') {
            $where = 'candidate_id = %d';
            $params[] = $user_id;
        } else {
            $where = 'employer_id = %d';
            $params[] = $user_id;
        }
        if (!empty($id)) {
            $where .= ' AND id = %d';
            $params[] = $id;
        }
        $sql = "SELECT * FROM $table_name WHERE $where ORDER BY created_at DESC";
        $results = $wpdb->get_results(
            $wpdb->prepare($sql, ...$params)
        );
        if (!$results) {
            return [];
        }
        foreach ($results as &$row) {
            $row->job_title = get_the_title($row->job_id ?? 0);

            $candidate = get_userdata($row->candidate_id ?? 0);
            $row->candidate_name = ($candidate && $candidate->display_name) ? $candidate->display_name : '';
            $row->candidate_email = ($candidate && $candidate->user_email) ? $candidate->user_email : '';
            $row->candidate_phone = get_custom_field_by_post_id('phone_number', 'user_' . $row->candidate_id);
            $row->candidate_address = get_custom_field_by_post_id('address', 'user_' . $row->candidate_id);
            $row->candidate_birth = get_custom_field_by_post_id('date_of_birth', 'user_' . $row->candidate_id);
            $row->cv_file = get_custom_field_by_post_id('cv_file', 'user_' . $row->candidate_id);

            $employer = get_userdata($row->employer_id ?? 0);
            $row->employer_name = ($employer && $employer->display_name) ? $employer->display_name : '';
            $row->employer_email = ($employer && $employer->user_email) ? $employer->user_email : '';
            $row->employer_phone = get_custom_field_by_post_id('phone_number', 'user_' . $row->employer_id);
            $row->employer_address = get_custom_field_by_post_id('address', 'user_' . $row->employer_id);
            $row->company = get_custom_field_by_post_id('company', 'user_' . $row->employer_id);
            $row->company_url = get_custom_field_by_post_id('company_url', 'user_' . $row->employer_id);
        }
        return $results;
    }
}

if (!function_exists('handle_delete_application')) {
    add_action('wp_ajax_delete_the_application', 'handle_delete_application');
    function handle_delete_application()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'apply_jobs';

        if (!is_user_logged_in()) {
            echo return_json_result(false, 'You have to login first.');
            wp_die();
        }

        $inp_application_id = intval($_POST['id'] ?? 0);
        if ($inp_application_id <= 0) {
            echo return_json_result(false, 'Invalid application id.');
            wp_die();
        }

        $user = get_userdata(get_current_user_id());
        if (!$user) {
            echo return_json_result(false, 'User not found.');
            wp_die();
        }

        $roles = (array) $user->roles;

        $where_sql = '';
        if (in_array('candidate', $roles, true)) {
            $where_sql = 'candidate_id = %d';
        } elseif (in_array('administrator', $roles, true)) {
            $where_sql = 'employer_id = %d';
        } elseif (in_array('employer', $roles, true)) {
            $where_sql = 'employer_id = %d';
        } else {
            echo return_json_result(false, 'Permission denied.');
            wp_die();
        }

        $deleted = $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$table_name}
             WHERE id = %d AND {$where_sql}
             LIMIT 1",
                $inp_application_id,
                get_current_user_id()
            )
        );

        if (!$deleted) {
            echo return_json_result(false, 'Delete failed or permission denied.');
            wp_die();
        }
        echo return_json_result(true, 'Deleted successfully.');
        wp_die();
    }
}

if (!function_exists('handle_update_status_application')) {
    add_action('wp_ajax_update_status_application', 'handle_update_status_application');
    function handle_update_status_application()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'apply_jobs';

        if (!is_user_logged_in()) {
            echo return_json_result(false, 'You have to login first.');
            wp_die();
        }

        $inp_application_id = intval($_POST['id'] ?? 0);
        if ($inp_application_id <= 0) {
            echo return_json_result(false, 'Invalid application id.');
            wp_die();
        }

        // ===== Validate status =====
        $status = sanitize_text_field($_POST['status'] ?? '');

        if (!in_array($status, APP_STATUS, true)) {
            echo return_json_result(false, 'Invalid application status.');
            wp_die();
        }

        // ===== Check user =====
        $user_id = get_current_user_id();
        $user = get_userdata($user_id);

        if (!$user) {
            echo return_json_result(false, 'User not found.');
            wp_die();
        }

        $roles = (array) $user->roles;

        // ===== Permission condition =====
        $where_sql = '';
        if (in_array('candidate', $roles, true)) {
            $where_sql = 'candidate_id = %d';
        } elseif (in_array('administrator', $roles, true) || in_array('employer', $roles, true)) {
            $where_sql = 'employer_id = %d';
        } else {
            echo return_json_result(false, 'Permission denied.');
            wp_die();
        }

        // ===== Update status =====
        $updated = $wpdb->query(
            $wpdb->prepare(
                "UPDATE {$table_name}
             SET status = %s
             WHERE id = %d AND {$where_sql}
             LIMIT 1",
                $status,
                $inp_application_id,
                $user_id
            )
        );

        if ($updated === false) {
            echo return_json_result(false, 'Update failed or permission denied.');
            wp_die();
        }

        echo return_json_result(true, 'Status updated successfully.');
        wp_die();
    }
}
function menu_active($slug)
{
    return strpos($_SERVER['REQUEST_URI'], $slug) !== false ? 'active' : '';
}

if (!function_exists('is_user_candidate')) {
    function is_user_candidate($user_id = 0)
    {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        if (!$user_id) {
            return false;
        }
        $user = get_userdata($user_id);
        if (!$user) {
            return false;
        }
        return in_array('candidate', (array) $user->roles, true);
    }
}

if (!function_exists('is_user_employer')) {
    function is_user_employer($user_id = 0)
    {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        if (!$user_id) {
            return false;
        }
        $user = wp_get_current_user();

        return in_array('employer', $user->roles, true)
            || in_array('administrator', $user->roles, true);
    }
}