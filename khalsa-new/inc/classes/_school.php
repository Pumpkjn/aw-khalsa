<?php
// add School include
// Function map
// - School records: aw_school_posttype(), _add_school(), get_schools().
// - Storefront catalog: get_products(), get_product_variations_for_school(), prepare_school_glossary().
// - Admin editing: school_metaboxes(), prodcut_order_callback(), save_additional_school_product().
// - Delivery and exports: get_delivery_option(), _export_user().
Class AW_SCHOOL {

	public $post_type = 'aw-school';

	public $schools;

	public $free_schools_for_delivery;

	public function __construct() {
		add_action( 'init', array( $this, 'aw_school_posttype' ) );
		// add_action( 'init', array( $this, 'default_category' ) );

		add_action( 'admin_menu', array( $this, 'school_menu_page' ) );
		add_action( 'admin_init', array( $this, 'school_settings_save' ) );

		$this->schools = $this->get_schools();
		$this->free_schools_for_delivery = $this->free_schools_for_delivery();
		add_action( 'cmb2_admin_init', array( $this, 'extra_box' ) ); // add school chosing box

		// filter
		// add_action( 'khalsa_before_product_grid', array( $this, 'filter_box' ) );
		// add_action( 'khalsa_after_product_grid', array( $this, 'filter_box' ) );

		// save additional products
		add_action( 'save_post_aw-school', array( $this, 'save_additional_school_product' ) );

		// School Product Order
		add_action('khalsa_nav_hook', array($this, 'filter_box'));

		// add_action('wp_loaded', array($this, 'fix_school'));

	}

	function extra_box() {
		$cmb = new_cmb2_box( 
			array(
				'id'           => 'school',
				'title'        => 'School',
				'object_types' => array( 'aw-school' ), // post type
				'context'      => 'normal', //  'normal', 'advanced', or 'side'
				'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
			)
		);

		$cmb->add_field( 
			array(
				'name'    => 'School Type',
				'id'      => 'school_type',
				'type'    => 'select',
				'desc'    => 'Type of school determine the filter',
				'default'          => 'normal',
				'options'          => array(
					'normal' => __( 'Normal', 'cmb2' ),
					'boy'   => __( 'Boy School', 'cmb2' ),
					'girl'     => __( 'Girl School', 'cmb2' ),
				),
			)
		);

		$cmb->add_field( 
			array(
				'name'    => 'Address',
				'id'      => 'school_address',
				'type'    => 'textarea',
				'desc'    => 'Address',
			)
		);

		$cmb->add_field( 
			array(
				'name'    => 'School Email',
				'id'      => 'text_email',
				'type'    => 'text',
				'desc'    => 'email',
			)
		);

		$cmb->add_field( 
			array(
				'name'    => 'School Phone',
				'id'      => 'school_phone',
				'type'    => 'text',
				'desc'    => 'tel',
			)
		);

		$cmb->add_field( 
			array(
				'name'    => 'School Website',
				'id'      => 'school_website',
				'type'    => 'text',
				'desc'    => 'website',
			)
		);

		$cmb->add_field( 
			array(
				'name'    => 'Post Code',
				'id'      => 'school_postcode',
				'type'    => 'text',
				'desc'    => 'tel',
			)
		);

		$cmb->add_field( 
			array(
				'name'    => 'Country Code',
				'id'      => 'school_country',
				'type'    => 'text',
				'desc'    => 'tel',
			)
		);

		/* School note */
		$cmb2 = new_cmb2_box( 
			array(
				'id'           => 'school-note',
				'title'        => 'School Notes',
				'object_types' => array( 'aw-school' ), // post type
				'context'      => 'normal', //  'normal', 'advanced', or 'side'
				'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
			)
		);

		$school_note = $cmb2->add_field( array(
			'id'          => 'notes_group',
			'type'        => 'group',
			'repeatable'  => true,
			'options'     => array(
				'group_title'   => 'Note {#}',
				'add_button'    => 'Add Another Note',
				'remove_button' => 'Remove Note',
				'closed'        => true,  // Repeater fields closed by default - neat & compact.
				'sortable'      => true,  // Allow changing the order of repeated groups.
			),
		) );

		$cmb2->add_group_field( $school_note, array(
			'name' => 'Title',
			'desc' => 'Note Title',
			'id'   => 'title',
			'type' => 'text',
		) );

		$cmb2->add_group_field( $school_note, array(
			'name' => 'Note',
			'desc' => 'Enter note for school',
			'id'   => 'notes',
			'type' => 'textarea',
		) );
	}

	function aw_school_posttype() {
		register_post_type( $this->post_type, array(
			'description' => __( 'School', AW_TEXTDOMAIN ),
			'labels' => array(
				'name'               => esc_html__( 'Schools',                   AW_TEXTDOMAIN ),
				'singular_name'      => esc_html__( 'School',                    AW_TEXTDOMAIN ),
				'menu_name'          => esc_html__( 'School',                  AW_TEXTDOMAIN ),
				'all_items'          => esc_html__( 'All Schools',               AW_TEXTDOMAIN ),
				'add_new'            => esc_html__( 'Add New',                    AW_TEXTDOMAIN ),
				'add_new_item'       => esc_html__( 'Add New School',            AW_TEXTDOMAIN ),
				'edit_item'          => esc_html__( 'Edit School',               AW_TEXTDOMAIN ),
				'new_item'           => esc_html__( 'New School',                AW_TEXTDOMAIN ),
				'view_item'          => esc_html__( 'View School',               AW_TEXTDOMAIN ),
				'search_items'       => esc_html__( 'Search Schools',            AW_TEXTDOMAIN ),
				'not_found'          => esc_html__( 'No Schools found',          AW_TEXTDOMAIN ),
				'not_found_in_trash' => esc_html__( 'No Schools found in Trash', AW_TEXTDOMAIN ),
			),
			'register_meta_box_cb' => array( $this, 'school_metaboxes' ),
			'supports' => array(
				'title',
				'thumbnail',
				'editor',
				'publicize',
				'wpcom-markdown',
			),
			'rewrite' => array(
				'slug'       => 'school',
				'with_front' => false,
				'feeds'      => true,
				'pages'      => true,
			),
			'taxonomies'      => array( 'school-category' ),
			'public'          => true,
			'show_ui'         => true,
			'menu_position'   => 54,                    
			'menu_icon'       => 'dashicons-shield', 
			'capability_type' => 'page',
			'map_meta_cap'    => true,
			'has_archive'     => true,
			'query_var'       => 'school',
		) );

		register_taxonomy( 'school-category' , array( $this->post_type ), array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => esc_html__( 'Categories',         AW_TEXTDOMAIN ),
				'singular_name'     => esc_html__( 'Categorie',          AW_TEXTDOMAIN ),
				'menu_name'         => esc_html__( 'Categories',         AW_TEXTDOMAIN ),
				'all_items'         => esc_html__( 'All Categories',     AW_TEXTDOMAIN ),
				'edit_item'         => esc_html__( 'Edit Categorie',     AW_TEXTDOMAIN ),
				'view_item'         => esc_html__( 'View Categorie',     AW_TEXTDOMAIN ),
				'update_item'       => esc_html__( 'Update Categorie',   AW_TEXTDOMAIN ),
				'add_new_item'      => esc_html__( 'Add New Categorie',  AW_TEXTDOMAIN ),
				'new_item_name'     => esc_html__( 'New Categorie Name', AW_TEXTDOMAIN ),
				'parent_item'       => esc_html__( 'Parent Categorie',   AW_TEXTDOMAIN ),
				'parent_item_colon' => esc_html__( 'Parent Categorie:',  AW_TEXTDOMAIN ),
				'search_items'      => esc_html__( 'Search Categories',  AW_TEXTDOMAIN ),
			),
			'public'            => true,
			'show_ui'           => true,
			'show_in_nav_menus' => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'school-categorie' ),
	));
	}

	function default_category() {
		wp_insert_term(
			'Primary School',
			'school-category',
			array(
				'description' => 'Category for Primary School',
				'slug'    => 'primary_school'
			)
		);

		wp_insert_term(
			'Secondary School',
			'school-category',
			array(
				'description' => 'Category for Secondary School',
				'slug'    => 'secondary_school'
			)
		);
	}

	function exist_check( $school ) {
		global $aw_eskimo;
		$school_exist = get_posts( 
			array(
				'post_type' => $this->post_type,
				'meta_key'   => '_web_id',
				'meta_value' => $aw_eskimo->taxanomy_prefix . $school->Web_ID,
			)
		);
		if ( empty( $school_exist ) ) {
			return false;
		} else {
			return true;
		}
	}

	function _add_school( $school ) {
		if ( !$this->exist_check( $school ) ) {
			$arr = array(
				'post_author' => get_current_user_id(),
				'post_title' => $school->ShortDescription,
				'post_type' => $this->post_type,
				'post_status' => 'publish',
			);

			$new_school = wp_insert_post( $arr );
			return $new_school;
		}

		
	}

	function get_schools() {
		global $wp_query;
		$posts = get_posts([
			'post_type' => $this->post_type,
			'post_status' => 'publish',
			'orderby' => 'title',
			'order' => 'ASC',
			'numberposts' => -1
		]);

		return $posts;
	}

	// Load a page of school products using the supplied storefront filters.
	function get_products( $school, $child, $page , $posts_per_page, $gender = null, $cat = null, $remove = null ){
		$raw_products = get_post_meta( $school, '_products', true );
		$products = unserialize( $raw_products );

		if ( $products ) {

			if ( $remove ) {
				foreach ( $remove as $rm ) {
					if (($key = array_search( $rm, $products) ) !== false) {
					    unset($products[$key]);
					}
				}
			}

			if ( !empty( $products ) ) {
				$args = array( 
					'post_type' => 'product',
					'orderby' => 'post__in',
					// 'order' => 'DESC',
					'posts_per_page'  => $posts_per_page,
					'post__in' => $products,
					'paged' => $page,
				);
			
					
				// if( $child ) {
				// 	$gender = get_post_meta( $child, '_gender', true );
				// 	$args['tax_query'] = array(
				// 		array(
				// 			'taxonomy' => 'product_cat',
				// 			'field'    => 'slug',
				// 			'terms'    => $gender,
				// 		),
				// 	);
				// }

				if ( $gender ) {
					if ( $gender != 'both' ) {
						$args['tax_query'] = array(
							array(
								'taxonomy' => 'product_cat',
								'field'    => 'slug',
								'terms'    => $gender,
							),
						);
					}
				}


				if ( $cat ) {
					if ( $cat != 'all' ) {
						$args['tax_query'] = array(
							array(
								'taxonomy' => 'product_cat',
								'field'    => 'id',
								'terms'    => explode(',', $cat),
							),
						);
					}
				}

				// if ( $ignore ) {
				// 	$args['post__not_in '] = $ignore;
				// }

				$product_query = new WP_Query( $args );
			} else {
				$product_query = null;
			}
		} else {
			$product_query = null;
		}

		return $product_query;
	}

	function prepare_school_glossary( $schools ) {
		$schools_arr = array();
		foreach ( $schools as $school ) {
			$school_name = $school->post_title;
			$glossary_letter = substr($school_name, 0, 1);
			$schools_arr[ $glossary_letter ][] = $school->ID;
		}
		return $schools_arr;
	}

	function get_product_variations_for_school( $product, $school_id ) {
		if ( $product->is_type( 'variable' ) ) {
			$possible_variations = array();
			$variations = $product->get_available_variations();
			foreach ( $variations as $variation ) {
				$belong_to_schools =  get_post_meta( $variation['variation_id'], '_variation_schools', true );
				if ( $belong_to_schools ) {
					if ( in_array( $school_id , $belong_to_schools ) ) {
						$possible_variations[] = $variation;
					}
				}
			}
			return $possible_variations;
		}

	}

	// School settings
	function school_menu_page() {
		add_submenu_page( 'edit.php?post_type=aw-school', __( 'School settings', AW_TEXTDOMAIN ), __( 'School settings', AW_TEXTDOMAIN ), 'manage_options', 'aw-school-settings', array( $this, 'school_setting_layout' )  );
	}

	function school_setting_layout() {
		$options = get_option( 'aw_school_settings', array() );
		$hero_img = isset( $options['hero_img'] ) ? $options['hero_img'] : null;
		$parallax_template = isset( $options['parallax_template'] ) ? $options['parallax_template'] : null;
		$categories = isset( $options['school_filters'] ) ? $options['school_filters'] : array();
		$additionals = isset( $options['additionals'] ) ? $options['additionals'] : array();
		$year_groups = isset( $options['year_groups'] ) ? $options['year_groups'] : array();
		$free_delivery = isset( $options['free_delivery'] ) ? $options['free_delivery'] : array();
		?>
<div class="wrap">
	<h2><?php echo get_admin_page_title(); ?></h2>
	<form method="post">
		<h2>Settings</h2>
		<table class="form-table">
			<tbody>
				<tr>
					<th scope="row">Hero Image</th>
					<td>
						<input type="text" size="30" name="aw_school_settings[hero_img]" value="<?php echo $hero_img; ?>">
					</td>
				</tr>
				<tr>
					<th scope="row">Parallax Template</th>
					<td>
						<input type="text" size="30" name="aw_school_settings[parallax_template]" value="<?php echo $parallax_template; ?>">
					</td>
				</tr>
				<tr>
					<th scope="row">School Filters</th>
					<td>
						<?php
							$cat_args = array(
								'taxonomy'   => 'product_cat',
								'hide_empty' => false,
								'orderby' => 'term_group',
							);
							$product_categories = get_terms($cat_args);
							$options = array();
							foreach ( $product_categories as $product_category ) {
								if ( 0 != $product_category->parent ) {
								$parent = get_term_by( 'term_id',  $product_category->parent, 'product_cat' );

								if ( 0 != $parent->parent ) {
									$accestor = get_term_by( 'term_id',  $parent->parent, 'product_cat' );
									$name = $accestor->name. ' - ' . $parent->name .' - '. $product_category->name;
								} else {
									$name = $parent->name .' - '. $product_category->name;
									}
								} else {
									$name = $product_category->name;
								}

								$options[ $product_category->term_id ] = $name;
							}

						?>
						<select type="text" size="30" class="school-filters" name="aw_school_settings[school_filters][]" multiple>
							<?php foreach ( $options as $key => $value): ?>
							<option value="<?php echo $key ?>" <?php if ( in_array( $key , $categories) ) echo 'selected'; ?>><?php echo $value ?></option>
							<?php endforeach ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row">Clothing Category</th>
					<td>
						<?php
							$add_prod = get_terms($cat_args);
							$adds = array();
							foreach ( $add_prod as $additional ) {
								if ( 0 != $additional->parent ) {
								$parent = get_term_by( 'term_id',  $additional->parent, 'product_cat' );

								if ( 0 != $parent->parent ) {
									$accestor = get_term_by( 'term_id',  $parent->parent, 'product_cat' );
									$name = $accestor->name. ' - ' . $parent->name .' - '. $additional->name;
								} else {
									$name = $parent->name .' - '. $additional->name;
									}
								} else {
									$name = $additional->name;
								}
								$adds[ $additional->term_id ] = $name;
							}
						?>
						<select type="text" size="30" class="addition-prods" name="aw_school_settings[additionals][]" multiple>
							<?php foreach ( $adds as $key => $value): ?>
							<option value="<?php echo $key ?>" <?php if ( in_array( $key , $additionals ) ) echo 'selected'; ?>><?php echo $value ?></option>
							<?php endforeach ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row">Year Group Category</th>
					<td>
						<?php
							$add_prod = get_terms($cat_args);
							$adds = array();
							foreach ( $add_prod as $year_group ) {
								if ( 0 != $year_group->parent ) {
								$parent = get_term_by( 'term_id',  $year_group->parent, 'product_cat' );

								if ( 0 != $parent->parent ) {
									$accestor = get_term_by( 'term_id',  $parent->parent, 'product_cat' );
									$name = $accestor->name. ' - ' . $parent->name .' - '. $year_group->name;
								} else {
									$name = $parent->name .' - '. $year_group->name;
									}
								} else {
									$name = $year_group->name;
								}
								$adds[ $year_group->term_id ] = $name;
							}
						?>
						<select type="text" size="30" class="year-groups" name="aw_school_settings[year_groups][]" multiple>
							<?php foreach ( $adds as $key => $value): ?>
							<option value="<?php echo $key ?>" <?php if ( in_array( $key , $year_groups ) ) echo 'selected'; ?>><?php echo $value ?></option>
							<?php endforeach ?>
						</select>
					</td>
				</tr>				<tr>
					<th scope="row">Free Delivery School</th>
					<td>
						<?php 
							$schools = $this->schools;
						?>
						<select type="text" size="30" class="free-schools" name="aw_school_settings[free_delivery][]" multiple>
							<?php foreach ( $schools as $school ): ?>
							<option value="<?php echo $school->ID ?>" <?php if ( in_array( $school->ID , $free_delivery ) ) echo 'selected'; ?>><?php echo $school->post_title ?></option>
							<?php endforeach ?>
						</select>
					</td>
				</tr>
			</tbody>
		</table>
		<button type="submit" class="button button-primary"><?php esc_attr_e( 'Save Changes', 'aw-custom-tmce-upload' ) ?></button>
	</form>
</div>
<?php
	}

	function school_settings_save() {
		if ( isset( $_POST['aw_school_settings'] ) ) {
			update_option( 'aw_school_settings', $_POST['aw_school_settings'] );
		}
	}

	function filter_box() {
		global $aw_Woocommecer_extend;
		$options = get_option( 'aw_school_settings', array() );
		$school_type = get_post_meta( get_the_ID(), 'school_type', true );

		$categories = get_post_meta( get_the_ID(), '_additional_products', true );
		$year_groups = get_post_meta( get_the_ID(), '_year_category', true );
		$gender = isset( $_GET['gender'] ) ? $_GET['gender'] : null;
		$cat = isset( $_GET['cat'] ) ? $_GET['cat'] : null;
		$cat_arr = array();
		if ( $cat ) {
			$cat_arr = explode( ',', $cat );
		}
		$boy_cat = $aw_Woocommecer_extend->boy_cat;
		$girl_cat = $aw_Woocommecer_extend->girl_cat;
		?>
		<div id="school-filter-menu" class="reveal-menu menu-left-side">
			<div class="reveal-menu-inner">
				<div id="school-filter" class="khalsa-filter" data-schoolid="<?php echo get_the_ID() ?>" data-schoolLink="<?php echo get_the_permalink( get_the_ID() ); ?>">
					<div class="filter-boxes">
						<?php if ( !$school_type || $school_type == 'normal' ): ?>
							<?php if ( $boy_cat && $girl_cat ): ?>
								<div class="gender">
									<h6>Gender</h6>
									<?php if ( $boy_cat ): ?>
										<div class="form-check">
											<input class="form-check-input filter-check" type="checkbox" value="cat-<?php echo $boy_cat->term_id; ?>" id="boy-filter" <?php if ( ( $gender && $gender == 'both' ) || ( $gender && $gender == 'boy' ) ) echo 'checked'; ?>>
											<label class="form-check-label" for="boy-filter">
												<?php _e( 'Boy', AW_TEXTDOMAIN ) ?>
											</label>
										</div>
									<?php endif ?>
									<?php if ( $girl_cat ): ?>
									<div class="form-check">
										<input class="form-check-input filter-check" type="checkbox" value="cat-<?php echo $girl_cat->term_id; ?>" id="girl-filter" <?php if ( ( $gender && $gender == 'both' ) || ( $gender && $gender == 'girl' ) ) echo 'checked'; ?>>
										<label class="form-check-label" for="girl-filter">
											<?php _e( 'Girl', AW_TEXTDOMAIN ) ?>
										</label>
									</div>
									<?php endif ?>
								</div>
							<?php endif ?>
						<?php endif ?>
						<?php if ( !empty( $categories ) ): ?>
						<div class="cat-filter">
							<h6>Clothing</h6>
							<?php foreach ( $categories as $category ): ?>

							<div class="form-check">
								<input class="form-check-input filter-check cat-check" type="checkbox" value="cat-<?php echo $category ?>" id="<?php echo $category ?>" <?php
										if ( !empty( $cat_arr ) ) {
											if ( in_array( $category , $cat_arr) ) {
												echo 'checked';
											}
										}
									?>>
								<label class="form-check-label filter-check" for="<?php echo $category ?>">
									<?php
										$term = get_term_by( 'term_id', $category, 'product_cat' );
										if ( $term ) {
											echo $term->name;
										}
										
									?>
								</label>

							</div>
							<?php endforeach ?>
						</div>
						<?php endif;?>
						<?php if ( !empty( $year_groups ) ): ?>
						<div class="cat-filter">
							<h6>Year Group</h6>
							<?php foreach ( $year_groups as $year ): ?>

							<div class="form-check">
								<input class="form-check-input filter-check cat-check" type="checkbox" value="cat-<?php echo $year ?>" id="<?php echo $year ?>" <?php
										if ( !empty( $cat_arr ) ) {
											if ( in_array( $year , $cat_arr) ) {
												echo 'checked';
											}
										}
									?>>
								<label class="form-check-label filter-check" for="<?php echo $year ?>">
									<?php
										$term = get_term_by( 'term_id', $year, 'product_cat' );
										if ( $term ) {
											echo $term->name;
										}
										
									?>
								</label>

							</div>
							<?php endforeach ?>
						</div>
					<?php endif;?>
					</div>
					<div class="row action-row">
						<div class="clear-filter-holder">
							<a href="#" class="button clear-filter">Clear Filter</a>
						</div>
						<div class="view-product-holder">
							<span class="res-count"></span>
							<a href="#" class="button close-filter">View Products</a>
						</div>
					</div>
					</div>
				</div>
			</div>
		<?php }
	function school_metaboxes() {
		add_meta_box( 'Task Box', __( 'User List export', AW_TEXTDOMAIN ), array( $this, 'school_task_box' ), $this->post_type, 'side', 'high' );
		add_meta_box( 'sc_setting', __( 'School Setting', AW_TEXTDOMAIN ), array( $this, 'additional_setting_callback' ), $this->post_type, 'side', 'high' );
		add_meta_box( 'add_prod', __( 'Clothing Category', AW_TEXTDOMAIN ), array( $this, 'additional_prod_callback' ), $this->post_type, 'side', 'high' );
		add_meta_box( 'year_gruop', __( 'Year Group Category', AW_TEXTDOMAIN ), array( $this, 'year_group_callback' ), $this->post_type, 'side', 'high' );
		add_meta_box( 'sliders', __( 'Slider IDs( seperated by comma )', AW_TEXTDOMAIN ), array( $this, 'slider_group_callback' ), $this->post_type, 'side', 'high' );
		add_meta_box( 'prod_order', __( 'Products Order', AW_TEXTDOMAIN ), array( $this, 'prodcut_order_callback' ), $this->post_type, 'normal', 'high' );
	}

	function school_task_box() {
		?>
			<a href="<?php echo admin_url( 'admin-ajax.php' ) . '?action=aw-sc-export-user&school='. get_the_ID() ?>" id="user-export" target="_blank">Export user list</a>
		<?php
	}

	function slider_group_callback() {
		$slider_group = get_post_meta( get_the_ID(), '_slider_group', true );
		?>
		<input type="text" name="slider_group" value="<?php echo $slider_group ?>">
		<?php
	}

	function additional_setting_callback() { 
		$disable_school_shop = get_post_meta( get_the_ID(), '_disable_school_shop', true );
		$enable_monthly_delivery = get_post_meta( get_the_ID(), '_enable_monthly_delivery', true );
		$enable_fortnightly_delivery = get_post_meta( get_the_ID(), '_enable_fortnightly_delivery', true );
		?>
		<label class="selectit"> <input value="1" type="checkbox" name="disable_school_shop" id="disable-school-shop" <?php checked( $disable_school_shop, 1 ) ?>> Disable School Shop </label>
		</br>
		<label class="selectit"> <input value="1" type="checkbox" name="enable_monthly_delivery" id="disable-monthly-delivery" <?php checked( $enable_monthly_delivery, 1 ) ?>> Enable Monthly Delivery </label>
		</br>
		<label class="selectit"> <input value="1" type="checkbox" name="enable_fortnightly_delivery" id="disable-fortnightly-delivery" <?php checked( $enable_fortnightly_delivery, 1 ) ?>> Enable Fortnightly Delivery </label>
	<?php }

	function additional_prod_callback() {
		$categories = get_post_meta( get_the_ID(), '_additional_products', true );
		if ( !$categories ) {
			$categories = array();
		}

		$cat_args = array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'orderby' => 'term_group',
		);
		$product_categories = get_terms($cat_args);
		$options = array();
		foreach ( $product_categories as $product_category ) {
			if ( 0 != $product_category->parent ) {
				$parent = get_term_by( 'term_id',  $product_category->parent, 'product_cat' );

				if ( 0 != $parent->parent ) {
					$accestor = get_term_by( 'term_id',  $parent->parent, 'product_cat' );
					$name = $accestor->name. ' - ' . $parent->name .' - '. $product_category->name;
				} else {
					$name = $parent->name .' - '. $product_category->name;
				}
			} else {
				$name = $product_category->name;
			}

			$options[ $product_category->term_id ] = $name;

		}
		?>
		<select type="text" size="30" class="school-filters" name="additional_products[]" multiple>
			<?php foreach ( $options as $key => $value): ?>
			<option value="<?php echo $key ?>" <?php if ( in_array( $key , $categories) ) echo 'selected'; ?>><?php echo $value ?></option>
			<?php endforeach ?>
		</select>
	<?php }

	function year_group_callback() {
		$categories = get_post_meta( get_the_ID(), '_year_category', true );
		if ( !$categories ) {
			$categories = array();
		}

		$cat_args = array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'orderby' => 'term_group',
		);
		$product_categories = get_terms($cat_args);
		$options = array();
		foreach ( $product_categories as $product_category ) {
			if ( 0 != $product_category->parent ) {
				$parent = get_term_by( 'term_id',  $product_category->parent, 'product_cat' );

				if ( 0 != $parent->parent ) {
					$accestor = get_term_by( 'term_id',  $parent->parent, 'product_cat' );
					$name = $accestor->name. ' - ' . $parent->name .' - '. $product_category->name;
				} else {
					$name = $parent->name .' - '. $product_category->name;
				}
			} else {
				$name = $product_category->name;
			}

			$options[ $product_category->term_id ] = $name;

		}
		?>
		<select type="text" size="30" class="year-groups" name="year_category[]" multiple>
			<?php foreach ( $options as $key => $value): ?>
			<option value="<?php echo $key ?>" <?php if ( in_array( $key , $categories) ) echo 'selected'; ?>><?php echo $value ?></option>
			<?php endforeach ?>
		</select>
	<?php }

	function save_additional_school_product( $post_id ) {
		$disable_school_shop = isset( $_POST['disable_school_shop'] ) ? $_POST['disable_school_shop'] : null;
		if ( $disable_school_shop ) {
			update_post_meta( $post_id, '_disable_school_shop', $disable_school_shop );
		} else {
			delete_post_meta( $post_id, '_disable_school_shop' );
		}

		$enable_monthly_delivery = isset( $_POST['enable_monthly_delivery'] ) ? $_POST['enable_monthly_delivery'] : null;
		if ( $enable_monthly_delivery ) {
			update_post_meta( $post_id, '_enable_monthly_delivery', $enable_monthly_delivery );
		} else {
			delete_post_meta( $post_id, '_enable_monthly_delivery' );
		}

		$enable_fortnightly_delivery = isset( $_POST['enable_fortnightly_delivery'] ) ? $_POST['enable_fortnightly_delivery'] : null;
		if ( $enable_fortnightly_delivery ) {
			update_post_meta( $post_id, '_enable_fortnightly_delivery', $enable_fortnightly_delivery );
		} else {
			delete_post_meta( $post_id, '_enable_fortnightly_delivery' );
		}

		$additional_products = isset( $_POST['additional_products'] ) ? $_POST['additional_products'] : null;
		if ( $additional_products ) {
			update_post_meta( $post_id, '_additional_products', $additional_products );
		} else {
			delete_post_meta( $post_id, '_additional_products' );
		}

		$year_category = isset( $_POST['year_category'] ) ? $_POST['year_category'] : null;
		if ( $year_category ) {
			update_post_meta( $post_id, '_year_category', $year_category );
		} else {
			delete_post_meta( $post_id, '_year_category' );
		}

		$slider_group = isset( $_POST['slider_group'] ) ? $_POST['slider_group'] : null;
		if ( $slider_group ) {
			update_post_meta( $post_id, '_slider_group', $slider_group );
		} else {
			delete_post_meta( $post_id, '_slider_group' );
		}
	}

	function free_schools_for_delivery() {
		$options = get_option( 'aw_school_settings', array() );
		$free_delivery = isset( $options['free_delivery'] ) ? $options['free_delivery'] : array();
		$res = array();
		if ( !empty( $free_delivery ) ) {
			foreach ( $free_delivery as $free ) {
				$res[] = $free;
			}
		}

		return $res;
	}

	function prodcut_order_callback() {
		$raw_products = get_post_meta( get_the_ID(), '_products', true );
		$products = unserialize( $raw_products );
		?>
		<div class="school-prod-order" style="overflow: hidden;">
			<ul class="school-prod-list">
				<?php foreach ($products as $product ): ?>
					<?php
						$prod = wc_get_product( $product );
						if ( $prod ) { ?>
							<li class="sort-prod" data-id=<?php echo $product ?>><a href="<?php echo esc_url( get_edit_post_link( $product ) ) ?>" target="_blank"><?php echo $prod->get_name(); ?> - <?php echo get_post_meta( $product, '_eskimo_style_ref', true ) ?></a><a href="javascript:void(0)" class="delete-prod" style="float:right;" onclick="return confirm('Confirm, please.');" >x</a></li>
						<?php }
					?>
					
				<?php endforeach ?>
			</ul>

			<button data-school="<?php echo get_the_ID(); ?>" class="save-prod-order wp-core-ui button" style="float: right;">Save</button>
		</div>

	<?php }

	function fix_school() {
		// $deub = isset( $_GET['debug'] ) ? $_GET['debug'] : null;
		// if ( $deub ) {
			
		
		// $schools = $this->schools;
		// // var_dump(count( $schools ));
		// foreach ( $schools as $school) {
		// 	$raw_products = get_post_meta( $school->ID, '_products', true );
		// 	$products = unserialize( $raw_products );
		// 	foreach ($products as $key => $product ) {
		// 		$prod = wc_get_product( $product );
		// 		if ( !$prod ) {
		// 			unset( $products[ $key ] );
		// 		}
		// 	}
		// 	$new_raw = serialize( $products );
		// 	update_post_meta( $school->ID, '__products', $new_raw, $raw_products );
		// }
		// die();
		// // var_dump($schools);
		// }
	}

	function get_delivery_option( $school_id ) {
		$options = array();
		$enable_monthly_delivery = get_post_meta( $school_id, '_enable_monthly_delivery', true );
		if ( $enable_monthly_delivery && $enable_monthly_delivery == 1  ) {
			$options['monthly'] = 'Monthly';
		}

		$enable_fortnightly_delivery = get_post_meta( $school_id, '_enable_fortnightly_delivery', true );
		if ( $enable_fortnightly_delivery && $enable_fortnightly_delivery == 1  ) {
			$options['fortnightly'] = 'fortnightly';
		}

		return $options;
	}

	// Build a school-specific user list and send it as a CSV download.
	function _export_user( $school ) {
		$user_arr = $this->_prepare_user_array( $school );
		$this->array_to_csv_download( $user_arr );
		// $url = admin_url( 'users.php?page=aw-user-tool' );
		// wp_safe_redirect( $url );
		exit;
	}

	function _prepare_user_array( $school ) {
		$users = get_users();
		$users_arr = array();
		$max_clm = 3;

		foreach( $users as $user ) {
			$roles = $user->roles;
			$schools = get_user_meta( $user->ID, '_interested_schools', true );
			$schools_arr = unserialize( $schools );
			if( !empty( $schools_arr ) && in_array( $school, $schools_arr ) ) {
				if( in_array( 'customer', $roles ) ) {
					$user_id = $user->ID;
					$first_name = get_user_meta( $user_id, 'first_name', true );
					$last_name = get_user_meta( $user_id, 'last_name', true );
					$user_email = $user->user_email;
					
					$u = array(  $user_email, $first_name, $last_name );
				}
				$user_arr[] = $u;
			}
		}

		$heading = array( 'Email Address', 'First Name', 'Last Name' );

		array_unshift( $user_arr, $heading );

		return $user_arr;
	}
	

	function array_to_csv_download($array, $filename = "users.csv", $delimiter=";") {
		header('Content-Type: application/csv; charset=UTF-8');
		header('Content-Disposition: attachment; filename="'.$filename.'";');
	
		ob_clean();
		$f = fopen('php://output', 'w+');
	
		foreach ($array as $line) {
			fputcsv($f, $line, $delimiter);
		}
	} 
	
}
$GLOBALS['aw_school'] = new AW_SCHOOL();
