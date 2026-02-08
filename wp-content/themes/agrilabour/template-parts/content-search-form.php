<div class="sidebar-box sidebar-search">
    <h3 class="sidebar-title">Search</h3>
    <form class="search-form" action="<?php echo esc_url(home_url('/')); ?>" method="GET" role="search">
        <input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Keyword...">
        <button type="submit" class="btn">Search</button>
    </form>
</div>