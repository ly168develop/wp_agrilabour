<?php
if (!function_exists('create_apply_job_tables')) {
    add_action('init', 'create_apply_job_tables');
    function create_apply_job_tables()
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'apply_jobs';

        // Kiểm tra bảng tồn tại chưa
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
            return;
        }

        $charset_collate = $wpdb->get_charset_collate();

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $sql = "CREATE TABLE $table_name (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,

            candidate_id BIGINT(20) UNSIGNED NOT NULL,
            employer_id BIGINT(20) UNSIGNED NOT NULL,
            job_id BIGINT(20) UNSIGNED NOT NULL,

            status VARCHAR(50) DEFAULT 'pending' NOT NULL,

            experience VARCHAR(255) DEFAULT '' NOT NULL,
            resume_url TEXT NULL,
            most_recent_job VARCHAR(255) DEFAULT '' NULL,
            has_license VARCHAR(255) DEFAULT '' NULL,
            physically_fit TINYINT(1) DEFAULT 1 NOT NULL,
            start_work_date VARCHAR(255) DEFAULT '' NOT NULL,
            can_work_shifts TINYINT(1) DEFAULT 0 NOT NULL,
            willing_overtime TINYINT(1) DEFAULT 0 NOT NULL,

            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NULL,

            PRIMARY KEY (id),
            KEY candidate_id (candidate_id),
            KEY employer_id (employer_id),
            KEY job_id (job_id),
            KEY status (status),

            UNIQUE KEY candidate_employer_job_unique (candidate_id, employer_id, job_id)

        ) $charset_collate;";

        dbDelta($sql);
    }
}

?>