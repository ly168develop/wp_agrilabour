<?php
$is_search_job = get_query_var('is_search_job');
if(!$is_search_job){
    $is_search_job = intval($_GET['search_job'] ?? 0);
}
?>
<div class="sidebar-box sidebar-search">
    <h3 class="sidebar-title"><?php _e('Search', 'damigoo-team'); ?></h3>
    <form class="search-form" action="<?php echo esc_url(home_url('/')); ?>" method="GET" role="search">
        <input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>"
            placeholder="<?php _e('Keyword...', 'damigoo-team'); ?>">
        <?php
        if ($is_search_job) { ?>
            <input type="hidden" name="search_job" value="1" />
            <?php
        } ?>
        <button type="submit" class="btn"><?php _e('Search', 'damigoo-team'); ?></button>
    </form>
</div>