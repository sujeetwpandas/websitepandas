<?php

class Bootstrap_5_Navwalker extends Walker_Nav_Menu {

    // Start Level
    function start_lvl(&$output, $depth = 0, $args = null) {

        $submenu = ($depth > 0) ? ' sub-menu' : '';

        $output .= "\n<ul class=\"dropdown-menu{$submenu}\">\n";
    }

    // Start Element
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {

        $classes = empty($item->classes) ? array() : (array) $item->classes;

        $has_children = in_array('menu-item-has-children', $classes);

        if ($has_children && $depth === 0) {
            $classes[] = 'dropdown';
        }

        if ($has_children && $depth > 0) {
            $classes[] = 'dropdown-submenu position-relative';
        }

        $class_names = join(' ', array_filter($classes));

        $output .= '<li class="' . esc_attr($class_names) . '">';

        $attributes = '';

        if (!empty($item->url)) {
            $attributes .= ' href="' . esc_attr($item->url) . '"';
        }

        // Main Parent
        if ($depth === 0) {

            $link_class = 'nav-link';

            if ($has_children) {
                $link_class .= ' dropdown-toggle';
                $attributes .= ' data-bs-toggle="dropdown"';
            }

        } else {

            $link_class = 'dropdown-item';

            if ($has_children) {
                $link_class .= ' dropdown-toggle';
            }
        }

        $item_output  = '<a class="' . $link_class . '"' . $attributes . '>';
        $item_output .= apply_filters('the_title', $item->title, $item->ID);
        $item_output .= '</a>';

        $output .= $item_output;
    }
}