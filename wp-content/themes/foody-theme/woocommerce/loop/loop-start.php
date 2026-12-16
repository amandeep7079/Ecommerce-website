<?php
/**
 * Product loop start – Bootstrap grid instead of <ul class="products">.
 *
 * @package Foody
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="row g-4 foody-products columns-<?php echo esc_attr( wc_get_loop_prop( 'columns' ) ); ?>">
