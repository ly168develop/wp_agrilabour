<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * asign data for insert, update
 * @param array $tbl_structure
 * @param array $data
 * @return string|boolean
 */
if (!function_exists('assign_data')) {
    function assign_data($tbl_structure, $data)
    {
        if (!$tbl_structure || !$data)
            return;
        $data = convert_object_to_array($data);
        foreach ($tbl_structure as $key => $val) {
            if (isset($data[$key])) {
                $tbl_structure[$key] = trim($data[$key]);
                if (is_blank($tbl_structure[$key])) {
                    $tbl_structure[$key] = $val;
                }
            } else {
                unset($tbl_structure[$key]);
            }
        }
        return $tbl_structure;
    }
}

if (!function_exists('convert_object_to_array')) {
    function convert_object_to_array($data)
    {
        if (is_object($data)) {
            $data = get_object_vars($data);
        }
        if (is_array($data)) {
            return $data;
        } else {
            return $data;
        }
    }
}

if (!function_exists('convert_array_to_object')) {
    function convert_array_to_object($data)
    {
        if (is_array($data)) {
            return (object) array_map(__FUNCTION__, $data);
        }

        return $data;
    }
}

/**
 * Function for basic field validation (present and neither empty nor only white space)
 * @param unknown $var
 * @return boolean
 */
if (!function_exists('is_blank')) {
    function is_blank($var)
    {
        return (!isset($var) || trim($var) === '');
    }
}
/**
 * return json result using ajax
 * @param string $status
 * @param unknown $mess
 * @param unknown $data
 * @param number $total_row
 * @return string
 */
if (!function_exists('return_json_result')) {
    function return_json_result($status = false, $mess = null, $data = null, $total_row = 0)
    {
        $result["status"] = $status;
        $result["mess"] = $mess;
        $result["data"] = $data;
        $result["total_row"] = $total_row;
        return json_encode($result);
    }
}

/**
 * Get the folder name according to the path
 * @param string $base_dir
 * @param int $level
 * @return int[][]|string[][]|NULL[][]|unknown[][]
 */
if (!function_exists('expand_directories_matrix')) {
    function expand_directories_matrix($base_dir, $level = 0)
    {
        $directories = array();
        foreach (scandir($base_dir) as $file) {
            if ($file == '.' || $file == '..')
                continue;
            $dir = $base_dir . DIRECTORY_SEPARATOR . $file;
            if (is_dir($dir)) {
                $directories[] = array(
                    'level' => $level,
                    'name' => $file,
                    'path' => $dir,
                    'children' => expand_directories_matrix($dir, $level + 1)
                );
            }
        }
        return $directories;
    }
}

/**
 * Get the directory list
 * @param array $list
 * @param array $parent
 * @param string $prefix
 */
if (!function_exists('show_directories_list')) {
    function show_directories_list($list, $parent = array(), &$output = array(), $sepector = "/")
    {
        foreach ($list as $directory) {
            $parent_name = count($parent) ? $parent['name'] : '';
            $prefix = str_repeat($sepector, $directory['level']);
            $folder_name = $parent_name . "$prefix{$directory['name']}";
            array_push($output, $folder_name);
            if (count($directory['children'])) {
                // list the children directories
                show_directories_list($directory['children'], $directory, $output, $sepector);
            }
        }
        return $output;
    }
}

/**
 * Get timestamp to day
 *
 * @return string
 */
if (!function_exists('timestamp')) {
    function timestamp()
    {
        $date = date('Y-m-d H:i:s');
        return strtotime($date);
    }
}

/**
 * Get the file extension
 *
 * @param string $fileName
 * @return string
 */
if (!function_exists('get_file_extension')) {
    function get_file_extension($file_name)
    {
        return pathinfo($file_name, PATHINFO_EXTENSION);
    }
}

/**
 * Replace apostrophe in string
 *
 * @param string $str
 * @return string
 */
if (!function_exists('replace_apostrophe')) {
    function replace_apostrophe($str)
    {
        //$plain_text = preg_replace("/\\\\+'/", "'",$plain_text);
        $str = preg_replace('/(\\\\\\\\\\\\\')|(\\\\\')/', "'", $str);
        $str = preg_replace('/(\\\\\\\\\\\\\")|(\\\\\")/', '"', $str);
        return $str;
    }
}

/**
 * Check for comparison values that exist in the array
 *
 * @param array $arr ex:     [1,3,5,...]
 * @param object $value      comparison value exists in an array
 * @param boolean $is_index  Get index in the array
 * @return boolean
 */

if (!function_exists('check_value_exist_in_array')) {
    function check_value_exist_in_array($arr, $value, $is_index = false)
    {
        if (!$arr || !$value) {
            return null;
        }
        if ($is_index) {
            return array_search($value, $arr);
        } elseif (in_array($value, $arr)) {
            return true;
        }
        return null;
    }
}

/**
 * Get elements in arrays by key and value
 *
 * @param array $array
 * @param string $index  key in array
 * @param string $value  value in array
 * @return boolean
 */
if (!function_exists('search_results_array')) {
    function search_results_array($array, $index, $value)
    {
        if (!$array || is_blank($index) || is_blank($value)) {
            return null;
        }
        foreach ($array as $arrayInf) {
            if (isset($arrayInf[$index]) && $arrayInf[$index] == $value) {
                return $arrayInf;
            }
        }
        return null;
    }
}

/**
 * Check email
 *
 * @param string $email  Email address
 * @return boolean
 */
if (!function_exists('is_valid_validate_email')) {
    function is_valid_validate_email($email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        return true;
    }
}

/**
 * create_custom_post_type([
 *   'post_type' => CPT_PAGE['BANNER'],
 *   'post_type_slug' => 'banner',
 *   'post_type_name' => 'Banners',
 *   'post_type_singular_name' => 'Banner',
 *   'add_new' => 'Thêm mới',
 *   'add_new_item' => 'Thêm banner',
 *   'all_items' => 'Tất cả banner',
 *   'menu_icon' => 'dashicons-images-alt2',
 *   ]);
 */
