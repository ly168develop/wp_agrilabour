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

?>