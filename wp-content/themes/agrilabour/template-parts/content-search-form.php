<div class="sidebar-box sidebar-search">
    <h3 class="sidebar-title"><?php _e('Search', 'damigoo-team'); ?></h3>
    <form class="search-form" action="<?php echo esc_url(home_url('/')); ?>" method="GET" role="search">
        <input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php _e('Keyword...', 'damigoo-team'); ?>">
        <button type="submit" class="btn"><?php _e('Search', 'damigoo-team'); ?></button>
    </form>
</div>