if (!function_exists('create_custom_post_type')) {
    function create_custom_post_type(array $data = [], string $text_domain = 'ezloc')
    {
        if (empty($data['post_type']) || empty($data['post_type_name'])) {
            return;
        }

        $post_type = $data['post_type'];

        /* ===== LABELS ===== */
        $labels = [
            'name' => $data['post_type_name'],
            'singular_name' => $data['post_type_singular_name'] ?? $data['post_type_name'],
            'add_new' => __($data['add_new'] ?? 'Add New', $text_domain),
            'add_new_item' => __($data['add_new_item'] ?? 'Add New', $text_domain),
            'edit_item' => __($data['edit_item'] ?? 'Edit Item', $text_domain),
            'new_item' => __($data['new_item'] ?? 'New Item', $text_domain),
            'view_item' => __($data['view_item'] ?? 'View Item', $text_domain),
            'all_items' => __($data['all_items'] ?? 'All Items', $text_domain),
            'search_items' => __($data['search_items'] ?? 'Search Items', $text_domain),
            'not_found' => __($data['not_found'] ?? 'No items found', $text_domain),
            'not_found_in_trash' => __($data['not_found_in_trash'] ?? 'No items found in Trash', $text_domain),
        ];

        /* ===== SUPPORTS ===== */
        $default_supports = [
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'revisions',
        ];

        if (!empty($data['supports'])) {
            $supports = (array) $data['supports'];
        } elseif (!empty($data['support_diff'])) {
            $supports = array_diff($default_supports, (array) $data['support_diff']);
        } else {
            $supports = $default_supports;
        }

        /* ===== REWRITE ===== */
        $rewrite = [
            'slug' => $data['post_type_slug'] ?? $post_type,
            'with_front' => false,
        ];

        /* ===== CAPABILITIES ===== */
        // Mặc định dùng quyền post để không bao giờ lỗi
        $capability_type = $data['capability_type'] ?? 'post';

        $args = [
            'labels' => $labels,
            'description' => __($data['desc'] ?? '', $text_domain),
            'public' => $data['is_public'] ?? true,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_admin_bar' => true,
            'show_in_nav_menus' => true,
            'menu_position' => $data['menu_position'] ?? 5,
            'menu_icon' => $data['menu_icon'] ?? 'dashicons-admin-post',
            'supports' => $supports,
            'taxonomies' => $data['taxonomy_list'] ?? [],
            'hierarchical' => $data['is_hierarchical'] ?? false,
            'has_archive' => $data['has_archive'] ?? true,
            'exclude_from_search' => $data['exclude_from_search'] ?? false,
            'publicly_queryable' => true,
            'query_var' => true,
            'rewrite' => $rewrite,

            // 🔐 QUYỀN – PHẦN QUAN TRỌNG
            'capability_type' => $capability_type,
            'capabilities' => $data['capabilities'] ?? [],
            'map_meta_cap' => true,
        ];

        register_post_type($post_type, $args);
    }
}

/**
 *  create_custom_taxonomy([
 *      'taxonomy' => 'banner_category',
 *      'taxonomy_name' => 'Danh mục banner',
 *      'taxonomy_singular_name' => 'Danh mục banner',
 *      'taxonomy_slug' => 'banner-category',
 *      'post_type' => CPT_PAGE['BANNER'],
 *      'is_hierarchical' => true,
 *   ]);
 */
if (!function_exists('create_custom_taxonomy')) {
    function create_custom_taxonomy(array $data = [], string $text_domain = 'fl')
    {
        if (empty($data['taxonomy']) || empty($data['post_type'])) {
            return;
        }

        $taxonomy = $data['taxonomy'];
        $post_type = (array) $data['post_type'];

        /* ===== LABELS ===== */
        $labels = [
            'name' => __($data['taxonomy_name'] ?? ucfirst($taxonomy), $text_domain),
            'singular_name' => __($data['taxonomy_singular_name'] ?? ucfirst($taxonomy), $text_domain),
            'search_items' => __('Search Items', $text_domain),
            'all_items' => __('All Items', $text_domain),
            'parent_item' => __($data['parent_item'] ?? 'Parent Item', $text_domain),
            'parent_item_colon' => __('Parent Item:', $text_domain),
            'edit_item' => __('Edit Item', $text_domain),
            'update_item' => __('Update Item', $text_domain),
            'add_new_item' => __($data['add_new_item'] ?? 'Add New Item', $text_domain),
            'new_item_name' => __('New Item Name', $text_domain),
            'menu_name' => __($data['taxonomy_name'] ?? ucfirst($taxonomy), $text_domain),
        ];

        /* ===== REWRITE ===== */
        $rewrite = true;

        if (!empty($data['taxonomy_slug'])) {
            $rewrite = [
                'slug' => $data['taxonomy_slug'],
                'with_front' => false,
                'hierarchical' => true,
            ];
        }

        /* ===== CAPABILITIES ===== */
        $capabilities = $data['capabilities'] ?? [
            'manage_terms' => "manage_{$taxonomy}",
            'edit_terms' => "edit_{$taxonomy}",
            'delete_terms' => "delete_{$taxonomy}",
            'assign_terms' => "assign_{$taxonomy}",
        ];

        /* ===== ARGS ===== */
        $args = [
            'labels' => $labels,
            'hierarchical' => $data['is_hierarchical'] ?? true,
            'public' => $data['is_public'] ?? true,
            'show_ui' => $data['show_ui'] ?? true,
            'show_admin_column' => $data['show_admin_column'] ?? true,
            'show_in_nav_menus' => true,
            'show_tagcloud' => false,
            'rewrite' => $rewrite,
            'query_var' => true,
            'capabilities' => $capabilities,
        ];

        register_taxonomy($taxonomy, $post_type, $args);
    }
}

/*
 * get the list post by taxonomy
 */
function get_posts_grouped_by_taxonomy($post_type, $taxonomy, $get_terms_args = [], $wp_query_args = [], $exclude_terms = [])
{
    $result = [];
    if (!empty($exclude_terms['id'])) {
        $get_terms_args['exclude'] = (array) $exclude_terms['id'];
    }

    $terms = get_terms(array_merge([
        'taxonomy' => $taxonomy,
        'hide_empty' => true,
    ], $get_terms_args));

    if (is_wp_error($terms) || empty($terms)) {
        return $result;
    }

    foreach ($terms as $term) {

        // 🔥 EXCLUDE BY SLUG
        if (!empty($exclude_terms['slug']) && in_array($term->slug, (array) $exclude_terms['slug'], true)) {
            continue;
        }

        $query_args = wp_parse_args($wp_query_args, [
            'post_type' => $post_type,
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'ignore_sticky_posts' => true,
            'tax_query' => [
                [
                    'taxonomy' => $taxonomy,
                    'field' => 'term_id',
                    'terms' => $term->term_id,
                ]
            ]
        ]);

        $query = new WP_Query($query_args);

        if (!$query->have_posts()) {
            continue;
        }

        $posts = [];

        while ($query->have_posts()) {
            $query->the_post();

            $posts[] = [
                'ID' => get_the_ID(),
                'title' => get_the_title(),
                'permalink' => get_permalink(),
                'excerpt' => get_the_excerpt(),
                'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'medium'),
            ];
        }

        wp_reset_postdata();

        $result[] = [
            'term' => $term,
            'posts' => $posts,
        ];
    }
    return $result;
}

/**
 * Get file_id upload
 * @param unknown $file: $_FILES['file']
 * @param number $post_id
 * @param string $set_as_featured
 */
function upload_file_action($file, $post_id = 0, $set_as_featured = false)
{
    if (!$file)
        return;
    $upload = wp_upload_bits($file['name'], null, file_get_contents($file['tmp_name']));
    $wp_filetype = wp_check_filetype(basename($upload['file']), null);
    $wp_upload_dir = wp_upload_dir();
    $attachment = array(
        'guid' => $wp_upload_dir['baseurl'] . '/' . _wp_relative_upload_path($upload['file']),
        'post_mime_type' => $wp_filetype['type'],
        'post_title' => preg_replace('/\.[^.]+$/', '', basename($upload['file'])),
        'post_content' => '',
        'post_status' => 'inherit'
    );
    $attach_id = wp_insert_attachment($attachment, $upload['file'], $post_id);
    require_once(ABSPATH . 'wp-admin/includes/image.php');
    $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
    wp_update_attachment_metadata($attach_id, $attach_data);
    if ($set_as_featured == true) {
        update_post_meta($post_id, '_thumbnail_id', $attach_id);
    }
    return $attach_id;
}

