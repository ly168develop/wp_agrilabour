<?php
/**
 * Template Name: News
 */

$queried_object = get_queried_object();
$term_id = $queried_object?->term_id ?? 0;
$term_title = $queried_object?->name ?? '';
$paged = $_GET['pag'] ?? 1;
$news_obj = get_news_list(12, $paged, $term_id);
$news = $news_obj?->data ?? [];
$news_page = get_introduce_template_page(TEMPLATES_PAGE . '-news.php', ['title', 'subtitle']);

$page_id = $news_page?->page_id ?? 0;
$banner_url = get_the_post_thumbnail_url($page_id, 'full') ?? '';
$banner_attr = $banner_url != '' ? 'style="background-image: url(' . esc_url($banner_url) . '); "' : '';
?>
<?php get_header(); ?>
<div class="template-single-page">
    <section class="template-header" <?php echo $banner_attr; ?>>
        <div class="template-header__overlay"></div>
        <div class="container">
            <div class="template-header__content">
                <h2><?php echo esc_html($term_id > 0 ? $term_title : $post?->post_title); ?></h2>
            </div>
            <?php create_custom_breadcrumb(); ?>
        </div>
    </section>
    <section class="news section-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-6 col-sm-12">
                    <div class="row">
                        <?php
                        if (!empty($news) && is_array($news)) {
                            foreach ($news as $key => $item) { ?>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <?php get_template_part(TEMPLATES_PARTS_ITEM, 'item-news', ['item' => $item, 'key' => $key]); ?>
                                </div>
                                <?php
                            }
                        } ?>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="pagination justify-content-center">
                                <?php
                                $pagination = (object) [
                                    'current_page' => (int) $news_obj?->pagination->current_page,
                                    'total_pages' => (int) $news_obj?->pagination->total_pages,
                                ];

                                if ($pagination->total_pages > 1) {
                                    set_query_var('pagination', $pagination);
                                    get_template_part(TEMPLATES_PARTS, 'pagination');
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <?php echo get_template_part(TEMPLATES_PARTS, 'sidebar'); ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?php get_footer(); ?>