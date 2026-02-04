<?php
/**
 * Pagination Component (Universal)
 */

$pagination = get_query_var('pagination');

if (!$pagination || $pagination->total_pages <= 1) {
    return;
}

$current = max(1, (int) $pagination->current_page);
$total = (int) $pagination->total_pages;
$range = 2;

// Giữ toàn bộ query, loại bỏ page cũ
$base_url = remove_query_arg(['paged', 'page']);
?>

<ul class="pagination-wrap text-center mt-30">

    <!-- PREVIOUS -->
    <?php if ($current > 1): ?>
        <li>
            <a href="<?= pagination_url($base_url, $current - 1) ?>">
                <i class="fa-solid fa-angles-left"></i>
            </a>
        </li>
    <?php endif; ?>

    <!-- FIRST -->
    <?php if ($current > ($range + 2)): ?>
        <li><a href="<?= pagination_url($base_url, 1) ?>">1</a></li>
        <li class="disabled"><span>…</span></li>
    <?php endif; ?>

    <!-- MIDDLE -->
    <?php
    $start = max(1, $current - $range);
    $end = min($total, $current + $range);

    for ($i = $start; $i <= $end; $i++):
        ?>
        <li>
            <a href="<?= pagination_url($base_url, $i) ?>" class="<?= $i === $current ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        </li>
    <?php endfor; ?>

    <!-- LAST -->
    <?php if ($current < ($total - $range - 1)): ?>
        <li class="disabled"><span>…</span></li>
        <li><a href="<?= pagination_url($base_url, $total) ?>"><?= $total ?></a></li>
    <?php endif; ?>

    <!-- NEXT -->
    <?php if ($current < $total): ?>
        <li>
            <a href="<?= pagination_url($base_url, $current + 1) ?>">
                <i class="fa-solid fa-angles-right"></i>
            </a>
        </li>
    <?php endif; ?>

</ul>