/**
 * delete bulk action by the post type
 * @param array|string $post_type: 
 * @param string void
 */
if (!function_exists('remove_bulk_actions')) {
    function remove_bulk_actions($post_types = array())
    {
        if (!$post_types) {
            return;
        }
        if (is_string($post_types)) {
            add_filter('bulk_actions-edit-' . $post_types, '__return_empty_array');
        } else {
            for ($i = 0; $i < count($post_types); $i++) {
                add_filter('bulk_actions-edit-' . $post_types[$i], '__return_empty_array');
            }
        }
    }
}

/**
 * Get custom field by post id
 * @param string $field_type
 * @param int $post_id
 * @param object
 */
if (!function_exists('get_custom_field_by_post_id')) {
    function get_custom_field_by_post_id($field_type = null, $post_id = null)
    {
        if (is_blank($field_type) || is_blank($post_id)) {
            return;
        }
        if (!function_exists('get_field')) {
            return null;
        }
        return get_field($field_type, $post_id);
    }
}
if (!function_exists('get_custom_field_by_taxonomy')) {
    function get_custom_field_by_taxonomy($field_name = null, $taxonomy = null, $term_id = null)
    {
        if (empty($field_name) || empty($taxonomy) || empty($term_id)) {
            return null;
        }
        if (!function_exists('get_field')) {
            return null;
        }
        return get_field($field_name, $taxonomy . '_' . $term_id);
    }
}

/**
 * Decode file base64 string
 * @param array $file_data   Mảng chứa thông tin file bao gồm tên file, đuôi file, file base64 string
 * @param int $post_id   mã post id
 * @param object
 */
if (!function_exists('decode_file_base64_string')) {
    function decode_file_base64_string($file_data = array(), $random_name = false)
    {
        if (!$file_data) {
            return;
        }
        $file_name = (!empty($file_data['file_name'])) ? $file_data['file_name'] : '';
        $file_ext = (!empty($file_data['file_ext'])) ? $file_data['file_ext'] : '';
        $file_base64_string = (!empty($file_data['file_base64_string'])) ? $file_data['file_base64_string'] : '';
        if (!$file_name || !$file_ext || !$file_base64_string) {
            return;
        }
        list($extension, $file) = explode(';', $file_base64_string);
        list(, $file) = explode(',', $file);
        $file = str_replace(' ', '+', $file);
        $file_base64_decode = base64_decode($file);
        $new_file_name = date('YmdHis');
        if ($random_name) {
            $new_file_name = strtolower(random_string(20));
        }
        $file_name = sprintf('%s.%s', $new_file_name, $file_ext);
        return array(
            'file_data' => $file_base64_decode,
            'file_name' => $file_name,
            'file_ext' => $file_ext
        );
    }
}

/**
 * Random string
 *
 * @param int $length
 * @param int $type
 * @return string
 */
if (!function_exists('random_string')) {
    function random_string($length = 10, $type = 0)
    {
        $chars = "";
        if ($type == 0) {
            $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        } elseif ($type == 1) {
            //$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
            $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        } elseif ($type == 2) {
            $chars = "0123456789";
        } elseif ($type == 3) {
            $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!\"\#$%&'()*+,-./:;<=>?@[\]^_`{|}~";
        }
        if (!$chars) {
            return '';
        }
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $char = $chars[rand(0, strlen($chars) - 1)];
            $randomString .= $char;
        }
        return $randomString;
    }
}

/**
 * Remove accented Vietnamese characters
 *
 * @param string $str
 * @return string
 */
if (!function_exists('strip_unicode')) {
    function strip_unicode($str)
    {
        $unicode = [
            "à",
            "á",
            "ạ",
            "ả",
            "ã",
            "â",
            "ầ",
            "ấ",
            "ậ",
            "ẩ",
            "ẫ",
            "ă",
            "ằ",
            "ắ",
            "ặ",
            "ẳ",
            "ẵ",
            "è",
            "é",
            "ẹ",
            "ẻ",
            "ẽ",
            "ê",
            "ề",
            "ế",
            "ệ",
            "ể",
            "ễ",
            "ì",
            "í",
            "ị",
            "ỉ",
            "ĩ",
            "ò",
            "ó",
            "ọ",
            "ỏ",
            "õ",
            "ô",
            "ồ",
            "ố",
            "ộ",
            "ổ",
            "ỗ",
            "ơ",
            "ờ",
            "ớ",
            "ợ",
            "ở",
            "ỡ",
            "ù",
            "ú",
            "ụ",
            "ủ",
            "ũ",
            "ư",
            "ừ",
            "ứ",
            "ự",
            "ử",
            "ữ",
            "ỳ",
            "ý",
            "ỵ",
            "ỷ",
            "ỹ",
            "đ",
            "À",
            "Á",
            "Ạ",
            "Ả",
            "Ã",
            "Â",
            "Ầ",
            "Ấ",
            "Ậ",
            "Ẩ",
            "Ẫ",
            "Ă",
            "Ằ",
            "Ắ",
            "Ặ",
            "Ẳ",
            "Ẵ",
            "È",
            "É",
            "Ẹ",
            "Ẻ",
            "Ẽ",
            "Ê",
            "Ề",
            "Ế",
            "Ệ",
            "Ể",
            "Ễ",
            "Ì",
            "Í",
            "Ị",
            "Ỉ",
            "Ĩ",
            "Ò",
            "Ó",
            "Ọ",
            "Ỏ",
            "Õ",
            "Ô",
            "Ồ",
            "Ố",
            "Ộ",
            "Ổ",
            "Ỗ",
            "Ơ",
            "Ờ",
            "Ớ",
            "Ợ",
            "Ở",
            "Ỡ",
            "Ù",
            "Ú",
            "Ụ",
            "Ủ",
            "Ũ",
            "Ư",
            "Ừ",
            "Ứ",
            "Ự",
            "Ử",
            "Ữ",
            "Ỳ",
            "Ý",
            "Ỵ",
            "Ỷ",
            "Ỹ",
            "Đ"
        ];
        $chr_replace = [
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "a",
            "e",
            "e",
            "e",
            "e",
            "e",
            "e",
            "e",
            "e",
            "e",
            "e",
            "e",
            "i",
            "i",
            "i",
            "i",
            "i",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "o",
            "u",
            "u",
            "u",
            "u",
            "u",
            "u",
            "u",
            "u",
            "u",
            "u",
            "u",
            "y",
            "y",
            "y",
            "y",
            "y",
            "d",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "A",
            "E",
            "E",
            "E",
            "E",
            "E",
            "E",
            "E",
            "E",
            "E",
            "E",
            "E",
            "I",
            "I",
            "I",
            "I",
            "I",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "O",
            "U",
            "U",
            "U",
            "U",
            "U",
            "U",
            "U",
            "U",
            "U",
            "U",
            "U",
            "Y",
            "Y",
            "Y",
            "Y",
            "Y",
            "D"
        ];

        return str_replace($unicode, $chr_replace, $str);
    }
}
if (!function_exists('convert_str_to_slug')) {
    function convert_str_to_slug(string $str): string
    {
        $str = mb_strtolower($str, 'UTF-8');
        $unicode = [
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
        ];

        foreach ($unicode as $nonAccent => $accent) {
            $str = preg_replace("/($accent)/i", $nonAccent, $str);
        }
        $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
        $str = preg_replace('/[\s-]+/', '-', $str);
        return trim($str, '-');
    }
}
/**
 * Check multibyte character
 *
 * @param srting $s
 * @return boolean
 */
