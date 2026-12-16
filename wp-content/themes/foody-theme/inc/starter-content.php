<?php
defined( 'ABSPATH' ) || exit;

/**
 * Import an image from the theme's assets/img directory into the WP Media Library (idempotent).
 */
function foody_import_theme_image( $filename, $title = '' ) {
	$existing = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'meta_key'       => '_foody_source_file',
		'meta_value'     => $filename,
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$src = get_template_directory() . '/assets/img/' . $filename;
	if ( ! file_exists( $src ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$upload_dir = wp_upload_dir();
	$dest_name  = wp_unique_filename( $upload_dir['path'], $filename );
	$dest_path  = trailingslashit( $upload_dir['path'] ) . $dest_name;

	if ( ! @copy( $src, $dest_path ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $dest_name, null );
	$attach   = array(
		'post_mime_type' => $filetype['type'],
		'post_title'     => $title ? $title : pathinfo( $filename, PATHINFO_FILENAME ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	);

	$attach_id = wp_insert_attachment( $attach, $dest_path );
	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return 0;
	}

	$meta = wp_generate_attachment_metadata( $attach_id, $dest_path );
	wp_update_attachment_metadata( $attach_id, $meta );
	update_post_meta( $attach_id, '_foody_source_file', $filename );

	return (int) $attach_id;
}

/**
 * Create or locate a page by slug and assign template if specified.
 */
function foody_ensure_page( $slug, $title, $template = '', $content = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		if ( $template ) {
			update_post_meta( $page->ID, '_wp_page_template', $template );
		}
		if ( 'publish' !== $page->post_status ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
		}
		return (int) $page->ID;
	}

	$id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => $content,
	) );
	if ( $id && ! is_wp_error( $id ) && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Idempotent starter content setup matching the Organic Food HTML template.
 * Safe to run multiple times; will not duplicate existing items.
 */
function foody_install_starter_content() {
	$log = array();

	// 1. Core Pages.
	$home_id     = foody_ensure_page( 'home', __( 'Home', 'foody' ) );
	$about_id    = foody_ensure_page( 'about', __( 'About Us', 'foody' ), 'template-about.php' );
	$features_id = foody_ensure_page( 'features', __( 'Our Features', 'foody' ), 'template-feature.php' );
	$testi_id    = foody_ensure_page( 'testimonials', __( 'Testimonials', 'foody' ), 'template-testimonial.php' );
	$blog_id     = foody_ensure_page( 'blog', __( 'Blog Grid', 'foody' ) );
	$contact_id  = foody_ensure_page( 'contact', __( 'Contact Us', 'foody' ), 'template-contact.php' );

	if ( $home_id && $blog_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
		update_option( 'page_for_posts', $blog_id );
		$log[] = 'Configured static Home and Blog pages.';
	}

	// 2. Hero Slides CPT (only if none exist).
	$existing_slides = get_posts( array( 'post_type' => 'foody_slide', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( empty( $existing_slides ) ) {
		$shop_url    = foody_shop_url();
		$feature_url = get_permalink( $features_id );
		$about_url   = get_permalink( $about_id );

		$slides_data = array(
			array(
				'title' => 'Organic Food Is Good For Health',
				'img'   => 'carousel-1.jpg',
				'b1t'   => 'Products',
				'b1u'   => $shop_url,
				'b2t'   => 'Services',
				'b2u'   => $feature_url,
				'order' => 1,
			),
			array(
				'title' => 'Natural Food Is Always Healthy',
				'img'   => 'carousel-2.jpg',
				'b1t'   => 'Products',
				'b1u'   => $shop_url,
				'b2t'   => 'Services',
				'b2u'   => $about_url,
				'order' => 2,
			),
		);
		foreach ( $slides_data as $s ) {
			$sid = wp_insert_post( array(
				'post_type'   => 'foody_slide',
				'post_status' => 'publish',
				'post_title'  => $s['title'],
				'menu_order'  => $s['order'],
			) );
			if ( $sid && ! is_wp_error( $sid ) ) {
				update_post_meta( $sid, '_foody_btn1_text', $s['b1t'] );
				update_post_meta( $sid, '_foody_btn1_url', $s['b1u'] );
				update_post_meta( $sid, '_foody_btn2_text', $s['b2t'] );
				update_post_meta( $sid, '_foody_btn2_url', $s['b2u'] );
				$att = foody_import_theme_image( $s['img'], $s['title'] );
				if ( $att ) {
					set_post_thumbnail( $sid, $att );
				}
			}
		}
		$log[] = 'Seeded 2 Hero Slides.';
	}

	// 3. Features CPT (only if none exist).
	$existing_features = get_posts( array( 'post_type' => 'foody_feature', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( empty( $existing_features ) ) {
		$features_data = array(
			array(
				'title' => 'Natural Process',
				'text'  => 'Grown with traditional, chemical-free methods that respect the soil, water, and natural growing seasons.',
				'img'   => 'icon-1.png',
				'url'   => get_permalink( $features_id ),
				'order' => 1,
			),
			array(
				'title' => 'Organic Products',
				'text'  => 'A wide selection of certified organic vegetables, seasonal fruits, and farm-fresh pantry staples.',
				'img'   => 'icon-2.png',
				'url'   => foody_shop_url(),
				'order' => 2,
			),
			array(
				'title' => 'Biologically Safe',
				'text'  => 'Tested and handled under strict hygiene standards so every harvest reaches your kitchen safe and fresh.',
				'img'   => 'icon-3.png',
				'url'   => get_permalink( $about_id ),
				'order' => 3,
			),
		);
		foreach ( $features_data as $f ) {
			$fid = wp_insert_post( array(
				'post_type'    => 'foody_feature',
				'post_status'  => 'publish',
				'post_title'   => $f['title'],
				'post_content' => $f['text'],
				'post_excerpt' => $f['text'],
				'menu_order'   => $f['order'],
			) );
			if ( $fid && ! is_wp_error( $fid ) ) {
				update_post_meta( $fid, '_foody_btn_text', 'Read More' );
				update_post_meta( $fid, '_foody_btn_url', $f['url'] );
				$att = foody_import_theme_image( $f['img'], $f['title'] );
				if ( $att ) {
					set_post_thumbnail( $fid, $att );
				}
			}
		}
		$log[] = 'Seeded 3 Features.';
	}

	// 4. Testimonials CPT (only if none exist).
	$existing_testi = get_posts( array( 'post_type' => 'foody_testimonial', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( empty( $existing_testi ) ) {
		$testis = array(
			array(
				'name' => 'Priya Sharma',
				'prof' => 'Nutritionist',
				'text' => 'The tomatoes and leafy greens arrive crisp and chemical-free every single week. You can truly taste the farm freshness.',
				'img'  => 'testimonial-1.jpg',
			),
			array(
				'name' => 'Rohan Mehta',
				'prof' => 'Executive Chef',
				'text' => 'As a chef, ingredient quality is everything. Foody consistently delivers ripe, aromatic organic produce on time.',
				'img'  => 'testimonial-2.jpg',
			),
			array(
				'name' => 'Ananya Verma',
				'prof' => 'Home Baker',
				'text' => 'I switched all my family groceries to Foody last year. Their seasonal fruits and fresh herbs are unbeatable.',
				'img'  => 'testimonial-3.jpg',
			),
			array(
				'name' => 'Vikram Patel',
				'prof' => 'Fitness Coach',
				'text' => 'Clean, certified organic food without hassle. Ordering online takes two minutes and packaging is eco-friendly.',
				'img'  => 'testimonial-4.jpg',
			),
		);
		foreach ( $testis as $t ) {
			$tid = wp_insert_post( array(
				'post_type'    => 'foody_testimonial',
				'post_status'  => 'publish',
				'post_title'   => $t['name'],
				'post_content' => $t['text'],
			) );
			if ( $tid && ! is_wp_error( $tid ) ) {
				update_post_meta( $tid, '_foody_profession', $t['prof'] );
				$att = foody_import_theme_image( $t['img'], $t['name'] );
				if ( $att ) {
					set_post_thumbnail( $tid, $att );
				}
			}
		}
		$log[] = 'Seeded 4 Testimonials.';
	}

	// 5. WooCommerce Categories & Products (only if no products exist).
	if ( class_exists( 'WC_Product_Simple' ) ) {
		$cat_map = array();
		foreach ( array( 'vegetable' => 'Vegetable', 'fruits' => 'Fruits', 'fresh' => 'Fresh' ) as $slug => $label ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( ! $term ) {
				$res = wp_insert_term( $label, 'product_cat', array( 'slug' => $slug ) );
				if ( ! is_wp_error( $res ) ) {
					$cat_map[ $slug ] = (int) $res['term_id'];
				}
			} else {
				$cat_map[ $slug ] = (int) $term->term_id;
			}
		}

		$existing_prods = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( empty( $existing_prods ) ) {
			$products = array(
				array(
					'name'  => 'Fresh Organic Tomato',
					'sku'   => 'FOODY-001',
					'reg'   => '29.00',
					'sale'  => '19.00',
					'img'   => 'product-1.jpg',
					'cats'  => array( 'vegetable', 'fresh' ),
					'short' => 'Sun-ripened heirloom organic tomatoes harvested daily without synthetic pesticides.',
				),
				array(
					'name'  => 'Golden Sweet Pineapple',
					'sku'   => 'FOODY-002',
					'reg'   => '35.00',
					'sale'  => '24.00',
					'img'   => 'product-2.jpg',
					'cats'  => array( 'fruits', 'fresh' ),
					'short' => 'Juicy, naturally sweet tropical pineapple grown on certified organic estates.',
				),
				array(
					'name'  => 'Red Chili Pepper',
					'sku'   => 'FOODY-003',
					'reg'   => '22.00',
					'sale'  => '15.00',
					'img'   => 'product-3.jpg',
					'cats'  => array( 'vegetable' ),
					'short' => 'Crisp, fiery red organic chilies packed with natural flavor and antioxidants.',
				),
				array(
					'name'  => 'Farm Fresh Strawberry',
					'sku'   => 'FOODY-004',
					'reg'   => '39.00',
					'sale'  => '29.00',
					'img'   => 'product-4.jpg',
					'cats'  => array( 'fruits', 'fresh' ),
					'short' => 'Hand-picked sweet strawberries packed immediately after morning harvest.',
				),
				array(
					'name'  => 'Organic Green Cucumber',
					'sku'   => 'FOODY-005',
					'reg'   => '18.00',
					'sale'  => '12.00',
					'img'   => 'product-5.jpg',
					'cats'  => array( 'vegetable', 'fresh' ),
					'short' => 'Cooling, crunchy greenhouse organic cucumbers ideal for salads and detox.',
				),
				array(
					'name'  => 'Vine Ripened Cherry Tomato',
					'sku'   => 'FOODY-006',
					'reg'   => '26.00',
					'sale'  => '19.00',
					'img'   => 'product-6.jpg',
					'cats'  => array( 'vegetable' ),
					'short' => 'Sweet, bite-sized cherry tomatoes bursting with natural garden flavor.',
				),
				array(
					'name'  => 'Heirloom Organic Potato',
					'sku'   => 'FOODY-007',
					'reg'   => '20.00',
					'sale'  => '',
					'img'   => 'product-7.jpg',
					'cats'  => array( 'vegetable' ),
					'short' => 'Earthy, nutrient-rich organic potatoes grown in mineral-dense composted soil.',
				),
				array(
					'name'  => 'Organic Green Banana',
					'sku'   => 'FOODY-008',
					'reg'   => '24.00',
					'sale'  => '18.00',
					'img'   => 'product-8.jpg',
					'cats'  => array( 'fruits', 'fresh' ),
					'short' => 'Naturally ripened, chemical-free bananas rich in potassium and natural energy.',
				),
			);

			foreach ( $products as $item ) {
				$product = new WC_Product_Simple();
				$product->set_name( $item['name'] );
				$product->set_status( 'publish' );
				$product->set_catalog_visibility( 'visible' );
				$product->set_sku( $item['sku'] );
				$product->set_regular_price( $item['reg'] );
				if ( '' !== $item['sale'] ) {
					$product->set_sale_price( $item['sale'] );
				}
				$product->set_short_description( $item['short'] );
				$product->set_description( $item['short'] . ' Grown with 100% organic farming practices, zero synthetic fertilizers, and delivered fresh from our partner farms.' );
				$product->set_manage_stock( true );
				$product->set_stock_quantity( 50 );
				$product->set_stock_status( 'instock' );

				$term_ids = array();
				foreach ( $item['cats'] as $cslug ) {
					if ( isset( $cat_map[ $cslug ] ) ) {
						$term_ids[] = $cat_map[ $cslug ];
					}
				}
				if ( $term_ids ) {
					$product->set_category_ids( $term_ids );
				}

				$att = foody_import_theme_image( $item['img'], $item['name'] );
				if ( $att ) {
					$product->set_image_id( $att );
				}
				$product->save();
			}
			$log[] = 'Seeded 3 WooCommerce Categories and 8 Organic Products.';
		}
	}

	// 6. Blog Posts (seed 6 organic posts if <= 1 default post exists).
	$pub_posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 10 ) );
	if ( count( $pub_posts ) <= 1 ) {
		$blog_items = array(
			array(
				'title' => 'How to cultivate organic fruits and vegetables in own farm',
				'img'   => 'blog-1.jpg',
				'body'  => 'Growing organic produce starts with living soil. By composting kitchen scraps, rotating crops each season, and inviting beneficial pollinators, any farm or backyard garden can thrive without synthetic chemicals.',
			),
			array(
				'title' => 'Why seasonal organic produce tastes noticeably fresher',
				'img'   => 'blog-2.jpg',
				'body'  => 'Produce harvested at peak ripeness in its natural season retains more vitamins, natural sugars, and aroma compared to long-haul cold-stored items.',
			),
			array(
				'title' => 'Natural pest control methods used by certified organic growers',
				'img'   => 'blog-3.jpg',
				'body'  => 'Instead of harsh sprays, organic farms rely on companion planting, neem extracts, and ladybugs to keep crops naturally balanced and safe for your family.',
			),
			array(
				'title' => '5 easy farm-to-table salads using summer organic greens',
				'img'   => 'blog-2.jpg',
				'body'  => 'Combine crisp organic cucumbers, heirloom tomatoes, fresh basil, and cold-pressed olive oil for vibrant meals ready in under ten minutes.',
			),
			array(
				'title' => 'Understanding organic soil health and rainwater harvesting',
				'img'   => 'blog-3.jpg',
				'body'  => 'Healthy soil acts like a sponge. Cover cropping and mulching lock in moisture, reduce irrigation needs, and nourish deep root systems naturally.',
			),
			array(
				'title' => 'How to store fresh organic vegetables so they stay crisp longer',
				'img'   => 'blog-1.jpg',
				'body'  => 'Keep root vegetables in cool dark spaces, wrap leafy greens in damp breathable cloth, and leave ripe tomatoes at room temperature for peak flavor.',
			),
		);
		foreach ( $blog_items as $b ) {
			$pid = wp_insert_post( array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $b['title'],
				'post_content' => '<p>' . $b['body'] . '</p><p>At our farms, every harvest follows strict organic standards from seed selection to doorstep delivery.</p>',
			) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				$att = foody_import_theme_image( $b['img'], $b['title'] );
				if ( $att ) {
					set_post_thumbnail( $pid, $att );
				}
			}
		}
		$log[] = 'Seeded 6 Blog Posts.';
	}

	// 7. Navigation Menus (Primary & Footer).
	$locations = get_nav_menu_locations();
	if ( empty( $locations['primary'] ) ) {
		$menu_name = 'Primary Menu';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu_obj ? $menu_obj->term_id : wp_create_nav_menu( $menu_name );

		if ( ! is_wp_error( $menu_id ) && 0 === count( wp_get_nav_menu_items( $menu_id ) ) ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => __( 'Home', 'foody' ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $home_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => __( 'About Us', 'foody' ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $about_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
			$shop_id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
			if ( $shop_id > 0 ) {
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => __( 'Products', 'foody' ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $shop_id,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				) );
			}
			$pages_parent = wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'  => __( 'Pages', 'foody' ),
				'menu-item-url'    => '#',
				'menu-item-type'   => 'custom',
				'menu-item-status' => 'publish',
			) );
			if ( ! is_wp_error( $pages_parent ) ) {
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => __( 'Blog Grid', 'foody' ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $blog_id,
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $pages_parent,
					'menu-item-status'    => 'publish',
				) );
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => __( 'Our Features', 'foody' ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $features_id,
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $pages_parent,
					'menu-item-status'    => 'publish',
				) );
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => __( 'Testimonial', 'foody' ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $testi_id,
					'menu-item-type'      => 'post_type',
					'menu-item-parent-id' => $pages_parent,
					'menu-item-status'    => 'publish',
				) );
			}
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => __( 'Contact Us', 'foody' ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $contact_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
		}
		$locations['primary'] = (int) $menu_id;
		$log[]                = 'Created Primary Menu.';
	}

	if ( empty( $locations['footer'] ) ) {
		$f_name = 'Footer Quick Links';
		$f_obj  = wp_get_nav_menu_object( $f_name );
		$f_id   = $f_obj ? $f_obj->term_id : wp_create_nav_menu( $f_name );
		if ( ! is_wp_error( $f_id ) && 0 === count( wp_get_nav_menu_items( $f_id ) ) ) {
			wp_update_nav_menu_item( $f_id, 0, array(
				'menu-item-title'     => __( 'About Us', 'foody' ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $about_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
			wp_update_nav_menu_item( $f_id, 0, array(
				'menu-item-title'     => __( 'Contact Us', 'foody' ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $contact_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
			wp_update_nav_menu_item( $f_id, 0, array(
				'menu-item-title'     => __( 'Our Features', 'foody' ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $features_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
			if ( function_exists( 'wc_get_page_id' ) ) {
				foreach ( array( 'shop' => __( 'Shop', 'foody' ), 'cart' => __( 'Cart', 'foody' ), 'myaccount' => __( 'My Account', 'foody' ) ) as $wc_key => $wc_label ) {
					$wc_pid = (int) wc_get_page_id( $wc_key );
					if ( $wc_pid > 0 ) {
						wp_update_nav_menu_item( $f_id, 0, array(
							'menu-item-title'     => $wc_label,
							'menu-item-object'    => 'page',
							'menu-item-object-id' => $wc_pid,
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						) );
					}
				}
			}
		}
		$locations['footer'] = (int) $f_id;
		$log[]               = 'Created Footer Quick Links Menu.';
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	// 8. Live WooCommerce Store + Clean Permalinks.
	if ( class_exists( 'WooCommerce' ) ) {
		update_option( 'woocommerce_coming_soon', 'no' );
		update_option( 'woocommerce_store_pages_only', 'no' );
	}
	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();

	return $log;
}
