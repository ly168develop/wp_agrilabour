<?php
if (!defined('ABSPATH')) {
    exit;
}

function show_message_action()
{
    if (empty($_GET['update']) && empty($_GET['delete'])) {
        return;
    }

    if (!empty($_GET['update'])) {

        if ($_GET['update'] === 'success') {
            echo '<div class="cs-notice notice notice-success is-dismissible"><p>Update success.</p></div>';
        } elseif ($_GET['update'] === 'nochange') {
            echo '<div class="cs-notice notice notice-warning is-dismissible"><p>No changes.</p></div>';
        } else {
            echo '<div class="cs-notice notice notice-error is-dismissible"><p>Update failed.</p></div>';
        }
    }

    if (!empty($_GET['delete'])) {
        if ($_GET['delete'] === 'success') {
            echo '<div class="cs-notice notice notice-success is-dismissible"><p>Delete success.</p></div>';
        } else {
            echo '<div class="cs-notice notice notice-error is-dismissible"><p>Delete failed.</p></div>';
        }
    }

    ?>
    <script>
        if (window.history.replaceState) {
            const url = new URL(window.location.href);
            url.searchParams.delete('update');
            url.searchParams.delete('delete');
            window.history.replaceState({}, document.title, url.pathname + url.search);
        }
    </script>
    <?php
}

?>