if (!function_exists('is_multibyte')) {
    function is_multibyte($s)
    {
        return mb_strlen($s, 'utf-8') < strlen($s);
    }
}
/**
 * Count the total number of words in the string
 *
 * @param srting $string
 * @param int $split_length  The number of characters you want to split
 * @param bolean $is_mb_strlen  true: Count all characters in the string, false: Count all words in the string
 * @return boolean
 */
if (!function_exists('get_word_count')) {
    function get_word_count($string = '', $is_mb_strlen = true, $split_length = 1)
    {
        // mb_internal_encoding('UTF-8'); 
        // mb_regex_encoding('UTF-8');
        $string = trim($string);
        if (empty($string)) {
            return 0;
        }
        //Remove accented Vietnamese characters
        $string = strip_unicode($string);
        if ($is_mb_strlen) {
            $string = preg_replace('/\s+/', '', $string);
            return mb_strlen($string);
        }
        $split_length = ($split_length <= 0) ? 1 : $split_length;
        $mb_strlen = mb_strlen($string, 'utf-8');
        $array = array();
        $str_latin = $string;
        $total_chr = 0;
        for ($i = 0; $i < $mb_strlen; $i += $split_length) {
            $chr = mb_substr($string, $i, $split_length);
            if ($chr) {
                $chr = trim($chr);
                if (is_multibyte($chr)) {
                    $str_latin = str_replace($chr, ' ', $str_latin);
                    $array[] = $chr;
                    $total_chr++;
                }
            }
        }
        if (!is_blank($str_latin)) {
            $str_latin = trim($str_latin);
            //Split characters by spaces and /
            $str_latin = preg_split('/[\s]+/', $str_latin);
            $total_chr = $total_chr + count($str_latin);
        }
        return $total_chr;
    }
}

/**
 * Get the words in the html
 *
 * @param srting $html_file_path  Path to save html file
 * @return string
 */
if (!function_exists('get_text_in_html')) {
    function get_text_in_html($html_file_path)
    {
        if (!file_exists($html_file_path)) {
            return;
        }
        $contents = file_get_contents($html_file_path, true);
        // Get rid of style, script etc
        $search = array(
            '@<script[^>]*?>.*?</script>@si',  // Strip out javascript
            '@<head>.*?</head>@siU',            // Lose the head section
            '@<style[^>]*?>.*?</style>@siU',    // Strip style tags properly
            '@<![\s\S]*?--[ \t\n\r]*>@'         // Strip multi-line comments including CDATA
        );
        $contents = preg_replace($search, '', $contents);
        $contents = strip_tags($contents);
        $contents = trim($contents);
        if (empty($contents)) {
            return '';
        }
        return $contents;
    }
}

/**
 * Download file
 *
 * @param srting $file_path   Path to read the file (ex: /Source/uploads/test.png)
 * @param srting $file_name   File name
 * @return string
 */
if (!function_exists('download_file')) {
    function download_file($file_path = null, $file_name = null, $is_delete = false)
    {
        if (!$file_path || !$file_name) {
            return;
        }
        if (!file_exists($file_path)) {
            return;
        }
        $file_ext = get_file_extension($file_name);
        $file_ext = strtolower($file_ext);
        $ctype = '';
        if ($file_ext == 'pdf') {
            $ctype = "application/pdf";
        } else if ($file_ext == 'exe') {
            $ctype = "application/octet-stream";
        } else if ($file_ext == 'exe') {
            $ctype = "application/octet-stream";
        } else if ($file_ext == 'zip') {
            $ctype = "application/zip";
        } else if ($file_ext == 'doc' || $file_ext == 'docx') {
            $ctype = "application/msword";
        } else if ($file_ext == 'csv' || $file_ext == 'xls' || $file_ext == 'xlsx') {
            $ctype = "application/vnd.ms-excel";
        } else if ($file_ext == 'ppt') {
            $ctype = "application/vnd.ms-powerpoint";
        } else if ($file_ext == 'gif') {
            $ctype = "image/gif";
        } else if ($file_ext == 'png') {
            $ctype = "image/png";
        } else if ($file_ext == 'jpeg' || $file_ext == 'jpg') {
            $ctype = "image/jpg";
        } else if ($file_ext == 'tif' || $file_ext == 'tiff') {
            $ctype = "image/tiff";
        } else if ($file_ext == 'psd') {
            $ctype = "image/psd";
        } else if ($file_ext == 'bmp') {
            $ctype = "image/bmp";
        } else if ($file_ext == 'ico') {
            $ctype = "image/vnd.microsoft.icon";
        } else {
            $ctype = "application/force-download";
        }
        header("Pragma: public"); // required
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Cache-Control: private", false); // required for certain browsers
        header("Content-Type: $ctype");
        header("Content-Disposition: attachment; filename=\"" . $file_name . "\";");
        header("Content-Transfer-Encoding: binary");
        header("Content-Length: " . filesize($file_path));
        ob_clean();
        flush();
        readfile($file_path);
        if ($is_delete && file_exists($file_path)) {
            unlink($file_path);
        }
        exit();
    }
}

/**
 *
 * format yyyy-mm-dd
 */
if (!function_exists('get_day_name_by_date')) {
    function get_day_name_by_date($str_date = null, $format = 'd/m/Y', $format_out = 'Y-m-d', $lang_en = false)
    {
        if (empty($str_date)) {
            return;
        }
        $date_from_format = date_create_from_format($format, $str_date);
        $data_format = date_format($date_from_format, $format_out);
        if (empty($data_format)) {
            return;
        }
        $current_date = date($data_format);
        $strtotime = strtotime($current_date);
        $date = getdate($strtotime);
        $weekday = $date['weekday'];
        if ($lang_en) {
            return $weekday;
        }
        $weekday = strtolower($date['weekday']);
        $day_name = '';
        if ($weekday === 'monday') {
            $day_name = 'Thứ hai';
        } else if ($weekday === 'tuesday') {
            $day_name = 'Thứ ba';
        } else if ($weekday === 'wednesday') {
            $day_name = 'Thứ tư';
        } else if ($weekday === 'thursday') {
            $day_name = 'Thứ năm';
        } else if ($weekday === 'friday') {
            $day_name = 'Thứ sáu';
        } else if ($weekday === 'saturday') {
            $day_name = 'Thứ bảy';
        } else if ($weekday === 'sunday') {
            $day_name = 'Chủ nhật';
        }
        return $day_name;
    }
}
/**
 * ----------------------------------------------------------------------------------------
 * get data from page by the page template
 * ----------------------------------------------------------------------------------------
 */
