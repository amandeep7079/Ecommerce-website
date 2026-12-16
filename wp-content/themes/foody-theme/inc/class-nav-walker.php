<?php
defined( 'ABSPATH' ) || exit;

/**
 * Outputs wp_nav_menu() in the exact markup of the Bootstrap 5 template navbar.
 * Use with 'items_wrap' => '%3$s' and 'container' => false.
 */
class Foody_Nav_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<div class="dropdown-menu m-0">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</div>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes      = (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$active       = (bool) array_intersect( array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent', 'current_page_item' ), $classes );

		$title  = apply_filters( 'the_title', $item->title, $item->ID );
		$url    = ! empty( $item->url ) ? $item->url : '#';
		$target = ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
		$rel    = ! empty( $item->xfn ) ? ' rel="' . esc_attr( $item->xfn ) . '"' : '';

		if ( 0 === $depth ) {
			if ( $has_children ) {
				$output .= '<div class="nav-item dropdown">';
				$output .= '<a href="' . esc_url( $url ) . '" class="nav-link dropdown-toggle' . ( $active ? ' active' : '' ) . '" data-bs-toggle="dropdown"' . $target . $rel . '>' . esc_html( $title ) . '</a>';
			} else {
				$output .= '<a href="' . esc_url( $url ) . '" class="nav-item nav-link' . ( $active ? ' active' : '' ) . '"' . $target . $rel . '>' . esc_html( $title ) . '</a>';
			}
		} else {
			$output .= '<a href="' . esc_url( $url ) . '" class="dropdown-item' . ( $active ? ' active' : '' ) . '"' . $target . $rel . '>' . esc_html( $title ) . '</a>';
		}
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( 0 === $depth && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
			$output .= '</div>';
		}
	}
}
