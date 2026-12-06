<?php
// Function map
// - Admin setup: aw_slider(), slider_metaboxes(), slider_settings_save().
// - Storefront rendering: slider_shortcode(), get_sliders().
Class aw_slider {

	public $sliders;

	public function __construct() {
		$this->sliders = $this->_get_sliders();

		add_action( 'init', array( $this, 'aw_slider' ) );
		add_action( 'cmb2_admin_init', array( $this, 'slider_metaboxes' ) );
		add_shortcode( 'aw-slider', array( $this, 'slider_shortcode' ) );

		// settings slider for single product page
		add_action( 'admin_menu', array( $this, 'slider_menu_page' ) );
		add_action( 'admin_init', array( $this, 'slider_settings_save' ) );

	}

	function aw_slider()  {

		register_post_type( 'aw-slider', array(
			'description' => __( 'Slider Items', AW_TEXTDOMAIN ),
			'labels' => array(
				'name'               => esc_html__( 'Sliders',                   AW_TEXTDOMAIN ),
				'singular_name'      => esc_html__( 'Slider',                    AW_TEXTDOMAIN ),
				'menu_name'          => esc_html__( 'Slider',                  AW_TEXTDOMAIN ),
				'all_items'          => esc_html__( 'All Sliders',               AW_TEXTDOMAIN ),
				'add_new'            => esc_html__( 'Add New',                    AW_TEXTDOMAIN ),
				'add_new_item'       => esc_html__( 'Add New Slider',            AW_TEXTDOMAIN ),
				'edit_item'          => esc_html__( 'Edit Slider',               AW_TEXTDOMAIN ),
				'new_item'           => esc_html__( 'New Slider',                AW_TEXTDOMAIN ),
				'view_item'          => esc_html__( 'View Slider',               AW_TEXTDOMAIN ),
				'search_items'       => esc_html__( 'Search Sliders',            AW_TEXTDOMAIN ),
				'not_found'          => esc_html__( 'No Sliders found',          AW_TEXTDOMAIN ),
				'not_found_in_trash' => esc_html__( 'No Sliders found in Trash', AW_TEXTDOMAIN ),
			),
			'register_meta_box_cb' => array( $this, 'shortcode_metabox' ),
			'supports' => array(
				'title',
				'thumbnail',
			),
			'rewrite' => array(
				'slug'       => 'slider',
				'with_front' => false,
				'feeds'      => true,
				'pages'      => true,
			),
			'public'          => true,
			'show_ui'         => true,
			'menu_position'   => 20,                    
			'menu_icon'       => 'dashicons-images-alt', 
			'capability_type' => 'page',
			'map_meta_cap'    => true,
			'has_archive'     => true,
			'query_var'       => 'aw-slider',
		) );

	}


	function slider_metaboxes() {

		/**
		 * Category slider at home page
		 */
		$cmb = new_cmb2_box( 
				array(
					'id'            => 'image-slider',
					'title'         => __( 'Image Slider', AW_TEXTDOMAIN ),
					'object_types'  => array( 'aw-slider' ), // Post type
					'context'       => 'normal',
					'priority'      => 'high',
					'show_names'    => true, // Show field names on the left
				) 
			);

		$cmb->add_field( array(
			'name'    => 'Title',
			'default' => '',
			'id'      => 'image_slider_title',
			'type'    => 'text',
		) );

		$slider_group_id = $cmb->add_field( array(
			'id'          => 'slide_group',
			'type'        => 'group',
			'repeatable'  => true,
			'options'     => array(
				'group_title'   => 'Image {#}',
				'add_button'    => 'Add Another Slide',
				'remove_button' => 'Remove Slide',
				'closed'        => true,  // Repeater fields closed by default - neat & compact.
				'sortable'      => true,  // Allow changing the order of repeated groups.
			),
		) );

		$cmb->add_group_field( $slider_group_id, array(
			'name' => 'Text',
			'desc' => 'text',
			'id'   => 'slider-text',
			'type' => 'text',
		) );

		$cmb->add_group_field( $slider_group_id, array(
			'name' => 'link',
			'desc' => 'link url',
			'id'   => 'slider-link',
			'type' => 'text',
		) );

		$cmb->add_group_field( $slider_group_id, array(
			'name' => 'Image',
			'desc' => 'Upload an image or enter an URL.',
			'id'   => 'img',
			'type' => 'file',
			'text'    => array(
				'add_upload_file_text' => 'Add File' // Change upload button text. Default: "Add or Upload File"
			),
			'preview_size' => 'large',
		) );

		/**
		 *  Product Slider
		 */
		$cmb2 = new_cmb2_box( 
				array(
					'id'            => 'product-slider',
					'title'         => __( 'Product Slider', AW_TEXTDOMAIN ),
					'object_types'  => array( 'aw-slider' ), // Post type
					'context'       => 'normal',
					'priority'      => 'high',
					'show_names'    => true, // Show field names on the left
				) 
			);

		$cmb2->add_field( array(
			'name'    => 'Title',
			'default' => '',
			'id'      => 'product_slider_title',
			'type'    => 'text',
		) );

		$product_group_id = $cmb2->add_field( array(
			'id'          => 'product_group',
			'type'        => 'group',
			'repeatable'  => true,
			'options'     => array(
				'group_title'   => 'Product {#}',
				'add_button'    => 'Add Another Slide',
				'remove_button' => 'Remove Slide',
				'closed'        => true,  // Repeater fields closed by default - neat & compact.
				'sortable'      => true,  // Allow changing the order of repeated groups.
			),
		) );

		$cmb2->add_group_field( $product_group_id, array(
			'name' => 'Product ID',
			'desc' => 'Product ID',
			'id'   => 'product-id',
			'type' => 'text',
		) );

		$cmb2->add_group_field( $product_group_id, array(
			'name' => 'Variation ID',
			'desc' => 'Variation ID',
			'id'   => 'variation-id',
			'type' => 'text',
		) );

		/**s
		 *  Category Slider
		 */
		$cmb3 = new_cmb2_box( 
				array(
					'id'            => 'cateogry-slider',
					'title'         => __( 'Category Slider', AW_TEXTDOMAIN ),
					'object_types'  => array( 'aw-slider' ), // Post type
					'context'       => 'normal',
					'priority'      => 'high',
					'show_names'    => true, // Show field names on the left
				) 
			);

		$cmb3->add_field( array(
			'name'    => 'Title',
			'default' => '',
			'id'      => 'category_slider_title',
			'type'    => 'text',
		) );

		$product_group_id = $cmb3->add_field( array(
			'id'          => 'category_group',
			'type'        => 'group',
			'repeatable'  => true,
			'options'     => array(
				'group_title'   => 'Category {#}',
				'add_button'    => 'Add Another Slide',
				'remove_button' => 'Remove Slide',
				'closed'        => true,  // Repeater fields closed by default - neat & compact.
				'sortable'      => true,  // Allow changing the order of repeated groups.
			),
		) );

		$cmb3->add_group_field( $product_group_id, array(
			'name' => 'Category ID',
			'desc' => 'Category ID',
			'id'   => 'category-id',
			'type' => 'text',
		) );

		/**
		 *  Slider Option
		 */
		$cmb3 = new_cmb2_box( 
			array(
				'id'            => 'slider-option',
				'title'         => __( 'Slider Type', AW_TEXTDOMAIN ),
				'object_types'  => array( 'aw-slider' ), // Post type
				'context'       => 'side',
				'priority'      => 'high',
				'show_names'    => true, // Show field names on the left
			) 
		);

		$cmb3->add_field( array(
			'id'               => 'slider-type',
			'type'             => 'select',
			'show_option_none' => true,
			'default'          => 'image',
			'options'          => array(
				'image' => __( 'Image Slider', AW_TEXTDOMAIN ),
				'product'   => __( 'Product Slider', AW_TEXTDOMAIN ),
				'category' => __( 'Category Slider', AW_TEXTDOMAIN ),
			),
		) );
	}




	// Render a slider using the shortcode attributes and saved settings.
	function slider_shortcode( $atts ) {
		extract(shortcode_atts(array(
		  'id' => '',
		  'type' => '',
		), $atts));

		$slide_id = $atts['id'];
		$type = isset( $atts['type'] ) ? $atts['type'] : 'image';

		global $flycart_woo_discount_rules,$aw_Woocommecer_extend;
		$html = '<div class="aw-khalsa-slider">';

		if ( $slide_id ) {
			switch ( $type ) {
				case 'image':
					$title = get_post_meta( $slide_id, 'image_slider_title', true );
					$products = get_post_meta( $slide_id, 'product_group', true );
					if ( $title ) {
						$html .= '<div class="entry-title"><h4>'.$title.'</h4></div>';
					}
					$slides = get_post_meta( $slide_id, 'slide_group', true );
					if ( $slides ) {
                        $slider_link = isset( $slide['slider-link'] ) ? $slide['slider-link'] : null;
                        $html .= '<div id="'.$atts['id'].'" class="aw-slider-container aw-owl-carousel">';
							$html .= '<div class="owl-stage-outer">';
								$html .= '<div class="owl-stage">';
									foreach ( $slides  as $slide ) {
										$html .= '<div class="owl-item">';
											$html .= '<div class="entry-thumbnail">';
												$html .= '<div><a href='.esc_url( $slide['slider-link'] ).'><img src='.esc_url( $slide['img'] ).'></a></div>';
											$html .= '</div>';
											$html .= '<div class="entry-name">';
												$html .= '<a href="'.esc_url( $slide['slider-link'] ).'">'.esc_attr( $slide['slider-text'] ).'</a>';
											$html .= '</div>';
										$html .= '</div>';
									}
								$html .= '</div>';
							$html .= '</div>';
						$html .= '</div>';
					}
					break;
				
				case 'product':
				

					$title = get_post_meta( $slide_id, 'product_slider_title', true );
					$products = get_post_meta( $slide_id, 'product_group', true );
					if ( $title ) {
						$html .= '<div class="entry-title"><h4>'.$title.'</h4></div>';
					}
					if ( $products ) {
						$html .= '<div class="khalsa-product-slider">';
							$html .= '<div class="product-owl-carousel product-items-holder aw-owl-carousel">';
								$html .= '<div class="owl-stage-outer">';
									$html .= '<div class="owl-stage">';
										foreach ( $products as $product ) {
											$product_id = $product[ 'product-id' ];
											$variation_id = $product[ 'variation-id' ];
											$prod = wc_get_product( $product_id );
											if ( $prod ) {
												// $table_datas = $rules->generateDiscountTableData( $prod );
												$table_datas = null;
												if ( $prod->is_type( 'variable' ) ) {
													$options = array();
													$variations = $prod->get_available_variations();
													foreach ( $variations as $pv ) {
														$options[ $pv['attributes']['attribute_pa_colour'] ] = $pv['image']['url'];
													}

													$html .= '<div class="owl-item product-item">';
														$html .= '<div class="prod-wrapper">';
															$html .= $aw_Woocommecer_extend->generate_quick_view_link( $product[ 'product-id' ] );
															$html .= '<a class="thumb-link" href="'.get_the_permalink($product[ 'product-id' ] ).'"><div class="entry-thumbnail">';
																if ( $variation_id && $variation_id != '' ) {
																	$html .= '<div>';
																		$thumb_id = get_post_meta( $variation_id, '_thumbnail_id', true );
																		$html .= wp_get_attachment_image( $thumb_id, 'product-grid' );
																	$html .= '</div>';
																} else {
																	$html .= '<div>'.get_the_post_thumbnail( $product[ 'product-id' ], 'product-grid' ).'</div>';
																}
																// $html .= $aw_Woocommecer_extend->generate_quick_view_link( $product, $product[ 'product-id' ] );
																$html .= '<div class="overlay">';
																	$rec = get_post_meta( $product[ 'product-id' ], 'aw-rec-quantity', true );
																	if ( $rec ):
																		$html .= '<div class="rec-quantity">Recommended Quantity: <?php echo $rec ?></div>';
																	endif;
																	$html .= '<hr style="color:black; height:0.5px; background-color:black;">';
																	ob_start(); // start capturing output.
																	do_action('aw_offer_lists', $prod );
																	$offer = ob_get_contents(); // the actions output will now be stored in the variable as a string!
																	ob_end_clean();
																	$html .= $offer;
																$html .= '</div>';
															$html .= '</div></a>';
															$html .= '<div class="rigid-list-prod-summary">';
																if ( !empty( $options ) ) {
																	$html .= '<div class="school-variation">';
																		if ( count ( $options ) > 1 ) {
																		$html .= '<div class="aw-prod-colour-list">';
																				$j = 0;
																				foreach ( $options as $key => $value ): 
																					$term = get_term_by( 'slug', $key, 'pa_colour' );
																					$code = get_term_meta( $term->term_id, '_term_colour', true );
																					if ( !$code || $code == '' ) {
																						$color_text =  $key;
																					} else {
																						$color_text =  $code;
																					}
																				
																				$html .= '<span style="background-color:'.esc_attr( $color_text ).'" class="slider-variation-color"></span>';
																				$j++;
																				endforeach;
																			$html .= '</div>';
																		}
																	$html .= '</div>';
																}
																$html .= '<div class="name">';
																	$html .= '<a href="'.get_the_permalink($product[ 'product-id' ] ).'">'.get_the_title( $product[ 'product-id' ] ).'</a>';
																$html .= '</div>';
																$html .= '<div class="price_hold">';
																	$html .= '<span class="woocommerce-Price-amount amount">';
																		$html .= $aw_Woocommecer_extend->get_from_price( $prod );
																	$html .= '</span>';
																$html .= '</div>';
																if ( $prod->is_on_sale() ):
																	$html .= '<span class="offer_prod">Offer</span>';
																endif;
															$html .= '</div>';
														$html .= '</div>';
													$html .= '</div>';
												} else {
													$html .= '<div class="owl-item product-item">';
														$html .= '<a class="thumb-link" href="'.get_the_permalink($product[ 'product-id' ] ).'"><div class="entry-thumbnail">';
															$html .= '<div>'.get_the_post_thumbnail( $product[ 'product-id' ], 'product-grid' ).'</div>';
															// $html .= $aw_Woocommecer_extend->generate_quick_view_link( $product, $product[ 'product-id' ] );
															$html .= '<div class="overlay">';
																$rec = get_post_meta( $product[ 'product-id' ], 'aw-rec-quantity', true );
																if ( $rec ):
																	$html .= '<div class="rec-quantity">Recommended Quantity: <?php echo $rec ?></div>';
																endif;
																$html .= '<hr style="color:black; height:0.5px; background-color:black;">';
																ob_start(); // start capturing output.
																do_action('aw_offer_lists', $prod );
																$offer = ob_get_contents(); // the actions output will now be stored in the variable as a string!
																ob_end_clean();
																$html .= $offer;
															$html .= '</div>';
														$html .= '</div></a>';
														$html .= '<div class="rigid-list-prod-summary">';
															$html .= '<div class="name">';
																$html .= '<a href="'.get_the_permalink($product[ 'product-id' ] ).'">'.get_the_title( $product[ 'product-id' ] ).'</a>';
															$html .= '</div>';
															$html .= '<div class="price_hold">';
																$html .= '<span class="woocommerce-Price-amount amount">';
																	$html .= $aw_Woocommecer_extend->get_from_price( $prod );
																$html .= '</span>';
															$html .= '</div>';
															if ( $prod->is_on_sale() ):
																$html .= '<span class="offer_prod">Offer</span>';
															endif;
														$html .= '</div>';
													$html .= '</div>';
												}
											}
										}
									$html .= '</div>';
								$html .= '</div>';
							$html .= '</div>';
						$html .= '</div>';
					}
				break;

				case 'category':
					$title = get_post_meta( $slide_id, 'category_slider_title', true );
					$categories = get_post_meta( $slide_id, 'category_group', true );
					
					if ( $title ) {
						$html .= '<div class="entry-title"><p>'.$title.'</p></div>';
					}
					if ( $categories ) {
						$html .= '<div id="'.$atts['id'].'" class="aw-slider-container aw-owl-carousel">';
							$html .= '<div class="owl-stage-outer">';
								$html .= '<div class="owl-stage">';
									foreach ( $categories  as $category_id ) {
										$category = get_term_by( 'id', $category_id['category-id'], 'product_cat' );
										$thumbnail = wp_get_attachment_image_url( get_term_meta( $category_id['category-id'], 'thumbnail_id', true ), $size = 'product-grid' );
										$link = get_term_link( $category, 'product_cat' );
										$html .= '<div class="owl-item">';
											$html .= '<div class="entry-thumbnail">';
												$html .= '<div><a href='.esc_url( $link ).'><img src='.esc_url( $thumbnail ).'></a></div>';
											$html .= '</div>';
											$html .= '<div class="entry-name">';
												$html .= '<a href="'.esc_url( $link ).'">'.esc_attr( $category->name ).'</a>';
											$html .= '</div>';
										$html .= '</div>';
									}
								$html .= '</div>';
							$html .= '</div>';
						$html .= '</div>';
					}
				break;
			}
		}
		$html .= '</div>';
		return $html;
	}

	// metabox show short code
	function shortcode_metabox() {
		add_meta_box( 'shot_code', __( 'Slider Shortcode', AW_TEXTDOMAIN ),	array( $this, 'slider_shortcode_callback' ), 'aw-slider', 'side', 'high' );
	}

	function slider_shortcode_callback() {
		$type = get_post_meta( get_the_ID(), 'slider-type', true );
		if ( $type == '' ) {
			$type = 'image';
		}
			echo '[aw-slider id="'. get_the_ID() .'" type="'.$type.'"]';
	}
	
		// School settings
	function slider_menu_page() {
		add_submenu_page( 'edit.php?post_type=aw-slider', __( 'Slider settings', AW_TEXTDOMAIN ), __( 'Slider settings', AW_TEXTDOMAIN ), 'manage_options', 'aw-slider-settings', array( $this, 'slider_setting_layout' )  );
	}

	function slider_setting_layout() {
		$options = get_option( 'aw_slider_settings', array() );
		$product_slider = isset( $options['product_slider'] ) ? $options['product_slider'] : null;
		?>
		<div class="wrap">
			<h2><?php echo get_admin_page_title(); ?></h2>
			<form method="post">
				<h2>Settings</h2>
				<table class="form-table">
					<tbody>
						<tr>
							<th scope="row">Default Product Slider</th>
							<td>
								<input type="text" size="30" name="aw_slider_settings[product_slider]" value="<?php echo $product_slider; ?>">
							</td>
						</tr>
					</tbody>
				</table>
			<button type="submit" class="button button-primary"><?php esc_attr_e( 'Save Changes', 'aw-custom-tmce-upload' ) ?></button>
			</form>
		</div>
		<?php
	}

	function slider_settings_save() {
		if ( isset( $_POST['aw_slider_settings'] ) ) {
			update_option( 'aw_slider_settings', $_POST['aw_slider_settings'] );
		}
	}

	function _get_sliders() {
		$sliders = get_posts( array(
			'numberposts' => -1,
			'post_type' => 'aw-slider',
		) );

		return $sliders;
	}

	// Resolve configured slides for display starting at the requested position.
	function get_sliders( $slider_array, $start ) {
		$array = array();
		$end = $start + 1;
		if ( $end >= count( $slider_array ) ) {
			$end = count( $slider_array );
		}
		
		for ($i = $start; $i <= $end; $i++) { 
			if ( $slider_array[ $i ] ) {
				$array[] = $slider_array[ $i ];
			}
		}

		return $array;
	}

}
$GLOBALS['aw_slider'] = new aw_slider();