if (!function_exists('get_data_page_by_page_template')) {
    function get_data_page_by_page_template($page_template = null, $is_child_page = false, $parent_page_id = 0)
    {
        if (!$page_template)
            return;
        if ($is_child_page) {
            $args = array(
                'child_of' => $parent_page_id,
                'meta_key' => '_wp_page_template',
                'meta_value' => $page_template,
                'post_status' => ['publish', 'future'],
            );
        } else {
            $args = array(
                'meta_key' => '_wp_page_template',
                'meta_value' => $page_template,
                'post_status' => ['publish', 'future'],
            );
        }
        $page = get_pages($args);
        if (empty($page[0])) {
            return;
        }
        $page = $page[0];
        $url = get_page_link($page->ID);
        $page->url = $url;
        return $page;
    }
}

/**
 * Convert date string sang format mới
 *
 * @param string $date (or object) (d/m/Y or d-m-Y or Y/m/d or Y/m/d)
 * @param string $format (d/m/Y or d-m-Y or Y/m/d or Y/m/d)
 *
 * @return string
 */
if (!function_exists('format_date')) {
    function format_date($date, $format = 'd/m/Y')
    {
        if (empty($date)) {
            return '';
        }

        if (is_numeric($date)) {
            return date($format, (int) $date);
        }

        $normalized = str_replace('/', '-', trim($date));

        if (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2}$/', $normalized)) {
            $dt = DateTime::createFromFormat('Y-m-d H:i:s', $normalized);
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $normalized)) {
            $dt = DateTime::createFromFormat('Y-m-d', $normalized);
        } elseif (preg_match('/^\d{2}-\d{2}-\d{4}$/', $normalized)) {

            // ưu tiên m-d-Y vì dữ liệu bạn đang là MM/DD/YYYY
            $dt = DateTime::createFromFormat('m-d-Y', $normalized);

            if (!$dt) {
                $dt = DateTime::createFromFormat('d-m-Y', $normalized);
            }
        } elseif (preg_match('/^\d{2}-\d{2}-\d{2}$/', $normalized)) {
            $dt = DateTime::createFromFormat('d-m-y', $normalized);
        } else {
            return '';
        }

        if ($dt === false) {
            return '';
        }

        return $dt->format($format);
    }
}

if (!function_exists('get_taxonomies_of_cpt')) {
    function get_taxonomies_of_cpt($post_type, $fields = array(), $optional = false)
    {
        $taxonomies = get_object_taxonomies($post_type, 'objects');
        $results = array();
        if (!empty($taxonomies)) {
            foreach ($taxonomies as $taxonomy) {
                $terms = get_terms(array(
                    'taxonomy' => $taxonomy->name,
                    'hide_empty' => $optional,
                ));

                if (!empty($terms) && !is_wp_error($terms)) {
                    foreach ($terms as &$term) {
                        $term->url = get_term_link((int) $term->term_id);
                        if (!empty($fields)) {
                            foreach ($fields as $field_name) {
                                $field_value = get_field($field_name, $taxonomy->name . '_' . $term->term_id);
                                $term->$field_name = $field_value;
                            }
                            $term_post_count = new WP_Query(array(
                                'post_type' => $post_type,
                                'posts_per_page' => 1, // chỉ cần đếm
                                'fields' => 'ids', // tối ưu
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => $taxonomy->name,
                                        'field' => 'term_id',
                                        'terms' => $term->term_id,
                                    ),
                                ),
                            ));
                            $term->post_count = $term_post_count->found_posts;
                        }
                    }
                }

                $results[$taxonomy->name] = $terms;
            }
        }
        return $results;
    }
}

if (!function_exists('get_categories_by_post_id')) {
    function get_categories_by_post_id($post_id = 0, $taxonomy = 'category', $fields = ['id', 'name', 'slug', 'count'])
    {
        $result = [];
        $categories = get_the_terms($post_id, $taxonomy);
        if (!empty($categories)) {
            foreach ($categories as $cat) {
                if ($cat->slug === 'uncategorized' || $cat->slug === 'chua-phan-loai') {
                    continue;
                }
                $item = [];
                foreach ($fields as $field) {
                    switch ($field) {
                        case 'id':
                            $item['id'] = $cat->term_id;
                            break;
                        case 'name':
                            $item['name'] = $cat->name;
                            break;
                        case 'slug':
                            $item['slug'] = $cat->slug;
                            break;
                        case 'count':
                            $item['count'] = $cat->count;
                            break;
                    }
                }
                $result[] = $item;
            }
        }
        return $result;
    }
}


if (!function_exists('add_toc_to_post_content')) {
    function add_toc_to_post_content($content)
    {
        if (is_singular() && in_the_loop() && is_main_query()) {

            preg_match_all('/<h([2-3])[^>]*>(.*?)<\/h[2-3]>/', $content, $matches, PREG_SET_ORDER);

            if (empty($matches)) {
                return $content;
            }

            $toc = '<div class="toc-list"><strong>Mục lục</strong><ul>';
            if (empty($matches) || !is_array($matches)) {
                return $content;
            }
            foreach ($matches as $match) {
                $title = strip_tags($match[2]);
                $id = sanitize_title($title);

                $heading_with_id = sprintf('<h%s id="%s">%s</h%s>', $match[1], $id, $match[2], $match[1]);
                $content = str_replace($match[0], $heading_with_id, $content);

                $toc .= sprintf('<li class="toc-item level-%s"><a href="#%s">%s</a></li>', $match[1], $id, $title);
            }
            $toc .= '</ul></div>';
            $content = $toc . $content;
        }
        return $content;
    }
    add_filter('the_content', 'add_toc_to_post_content');
}

if (!function_exists('get_all_custom_taxonomies_terms')) {
    function get_all_custom_taxonomies_terms($post_types = [])
    {
        $all_terms = [];
        foreach ($post_types as $post_type) {
            // Lấy danh sách taxonomy của post type
            $taxonomies = get_object_taxonomies($post_type);
            foreach ($taxonomies as $taxonomy) {
                $terms = get_terms([
                    'taxonomy' => $taxonomy,
                    'hide_empty' => false,
                ]);

                if (!is_wp_error($terms) && !empty($terms)) {
                    $all_terms[$taxonomy] = $terms;
                }
            }
        }
        return $all_terms;
    }
}

if (!function_exists('format_money')) {
    function format_money($amount, $suffix = '₫')
    {
        if (!is_numeric($amount))
            return 0;
        return number_format($amount, 0, ',', '.') . ' ' . $suffix;
    }
}
if (!function_exists('format_vn_phone')) {
    function format_vn_phone($phone)
    {
        $digits = preg_replace('/\D/', '', $phone);
        if (strpos($digits, '84') === 0) {
            $digits = substr($digits, 2);
        }
        if (strpos($digits, '0') === 0) {
            $digits = substr($digits, 1);
        }
        if (strlen($digits) !== 9) {
            return $phone;
        }
        $part1 = substr($digits, 0, 3);
        $part2 = substr($digits, 3, 3);
        $part3 = substr($digits, 6, 3);
        return "0{$part1} {$part2} {$part3}";
    }
}

