<?php
class Custom_Menu_Walker extends Walker_Nav_Menu
{
    /* ===== START <ul> ===== */
    public function start_lvl( &$output, $depth = 0, $args = null )
    {
        $indent = str_repeat("\t", $depth);

        $classes = [
            'sub-menu',
            'menu-level',
            'menu-level-' . ($depth + 1),
        ];

        $class_names = implode(' ', $classes);

        $output .= "\n$indent<ul class=\"" . esc_attr($class_names) . "\">\n";
    }

    /* ===== START <li> ===== */
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 )
    {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        /* ===== LI CLASSES ===== */
        $classes = empty($item->classes) ? [] : (array) $item->classes;

        $classes[] = 'menu-item-level-' . $depth;

        if (
            in_array('current-menu-item', $classes) ||
            in_array('current-menu-parent', $classes) ||
            in_array('current-menu-ancestor', $classes)
        ) {
            $classes[] = 'is-active';
        }

        $class_names = implode(' ', array_map('esc_attr', $classes));

        $output .= $indent . '<li class="' . $class_names . '">';

        /* ===== A ATTRIBUTES ===== */
        $atts           = '';
        $atts .= ! empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $atts .= ! empty($item->target)      ? ' target="' . esc_attr($item->target) . '"' : '';
        $atts .= ! empty($item->xfn)         ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $atts .= ! empty($item->url)         ? ' href="' . esc_url($item->url) . '"' : ' href="#"';

        /* ===== A CLASSES ===== */
        $a_classes = [
            'menu-link',
            'menu-link-level-' . $depth,
        ];

        if (in_array('menu-item-has-children', $classes)) {
            $a_classes[] = 'has-children';
        }

        $atts .= ' class="' . esc_attr(implode(' ', $a_classes)) . '"';

        /* ===== OUTPUT ===== */
        $title = apply_filters('the_title', $item->title, $item->ID);

        $item_output  = $args->before ?? '';
        $item_output .= '<a' . $atts . '>';
        $item_output .= $args->link_before ?? '';
        $item_output .= esc_html($title);
        $item_output .= $args->link_after ?? '';
        $item_output .= '</a>';
        $item_output .= $args->after ?? '';

        /* ===== CARET ICON (optional) ===== */
        if (in_array('menu-item-has-children', $classes)) {
            $item_output .= '<div class="menu-caret" aria-hidden="true"><i class="fa-solid fa-caret-down"></i></div>';
        }

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

    /* ===== END <li> ===== */
    public function end_el( &$output, $item, $depth = 0, $args = null )
    {
        $output .= "</li>\n";
    }
}
