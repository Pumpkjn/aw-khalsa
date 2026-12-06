<?php
// add Sizings
// Function map
// - Admin setup: register_post_type(), size_guide_metaboxes().
// - Chart import: _prepare_chart(), _import_size_guide(), _create_guide().
// - Manufacturer lookup and creation: process_manufacture(), _check_exist(), _create_manufacture().
Class AW_MANUFACTURER {

	public $post_type = 'aw-manufacturer';

	public $sizing_post_type = 'aw-sizing';

	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) ); 
		add_action( 'add_meta_boxes', array( $this, 'size_guide_metaboxes' ) );
		add_action( 'admin_menu', array( $this, 'add_sizing_import_page' ) );

		// Add Image for Carring Icon
		add_action('carring-icons_add_form_fields', array( $this, 'aw_taxonomy_add_new_meta_field' ), 10, 2);
		add_action('carring-icons_edit_form_fields', array( $this, 'aw_taxonomy_edit_meta_field' ), 10, 2);
		add_action('edited_carring-icons', array( $this, 'save_taxonomy_custom_meta' ), 10, 2);
		add_action('create_carring-icons', array ($this, 'save_taxonomy_custom_meta' ), 10, 2);

	}

	function register_post_type() {
		register_post_type( $this->post_type, array(
			'description' => __( 'Manufacturers', AW_TEXTDOMAIN ),
			'labels' => array(
				'name'               => esc_html__( 'Manufacturers',                   AW_TEXTDOMAIN ),
				'singular_name'      => esc_html__( 'Manufacturer',                    AW_TEXTDOMAIN ),
				'menu_name'          => esc_html__( 'Manufacturer',                  AW_TEXTDOMAIN ),
				'all_items'          => esc_html__( 'All Manufacturers',               AW_TEXTDOMAIN ),
				'add_new'            => esc_html__( 'Add New',                    AW_TEXTDOMAIN ),
				'add_new_item'       => esc_html__( 'Add New Manufacturer',            AW_TEXTDOMAIN ),
				'edit_item'          => esc_html__( 'Edit Manufacturer',               AW_TEXTDOMAIN ),
				'new_item'           => esc_html__( 'New Manufacturer',                AW_TEXTDOMAIN ),
				'view_item'          => esc_html__( 'View Manufacturer',               AW_TEXTDOMAIN ),
				'search_items'       => esc_html__( 'Search Manufacturers',            AW_TEXTDOMAIN ),
				'not_found'          => esc_html__( 'No Manufacturers found',          AW_TEXTDOMAIN ),
				'not_found_in_trash' => esc_html__( 'No Manufacturers found in Trash', AW_TEXTDOMAIN ),
			),
			'supports' => array(
				'title',
				'thumbnail',
				// 'editor',
				'publicize',
				'wpcom-markdown',
			),
			'taxonomies'      => array( 'carring-icons' ),
			'public'          => true,
			'show_ui'         => true,
			'menu_position'   => 54,                    
			'menu_icon'       => 'dashicons-clipboard', 
			'capability_type' => 'page',
			'map_meta_cap'    => true,
			'query_var'       => 'Sizing',
		) );

		register_taxonomy( 'carring-icons' , array( $this->post_type ), array(
			'hierarchical'      => false,
			'labels'            => array(
				'name'              => esc_html__( 'Carring Icons',         AW_TEXTDOMAIN ),
				'singular_name'     => esc_html__( 'Carring icon',          AW_TEXTDOMAIN ),
				'menu_name'         => esc_html__( 'Carring Icons',         AW_TEXTDOMAIN ),
				'all_items'         => esc_html__( 'All Carring Icons',     AW_TEXTDOMAIN ),
				'edit_item'         => esc_html__( 'Edit Carring icon',     AW_TEXTDOMAIN ),
				'view_item'         => esc_html__( 'View Carring icon',     AW_TEXTDOMAIN ),
				'update_item'       => esc_html__( 'Update Carring icon',   AW_TEXTDOMAIN ),
				'add_new_item'      => esc_html__( 'Add New Carring icon',  AW_TEXTDOMAIN ),
				'new_item_name'     => esc_html__( 'New Carring icon Name', AW_TEXTDOMAIN ),
				'parent_item'       => esc_html__( 'Parent Carring icon',   AW_TEXTDOMAIN ),
				'parent_item_colon' => esc_html__( 'Parent Carring icon:',  AW_TEXTDOMAIN ),
				'search_items'      => esc_html__( 'Search Carring Icons',  AW_TEXTDOMAIN ),
			),
			'public'            => true,
			'show_ui'           => true,
			// 'show_in_nav_menus' => true,
			// 'show_admin_column' => true,
			'query_var'         => true,
		));


		register_post_type( $this->sizing_post_type, array( 
			'rewrite' => array(
				'slug' => $this->sizing_post_type
			),
			'has_archive' => true,
			'query_var' => true,
			'publicly_queryable' => true,
			// 'public' => true,
			)
		 );
	}

	
	function size_guide_metaboxes()
	{                                     
	    add_meta_box( 'sizing-boxes',
		'Sizing',
		array( $this, 'metaboxes_callback' ),
		'aw-manufacturer',
		'normal',
		'high' );
	}	

	function metaboxes_callback() { 
		?>
		<div class="wrap">
			<div class="add-size">
				<input type="text" id="manufacture-type" value=""><a id="manufacture-add-size-guide" data-postid="<?php echo get_the_ID() ?>" href="javascript:void(0)"> Add new Size Guide </a>
			</div>
			<?php
				$type_list = get_post_meta( get_the_ID(), '_product_type', false );
				$list = [];
				foreach( $type_list as $type ) {
					$tab = get_post( $type ); 
					$list[$tab->post_title] = $tab;
				}

				ksort( $list );
			?>
			<div class="aw-size-list">
				<?php if ( $list ): ?>

					<div class="tab">
						<?php $i = 0; ?>
						<?php foreach ( $list as $item ): ?>
							<?php
								$i++;
							?>
							<button class="tablinks <?php if ( $i == 1 ) echo 'active' ?>" data-tab="tab-<?php echo $item->ID ?>"><?php echo $item->post_title ?></button>
						<?php endforeach ?>

					</div>
					<div class="tab-content">
						<?php $j = 0; ?>
						<?php foreach ( $list as $item ): 
							$display_name = get_post_meta( $item->ID, '_eskimo_cat', true );
							$img_link = get_post_meta( $item->ID, '_imgURL', true );
							$htm = get_post_meta( $item->ID, '_htm', true );
							$carring = get_post_meta( $item->ID, '_carring_icons', true );
							$chart = get_post_meta( $item->ID, '_chart', true );
							?>
							<?php $j++; ?>
							<div id="tab-<?php echo $item->ID ?>" class="tabcontent <?php if ( $j == 1 ) echo 'active' ?>">
								<table class="form-table">
									<tbody>
										<tr>
											<th scope="row">Display Name</th>
											<td>
												<input type="text" size="30" class="guide-display-name large-text" value="<?php echo $display_name; ?>">
											</td>
										</tr>
										<tr>
											<th scope="row">Size Guide Image</th>
											<td>
												<input type="text" size="30" class="guide-img-link large-text" value="<?php echo $img_link; ?>">
											</td>
										</tr>
										<tr>
											<th scope="row">How to measure</th>
											<td>
												<textarea rows="4" class="guide-htm large-text"><?php echo $htm; ?></textarea>
											</td>
										</tr>
										<tr>
											<th scope="row">Carring icons</th>
											<td>
												<input rows="4" class="guide-carring large-text" value="<?php echo $carring ?>">
											</td>
										</tr>
										<tr>
											<th scope="row">Size Chart</th>
											<td>
												<textarea rows="5" class="guide-chart large-text" ><?php echo $chart; ?></textarea>
												<div class="description"> Each line is a row, each column seperated by comma. </div>
											</td>
										</tr>
										<tr>
											<th scope="row"><a href="javascript:void(0)" data-guide="<?php echo $item->ID ?>" class="guide-save"><span class="dashicons dashicons-yes"></span></a> / <a href="javascript:void(0)" class="guide-delete" data-manufacturer="<?php echo get_the_ID();  ?>" data-guide="<?php echo $item->ID ?>"><span class="dashicons dashicons-no"></span></a></th>
										</tr>
								</tbody>
							</table>
							</div>
						<?php endforeach ?>
					</div>
				<?php endif ?>
			</div>
		</div>
	<?php }

	function add_sizing_import_page() {
		add_submenu_page( 'edit.php?post_type=aw-manufacturer', 'Import sizing guides', 'Import sizing guide', 'manage_options', 'aw-sizing-import', array( $this, 'add_sizing_import_page_callback' ) );
	}

	function add_sizing_import_page_callback() { ?>
		<div class="wrap">
			<h2><?php echo get_admin_page_title(); ?></h2>
			<a href="javascript:void(0)" id="aw-sizing-import" onclick="return confirm('Are you sure want to import')" > <?php _e( 'import', AW_TEXTDOMAIN ) ?> </a>
		</div>
	<?php }

	// Read the source charts and prepare data for the sizing-guide import.
	function _prepare_chart( $path, $charts ) {
		$size_chart = array();

		foreach ( $charts as $chart ) {
			if ( $chart != '.' && $chart != '..' ) {
				$reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
				$reader->setReadDataOnly(true);
				$spreadsheet = $reader->load( $path . $chart );

				$work_sheets = $reader->listWorksheetInfo( $path . $chart );

				// $size_chart['default'][ $default_size_path . $default_guide ]
				$chart_arr = array();
				foreach ( $work_sheets  as $work_sheet ) {
					
					$cur_sheet = $spreadsheet->getSheetByName( $work_sheet['worksheetName'] );
					
					$temp_arr = array();

					foreach ($cur_sheet->getRowIterator() as $row) {
						$cellIterator = $row->getCellIterator();
						$cellIterator->setIterateOnlyExistingCells(FALSE);
						$i = 0;
						
						foreach ($cellIterator as $cell) {
							$temp_arr[$i][] = $cell->getValue();
							$i++;
						}
					}


					$col = array();
					$col['cat_id'] = $temp_arr[ 1 ][0];
					$col['image'] = $temp_arr[ 1 ][1];
					$col['hms'] = $temp_arr[ 1 ][2];
					$col['icons'] = $temp_arr[ 1 ][3];

					$chart_columns = array();
					for ( $r = 0; $r < $i; $r++ ) { 
						// start from row 5 and row 6 can be blank
						$max = count( $temp_arr[ $r ] );
						for ( $j = 5; $j < $max; $j++ ) {
							$chart_columns[ $r ][ $j ] = $temp_arr[ $r ][ $j ];
							if ( $j != 6 && $temp_arr[ $r ][ $j ] == '' ) {
								break;
							}
						}
					}

					$col['chart_columns'] = $chart_columns;

					$chart_arr[ $work_sheet['worksheetName'] ][] = $col;
				}

				$size_chart[ $chart ] = $chart_arr;

			}
			
		}
		return  $size_chart;
	}

	// Import prepared sizing-guide data for each manufacturer.
	function _import_size_guide( $charts ) {
		$posts = array();
		foreach (  $charts as $name => $chart ) {
			$manufacture = $this->_import_manufacture( $name );

			foreach ( $chart as $sheet => $info ) {
				$guide = $this->_create_guide( $sheet, $info );
				add_post_meta( $manufacture, '_product_type', $guide, false );
			}
		}
		die();
	}

	function get_manufactures_id_array() {
		$manufactures = get_posts( array( 'numberposts' => -1, 'post_type' => $this->post_type, 'post_status' => 'publish' ) );
		$options = array();
		if ( $manufactures ) {
			foreach ( $manufactures as $manufacture ) {
				$options[ $manufacture->ID ] = $manufacture->post_title;
			}
		}
		return $options;
	}

	function _import_manufacture( $name ) {
		if ( $name ) {
			$manufacture_name = substr( $name, 0, -5 );
			$manufacture_exist = get_posts( 
			array(
				'post_type' => $this->post_type,
				's'   => $manufacture_name,
				)
			);

		
			if ( empty( $manufacture_exist ) ) {
				return $this->_create_manufacture( $manufacture_name );
			} else {
				return $manufacture_exist[0]->ID ;
			}
		}
	}

	function _create_manufacture( $name, $eskimo_id = null ) {
		$arr = array(
			'post_author' => get_current_user_id(),
			'post_title' => $name,
			'post_type' => $this->post_type,
			'post_status' => 'publish'
		);
		$new_manufacture = wp_insert_post( $arr );
		if ( $eskimo_id ) {
			add_post_meta( $new_manufacture , '_eskimo_id', $eskimo_id, true );
		}

		return $new_manufacture;
	}

	function process_manufacture( $data = null ) {
		$manufacture = $this->_check_exist( $data );
		return $manufacture;
	}

	function _check_exist( $data ) {
		$manufacture_exist = get_posts( 
			array(
				'post_type' => $this->post_type,
				'meta_key'   => '_eskimo_id',
				'meta_value' => $data['eskimo_id'],
			)
		);

		if ( empty( $manufacture_exist ) ) {
			return $this->_create_manufacture( $data['name'], $data['eskimo_id'] );
		} else {
			return $manufacture_exist[0]->ID ;
		}
	}

	function _create_guide( $sheet = null, $info = null ) {

		$arr = array(
			'post_author' => get_current_user_id(),
			'post_title' => $sheet,
			'post_type' => $this->sizing_post_type,
		);

		$guide = wp_insert_post( $arr );

		$cat_id = $info[0]['cat_id'];
		if ( $cat_id ) {
			add_post_meta( $guide, '_eskimo_cat', $cat_id, true );
		}

		$image = $info[0]['image'];
		if ( $image ) {
			add_post_meta( $guide, '_imgURL', $image, true );
		}

		$hms = $info[0]['hms'];
		if ( $hms ) {
			add_post_meta( $guide, '_htm', $hms, true );
		}

		$icons = $info[0]['icons'];
		if ( $icons ) {
			add_post_meta( $guide, '_carring_icons', $icons, true );
		}
		
		$chart_columns = $info[0]['chart_columns'];
		if ( !empty( $chart_columns ) ) {
			$rows = array();
			foreach ( $chart_columns as $chart_column ) {
				$i = 0;
				foreach ( $chart_column as $text ) {
					if ( $text ) {
						$rows[ $i ][] = $text;
						$i++;
					}
				}
			}

		}
		// convert rows to text for mart
		$chart_text = '';
		foreach ( $rows as $row ) {
			$line = implode( ',' , $row);
			$chart_text .= $line . "\n";
		}
		add_post_meta( $guide, '_chart', $chart_text, true );

		return $guide;
	}

	function _create_new_type( $name ) {
		$arr = array(
			'post_author' => get_current_user_id(),
			'post_title' => $name,
			'post_type' => $this->sizing_post_type,
		);

		$type = wp_insert_post( $arr );
		return $type;
	}

	function aw_taxonomy_add_new_meta_field() {
		?>
		<div class="form-field">
			<label for="term-sliders"><?php _e('Image Link', AW_TEXTDOMAIN); ?></label>
			<input name="img-link" class="large-text" value="">
		</div>
		<?php
	}

	//Product Cat Edit page
	function aw_taxonomy_edit_meta_field($term) {
		$term_id = $term->term_id;
		$img_link = get_term_meta( $term_id, '_img_link', true );
		?>
		<tr class="form-field">
			<th scope="row" valign="top"><label for="cat-additional-prod"><?php _e('Image Link', AW_TEXTDOMAIN); ?></label></th>
			<td>
				<input type="text" name="img-link" class="large-text" value="<?php echo $img_link ?>">
			</td>
		</tr>
		<?php
	}

	// Save extra taxonomy fields callback function.
	function save_taxonomy_custom_meta( $term_id ) {

		$img_link = isset( $_POST['img-link'] ) ? $_POST['img-link'] : null;
		if ( $img_link ) {
			update_term_meta( $term_id, '_img_link', $img_link );
		} else {
			delete_term_meta( $term_id, '_img_link', null );
		}
	}
}
$GLOBALS['aw_manufacturer'] = new AW_MANUFACTURER();