/**
 * Format phone number for VN & international safely
 *
 * @param string $phone   Raw phone input
 * @param string $format  vn | display | tel | auto
 * @return string
 */
if (!function_exists('format_phone')) {
    /**
     * Format phone number universal
     *
     * @param string $phone   Raw phone input
     * @param string $type    display | tel | both
     * @return string|array
     */
    function format_phone($phone, $type = 'display')
    {
        if (empty($phone)) {
            return '';
        }

        // Chỉ giữ số
        $digits = preg_replace('/\D+/', '', $phone);

        if (strlen($digits) < 9) {
            return $phone;
        }

        // Hiển thị xxxx xxx xxx (lấy 10 số cuối nếu quá dài)
        $display_digits = strlen($digits) > 10
            ? substr($digits, -10)
            : $digits;

        $display = trim(
            substr($display_digits, 0, 4) . ' ' .
            substr($display_digits, 4, 3) . ' ' .
            substr($display_digits, 7)
        );

        $tel = 'tel:+' . $digits;

        if ($type === 'tel') {
            return $tel;
        }

        if ($type === 'both') {
            return [
                'display' => $display,
                'tel' => $tel,
            ];
        }

        return $display;
    }
}

/**
 * Tính phần trăm giảm giá giữa giá gốc và giá sale
 *
 * @param float|int $price      Giá gốc
 * @param float|int $sale_price Giá sau giảm
 * @param bool $return_text     Trả về dạng "Giảm 20%" hay chỉ số (true = text)
 *
 * @return string|int
 */
if (!function_exists('get_sale_percent')) {
    function get_sale_percent($price, $sale_price, $return_text = true)
    {
        if (!is_numeric($price) || !is_numeric($sale_price)) {
            return $return_text ? '' : 0;
        }
        if ($sale_price > 0 && $sale_price < $price) {
            $percent = round((($price - $sale_price) / $price) * 100);
            return $return_text ? "-{$percent}%" : $percent;
        }
        return $return_text ? '' : 0;
    }
}
if (!function_exists('get_limit_words')) {
    function get_limit_words($text, $limit = 50)
    {
        $text = strip_tags($text);
        $words = preg_split('/\s+/', $text);
        if (count($words) <= $limit) {
            return implode(' ', $words);
        }
        return implode(' ', array_slice($words, 0, $limit)) . '...';
    }
}
if (!function_exists('get_time_of_the_date')) {
    function get_time_of_the_date($datetime_str)
    {
        $datetime_str = str_replace(['sáng', 'chiều'], ['AM', 'PM'], $datetime_str);
        $date = DateTime::createFromFormat('d/m/Y H:i', $datetime_str);
        if (!$date)
            return null;
        return $date->format('H:i');
    }
}
if (!function_exists('get_duration_time')) {
    function get_duration_time($departure_time, $arrival_time)
    {
        if (empty($departure_time) || empty($arrival_time)) {
            return '';
        }

        $departure = DateTime::createFromFormat('d/m/Y H:i', $departure_time);
        $arrival = DateTime::createFromFormat('d/m/Y H:i', $arrival_time);
        if (!$departure || !$arrival) {
            return '';
        }

        // Tính khoảng thời gian giữa hai mốc
        $interval = $departure->diff($arrival);

        // Lấy số giờ và phút
        $hours = $interval->h + ($interval->days * 24);
        $minutes = $interval->i;

        // Trả về kết quả dạng "1h 35m"
        return sprintf('%dh %02dm', $hours, $minutes);
    }
}
if (!function_exists('set_session')) {
    function set_session($key, $value)
    {
        $_SESSION[$key] = $value;
    }
}
if (!function_exists('get_session')) {
    function get_session($key)
    {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : null;
    }
}
if (!function_exists('remove_session')) {
    function remove_session($key)
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
}
/**
 * Get YouTube embed URL from mixed input
 *
 * @param mixed $input  String URL or array containing URL
 * @return string|null
 */
if (!function_exists('get_youtube_embed_url')) {
    function get_youtube_embed_url($input)
    {
        // Nếu là array → cố gắng lấy URL
        if (is_array($input)) {
            $possible_keys = ['url', 'link', 'video_url'];

            foreach ($possible_keys as $key) {
                if (!empty($input[$key]) && is_string($input[$key])) {
                    $input = $input[$key];
                    break;
                }
            }
        }
        // Sau bước này mà vẫn không phải string → bỏ
        if (!is_string($input)) {
            return null;
        }
        // Parse URL
        $url_parts = parse_url($input);
        if (empty($url_parts['query'])) {
            return null;
        }
        parse_str($url_parts['query'], $query_vars);
        if (empty($query_vars['v'])) {
            return null;
        }
        $video_id = $query_vars['v'];
        return 'https://www.youtube.com/embed/' . esc_attr($video_id);
    }
}
/**
 * Build pagination URL
 * - Page 1: KHÔNG có paged
 * - Page >1: thêm paged
 * - Giữ nguyên param khác
 */
if (!function_exists('pagination_url')) {
    function pagination_url($base_url, $page)
    {
        // Luôn remove /page/{number}
        // $clean_url = preg_replace('#/pag/\d+/?$#', '/', $base_url);
        $clean_url = preg_replace('#/pag/\d+/?$#', '', $base_url);

        // 2️⃣ Remove pag from query string
        $clean_url = remove_query_arg('pag', $clean_url);

        // echo "<pre>";
        // print_r($clean_url);
        // echo "</pre>";

        // Trang 1 → URL gốc
        if ($page <= 1) {
            // return esc_url(trailingslashit($clean_url));
            return esc_url($clean_url);
        }

        // Detect taxonomy
        $queried_object = get_queried_object();
        $is_term = isset($queried_object->term_id) && $queried_object->term_id > 0;

        /**
         * TAXONOMY → luôn dùng query
         * ?page=2
         */
        if ($is_term) {
            return esc_url(add_query_arg('pag', $page, $clean_url));
        }

        /**
         * PAGE TEMPLATE
         * - Có query → &paged=2 => đổi thành &page=2
         * - Không query → /page/2
         */
        $has_query = parse_url($clean_url, PHP_URL_QUERY);

        if ($has_query) {
            return esc_url(add_query_arg('pag', $page, $clean_url));
            // return esc_url(add_query_arg('page', $page, $clean_url));
        }

        return esc_url(trailingslashit($clean_url) . '?pag=' . $page);
    }
}

if (!function_exists('is_http_url')) {
    function is_http_url(string $value): bool
    {
        return preg_match('#^https?://#i', $value) === 1
            && filter_var($value, FILTER_VALIDATE_URL);
    }
}


/**
 * Get term url by term_id & taxonomy
 *
 * @param int    $term_id
 * @param string $taxonomy
 * @return string|null
 */
if (!function_exists('get_term_url_by_id')) {
    function get_term_url_by_id($term_id, $taxonomy = 'category')
    {
        if (empty($term_id) || empty($taxonomy)) {
            return null;
        }

        $term = get_term((int) $term_id, $taxonomy);

        if (is_wp_error($term) || !$term) {
            return null;
        }

        $term_link = get_term_link($term);

        if (is_wp_error($term_link)) {
            return null;
        }

        return esc_url($term_link);
    }
}

if (!function_exists('create_custom_breadcrumb')) {
    function create_custom_breadcrumb()
    {

        if (is_front_page())
            return;

        echo '<nav class="breadcrumb line-1">';
        echo '<a href="' . esc_url(home_url('/')) . '">' . _e('Home', 'damigoo-team') . '</a>';

        $sep = '<span class="sep">›</span>';

        if (is_page()) {

            global $post;

            if ($post->post_parent) {
                $parents = array_reverse(get_post_ancestors($post->ID));
                foreach ($parents as $parent_id) {
                    echo " $sep ";
                    echo '<a href="' . get_permalink($parent_id) . '">' . get_the_title($parent_id) . '</a>';
                }
            }

            echo " $sep ";
            echo get_the_title();
        } elseif (is_single()) {

            global $post;

            $post_type = get_post_type($post);
            $post_type_obj = get_post_type_object($post_type);

            if ($post_type !== 'post') {
                echo " $sep ";
                echo '<a href="' . get_post_type_archive_link($post_type) . '">' . esc_html(__($post_type_obj->labels->name, 'damigoo-team')) . '</a>';
            }

            if ($post_type === 'post') {
                $categories = get_the_category($post->ID);
                if (!empty($categories)) {
                    $cat = $categories[0];
                    echo " $sep ";
                    echo '<a href="' . get_category_link($cat->term_id) . '">' . esc_html($cat->name) . '</a>';
                }
            }

            $taxonomies = get_object_taxonomies($post_type, 'objects');
            if (!empty($taxonomies)) {
                foreach ($taxonomies as $taxonomy) {
                    if ($taxonomy->public && !$taxonomy->_builtin) {
                        $terms = wp_get_post_terms($post->ID, $taxonomy->name);
                        if (!empty($terms) && !is_wp_error($terms)) {
                            $term = $terms[0];
                            echo " $sep ";
                            echo '<a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a>';
                            break;
                        }
                    }
                }
            }

            echo " $sep ";
            echo get_the_title();
        } elseif (is_category()) {
            echo " $sep ";
            single_cat_title();
        } elseif (is_tax()) {

            $term = get_queried_object();
            $taxonomy = get_taxonomy($term->taxonomy);

            if (!empty($taxonomy->object_type)) {
                $post_type = $taxonomy->object_type[0];
                $pt_obj = get_post_type_object($post_type);
                echo " $sep ";
                echo '<a href="' . get_post_type_archive_link($post_type) . '">' . esc_html(__($pt_obj->labels->name, 'damigoo-team')) . '</a>';
            }

            echo " $sep ";
            echo esc_html($term->name);
        } elseif (is_post_type_archive()) {
            $post_type = get_query_var('post_type');
            $pt_obj = get_post_type_object($post_type);
            echo " $sep ";
            // echo esc_html($pt_obj->labels->name);
            echo esc_html(__($pt_obj->labels->name, 'damigoo-team'));
        } elseif (is_search()) {
            echo _e(" $sep Search results", "damigoo-team");
        } elseif (is_404()) {
            echo " $sep 404";
        }

        echo '</nav>';
    }
}

if (!function_exists('get_all_categories_and_tags')) {
    function get_all_categories_and_tags($post_id = null)
    {
        if (!empty($post_id)) {
            $categories = wp_get_post_categories($post_id, ['fields' => 'all']);
            $tags = wp_get_post_tags($post_id, ['fields' => 'all']);
        } else {
            $categories = get_categories([
                'taxonomy' => 'category',
                'hide_empty' => false,
                'exclude' => get_option('default_category'),
            ]);

            $tags = get_tags([
                'taxonomy' => 'post_tag',
                'hide_empty' => false,
            ]);
        }

        // Trường hợp dùng wp_get_post_categories thì cần lọc thủ công
        if (!empty($post_id)) {
            $default_cat_id = get_option('default_category');
            $categories = array_filter($categories, function ($cat) use ($default_cat_id) {
                return $cat->term_id != $default_cat_id;
            });
        }

        $categories = array_map(function ($cat) {
            $cat->url = get_term_link($cat);
            return $cat;
        }, $categories);

        $tags = array_map(function ($tag) {
            $tag->url = get_term_link($tag);
            return $tag;
        }, $tags);

        return [
            'categories' => $categories,
            'tags' => $tags,
        ];
    }
}

/**
 * Lấy danh sách bài viết ngẫu nhiên
 *
 * @param int|null $post_id  ID bài viết cần loại trừ
 * @param int      $limit    Số bài viết cần lấy
 *
 * @return array
 */
function get_random_posts($post_id = null, $post_type = 'post', $limit = 3)
{
    $args = [
        'post_type' => $post_type,
        'post_status' => 'publish',
        'posts_per_page' => (int) $limit,
        'orderby' => 'rand',
        'ignore_sticky_posts' => true,
    ];
    if (!empty($post_id)) {
        $args['post__not_in'] = [(int) $post_id];
    }
    $query = new WP_Query($args);
    $posts = [];
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $posts[] = [
                'id' => get_the_ID(),
                'url' => get_permalink(),
                'title' => get_the_title(),
                'excerpt' => get_the_excerpt(),
                'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: NONE_IMAGE,
                'post_date' => get_the_date('d/m/Y'),
            ];
        }
    }
    wp_reset_postdata();
    return $posts;
}

if (!function_exists('get_related_posts')) {
    function get_related_posts($post_id, $limit = 3, $post_type = 'post')
    {
        if (!$post_id)
            return [];

        $related_ids = [];
        $tags = wp_get_post_tags($post_id, ['fields' => 'ids']);
        if (!empty($tags)) {
            $related_ids = get_posts([
                'post_type' => $post_type,
                'posts_per_page' => $limit,
                'post__not_in' => [$post_id],
                'tag__in' => $tags,
                'orderby' => 'date',
                'order' => 'DESC',
                'fields' => 'ids',
            ]);
        }
        if (count($related_ids) < $limit) {
            $categories = wp_get_post_categories($post_id, [
                'exclude' => [get_option('default_category')],
            ]);

            if (!empty($categories)) {
                $more_ids = get_posts([
                    'post_type' => $post_type,
                    'posts_per_page' => $limit - count($related_ids),
                    'post__not_in' => array_merge([$post_id], $related_ids),
                    'category__in' => $categories,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'fields' => 'ids',
                ]);

                $related_ids = array_merge($related_ids, $more_ids);
            }
        }

        // Fallback nếu vẫn thiếu
        if (count($related_ids) < $limit) {
            $fallback = get_posts([
                'post_type' => $post_type,
                'posts_per_page' => $limit - count($related_ids),
                'post__not_in' => array_merge([$post_id], $related_ids),
                'orderby' => 'date',
                'order' => 'DESC',
                'fields' => 'ids',
            ]);

            $related_ids = array_merge($related_ids, $fallback);
        }

        $results = [];
        foreach ($related_ids as $id) {
            $results[] = [
                'id' => $id,
                'url' => get_permalink($id),
                'title' => get_the_title($id),
                'excerpt' => get_the_excerpt($id),
                'thumbnail' => get_the_post_thumbnail_url($id, 'medium') ?: NONE_IMAGE,
                'post_date' => get_the_date('d/m/Y', $id),
            ];
        }
        return $results;
    }
}


if (!function_exists('search_posts')) {
    // search_posts('wordpress', 10, 1, ['post', 'page', 'product']);
    // search_posts('wordpress', 10, 1, 'post');
    // search_posts('wordpress');
    function search_posts($keyword = '', $limit = 10, $paged = 1, $post_type = null)
    {
        if (empty($keyword)) {
            return new WP_Query();
        }

        if (empty($post_type)) {
            $post_type = 'any';
        } elseif (is_string($post_type)) {
            $post_type = [$post_type];
        }

        $args = [
            'post_type' => $post_type,
            'posts_per_page' => intval($limit),
            's' => sanitize_text_field($keyword),
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
            'paged' => intval($paged),
        ];

        return new WP_Query($args);
    }
}

if (!function_exists('send_mail')) {
    function send_mail($sitename, $to, $from, $subject, $message)
    {
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . $sitename . ' <' . $from . '>'
        );

        wp_mail($to, $subject, $message, $headers);
    }
}
if (!function_exists('get_col_class')) {
    function get_col_class($count)
    {
        switch ($count) {
            case 1:
                return 'col-xl-12 col-lg-12 col-md-12';
            case 2:
                return 'col-xl-6 col-lg-6 col-md-12';
            case 3:
                return 'col-xl-4 col-lg-6 col-md-12';
            case 4:
                return 'col-xl-3 col-lg-6 col-md-12';
            default:
                return 'col-xl-3 col-lg-4 col-md-6';
        }
    }
}
if (!function_exists('get_logo_url')) {
    function get_logo_url()
    {
        if (!has_custom_logo()) {
            return '';
        }
        $custom_logo_id = get_theme_mod('custom_logo');
        $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
        return $logo ? $logo[0] : '';
    }
}

if (!function_exists('pll_map_post_ids')) {
    function pll_map_post_ids(array $post_ids): array
    {
        if (!function_exists('pll_get_post')) {
            return $post_ids;
        }

        $lang = pll_current_language();
        $mapped = [];

        foreach ($post_ids as $id) {
            $translated_id = pll_get_post((int) $id, $lang);
            if ($translated_id) {
                $mapped[] = $translated_id;
            }
        }

        return $mapped;
    }
}

if (!function_exists('update_acf_if_exists')) {
    function update_acf_if_exists($field, $post_key, $object_id, $sanitize_callback = 'sanitize_text_field')
    {

        if (isset($_POST[$post_key]) && $_POST[$post_key] !== '') {

            $value = $_POST[$post_key];

            if (is_callable($sanitize_callback)) {
                $value = call_user_func($sanitize_callback, $value);
            }

            update_field($field, $value, $object_id);
        }
    }
}

/**
 * Upload file và lưu vào ACF user field
 *
 * @param string $file_input_name  Name của input file (ví dụ: user_cv_file)
 * @param int    $user_id          ID user
 * @param string $acf_field_name   Tên field ACF
 * @return int|false               Attachment ID hoặc false nếu lỗi
 */
// function upload_user_file_to_acf($file_input_name, $user_id, $acf_field_name)
// {
//     if (empty($_FILES[$file_input_name]['name'])) {
//         return false;
//     }

//     if (!function_exists('wp_handle_upload')) {
//         require_once ABSPATH . 'wp-admin/includes/file.php';
//     }

//     $uploadedfile = $_FILES[$file_input_name];

//     $upload_overrides = [
//         'test_form' => false
//     ];

//     $movefile = wp_handle_upload($uploadedfile, $upload_overrides);

//     if (!$movefile || isset($movefile['error'])) {
//         return false;
//     }

//     // Tạo attachment
//     $attachment = [
//         'post_mime_type' => $movefile['type'],
//         'post_title' => sanitize_file_name($uploadedfile['name']),
//         'post_content' => '',
//         'post_status' => 'inherit'
//     ];

//     $attach_id = wp_insert_attachment($attachment, $movefile['file']);

//     require_once ABSPATH . 'wp-admin/includes/image.php';

//     wp_update_attachment_metadata(
//         $attach_id,
//         wp_generate_attachment_metadata($attach_id, $movefile['file'])
//     );

//     // Lưu vào ACF user field
//     update_field($acf_field_name, $attach_id, 'user_' . $user_id);

//     return $attach_id;
// }

/**
 * Upload file và trả về attachment_id + url
 *
 * @param string $file_input_name  Name input file
 * @param array  $allowed_ext      Ví dụ: ['pdf','doc','docx']
 * @param int    $max_size_mb      Dung lượng tối đa (MB)
 * @return array
 */
if(!function_exists('upload_file')){
    function upload_file($file_input_name, $allowed_ext = [], $max_size_mb = 2)
    {
        if (empty($_FILES[$file_input_name]['name'])) {
            return [
                'success' => true,
                'attachment_id' => null,
                'url' => '',
                'file_name' => '',
                'message' => ''
            ];
        }
    
        $file = $_FILES[$file_input_name];
        $max_size_bytes = $max_size_mb * 1024 * 1024;
    
        if ($file['size'] > $max_size_bytes) {
            return [
                'success' => false,
                'message' => 'The file exceeds the maximum allowed size of ' . $max_size_mb . 'MB.'
            ];
        }
    
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
        if (!empty($allowed_ext) && !in_array($file_ext, $allowed_ext)) {
            return [
                'success' => false,
                'message' => 'The file format is not supported.'
            ];
        }
    
        if (!function_exists('wp_handle_upload')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }
    
        $movefile = wp_handle_upload($file, ['test_form' => false]);
    
        if (!$movefile || isset($movefile['error'])) {
            return [
                'success' => false,
                'message' => $movefile['error'] ?? 'File upload failed.'
            ];
        }
    
        $attachment = [
            'post_mime_type' => $movefile['type'],
            'post_title' => sanitize_file_name($file['name']),
            'post_content' => '',
            'post_status' => 'inherit'
        ];
    
        $attach_id = wp_insert_attachment($attachment, $movefile['file']);
    
        require_once ABSPATH . 'wp-admin/includes/image.php';
    
        wp_update_attachment_metadata(
            $attach_id,
            wp_generate_attachment_metadata($attach_id, $movefile['file'])
        );
    
        return [
            'success' => true,
            'attachment_id' => $attach_id,
            'url' => esc_url_raw($movefile['url']),
            'file_name' => basename($movefile['file']),
            'message' => 'File uploaded successfully.'
        ];
    }
}