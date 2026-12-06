<?php
// Function map
// - Template selection: sizing_content(), aw_sizing_guide_get_template(), aw_get_template().
// - Shared rendering: load_template(), aw_menu_template().
// - Hook state: remove_all_filters(), restore_all_filters().
class AW_TEMPLATE {
	public function __construct() {
		add_action( 'pre_get_posts', array( $this, 'child_single' ) );
		add_action( 'template_include', array( $this, 'sizing_content' ) );
	}


	function aw_sizing_guide_get_template( $template = false ) {
		$templates = apply_filters( 'aw_sizing_guide_get_template', array(
			'page.php',
			'single.php',
			'index.php',
		) );

		if ( isset( $template ) && file_exists( trailingslashit( get_template_directory() ) . $template ) ) {
			return trailingslashit( get_template_directory() ) . $template;
		}

		$old_template = $template;
		foreach ( $templates as $template ) {
			if ( $template == $old_template ) {
				continue;
			}
			if ( file_exists( trailingslashit( get_template_directory() ) . $template ) ) {
				return trailingslashit( get_template_directory() ) . $template;
			}
		}
		return false;
	}

	// Resolve a theme template and include it when requested.
	public function load_template( $name, $extend = false, $include = true ) {
		if ( $extend ) {
			$name .= '-' . $extend;
		}

		$template = false;
		$template_dir = array(
			AW_STS_TEMP_DIR . $this->get_template_dir(),
			AW_STS_TEMP_DIR . 'templates/',
		);

		foreach( $template_dir as $temp_path ) {
			if ( file_exists( $temp_path . $name . '.php' ) ) {
				$template = $temp_path . $name . '.php';
				break;
			}
		}

		$template = apply_filters( 'aw-load-template', $template, $name );

		if ( !$template || !file_exists( $template ) ) {
			_doing_it_wrong( __FUNCTION__, sprintf( "<strong>%s</strong> does not exists in <code>%s</code>.", $name, $template ), '1.4.0' );
			return false;
		}

		if ( ! $include ) {
			return $template;
		}

		include $template;
	}

	function child_single() {
		global $aw_twitch_press, $wp_query;
		$condition = isset( $_GET['aw-ts'] ) ? $_GET['aw-ts'] : null;
		if ( $condition ) {
			$wp_query->is_single = true;
			$wp_query->is_home = false;
			$wp_query->is_404 = false;
		}
	}

	public function sizing_content( $template ) {

		global $aw_twitch_press, $wp_query;
		$options = get_option( 'aw_twitch_press_option', array() );
		$archive_twitch_page = isset( $options['archive-twitch-page'] ) ? $options['archive-twitch-page'] : null;

		// $template_folder = trailingslashit( get_template_directory() );
		if ( $archive_twitch_page ) {
			$page_template = get_post_meta( $archive_twitch_page, '_wp_page_template', true );
		}

		$page_template = isset( $page_template ) && !empty( $page_template ) ? $page_template : 'page.php';
		$this->page_template = $page_template;
		$condition = isset( $_GET['aw-ts'] ) ? $_GET['aw-ts'] : null;
		if ( is_single() && $condition ) {
			$template = AW_TWITCH_PRESS_DIR . '/templates/twitch-stream.php';
			wp_enqueue_script('aw-masonry', AW_TWITCH_PRESS_URI . '/assets/js/masonry.js', array( 'jquery' ) );
			wp_enqueue_script('twitch-stream', AW_TWITCH_PRESS_URI . '/assets/js/twitch-stream.js', array( 'jquery', 'aw-masonry' ) );
		}

		if ( is_tax( 'aw-twitch-channels' ) || is_tax( 'aw-twitch-channels-tag' ) || is_post_type_archive( 'aw-twitch-streams' ) ) {
			$twitch_client_id = isset( $options['twitch_client_id'] ) ? $options['twitch_client_id'] : '';
			if ( $twitch_client_id ) {
				
				$stream_page_items_per_row = isset( $options['stream_page_items_per_row'] ) ? $options['stream_page_items_per_row'] : 2;
				$template = AW_TWITCH_PRESS_DIR . '/templates/twitch-channels.php';
				wp_enqueue_script('aw-twitch-press-stream-archive-js', AW_TWITCH_PRESS_URI . '/assets/js/stream-archive.js', array( 'jquery', 'aw-infinitescroll' ) );
				$archive_page = isset( $options['archive-twitch-page'] ) ? $options['archive-twitch-page'] : '';
				if ( $archive_page ) {
					$archive_link = get_the_permalink( $archive_page );
				} else {
					$archive_link = '';
				}
				$aw = array(
					'ajax_url'      => admin_url( 'admin-ajax.php' ),
					'twitch_client_id' => $twitch_client_id,
					'archive_items_per_row' => $aw_twitch_press->twitch_directory_column_class( $stream_page_items_per_row ),
					'archive_link' => $archive_link,
				);
				wp_localize_script( 'aw-twitch-press-stream-archive-js', 'aw', $aw );
			}

		}
		return $template;
	}

	function aw_sizing_content( $content ) {
	}

	public function page_template_body_class( $classes ) {
		$classes[] = 'page-template';

		$template_slug  = $this->page_template;
		$template_parts = explode( '/', $template_slug );

		foreach ( $template_parts as $part ) {
			$classes[] = 'page-template-' . sanitize_html_class( str_replace( array( '.', '/' ), '-', basename( $part, '.php' ) ) );
			$classes[] = sanitize_html_class( str_replace( array( '.', '/' ), '-', basename( $part, '.php' ) ) );
		}
		$classes[] = 'page-template-' . sanitize_html_class( str_replace( '.', '-', $template_slug ) );

		return $classes;
	}

	// Save the callbacks before removing them from the requested hook.
	public function remove_all_filters( $tag, $priority = false ) {
		global $wp_filter, $merged_filters;

		// Filters exist
		if ( isset( $wp_filter[$tag] ) ) {

			// Filters exist in this priority
			if ( ! empty( $priority ) && isset( $wp_filter[$tag][$priority] ) ) {

				// Store filters in a backup
				$this->filters->wp_filter[$tag][$priority] = $wp_filter[$tag][$priority];

				// Unset the filters
				unset( $wp_filter[$tag][$priority] );

				// Priority is empty
			} else {

				// Store filters in a backup
				$this->filters->wp_filter[$tag] = $wp_filter[$tag];

				// Unset the filters
				unset( $wp_filter[$tag] );
			}
		}

		// Check merged filters
		if ( isset( $merged_filters[$tag] ) ) {

			// Store filters in a backup
			$this->filters->merged_filters[$tag] = $merged_filters[$tag];

			// Unset the filters
			unset( $merged_filters[$tag] );
		}

		return true;
	}

	public function restore_all_filters( $tag, $priority = false ) {
		global $wp_filter, $merged_filters;

		// Filters exist
		if ( isset( $this->filters->wp_filter[$tag] ) ) {

			// Filters exist in this priority
			if ( ! empty( $priority ) && isset( $this->filters->wp_filter[$tag][$priority] ) ) {

				// Store filters in a backup
				$wp_filter[$tag][$priority] = $this->filters->wp_filter[$tag][$priority];

				// Unset the filters
				unset( $this->filters->wp_filter[$tag][$priority] );
				// Priority is empty
			} else {

				// Store filters in a backup
				$wp_filter[$tag] = $this->filters->wp_filter[$tag];

				// Unset the filters
				unset( $this->filters->wp_filter[$tag] );
			}
		}

		// Check merged filters
		if ( isset( $this->filters->merged_filters[$tag] ) ) {

			// Store filters in a backup
			$merged_filters[$tag] = $this->filters->merged_filters[$tag];

			// Unset the filters
			unset( $this->filters->merged_filters[$tag] );
		}

		return true;
	}

	public function get_template_dir() {
		return apply_filters( 'aw_get_template_dir', 'templates/' );
	}

	function aw_get_template( $template = false ) {
		$templates = apply_filters( 'aw_get_template', array(
			'page.php',
			'single.php',
			'index.php',
		) );

		$temp_dir = array(
			1 => trailingslashit( get_stylesheet_directory() ),
			10 => trailingslashit( get_template_directory() )
		);

		if ( isset( $template ) ) {
			foreach( $temp_dir as $link ) {
				if ( file_exists( $link . $template ) ) {
					return $link . $template;
				}
			}
		}

		$old_template = $template;
		foreach ( $templates as $template ) {
			if ( $template == $old_template ) {
				continue;
			}
			foreach( $temp_dir as $link ) {
				if ( file_exists( $link . $template ) ) {
					return $link . $template;
				}
			}
		}
		return false;
	}


	function aw_menu_template() {
		$dir = AW_STS_DIR . "/templates/menu";
		$templates = array();
		$files = scandir( $dir );
			for ( $i = 0; $i < count( $files ) ;$i++ ){
				if($files[ $i ] !='.' && $files[ $i ] !='..')
				{
					$templates[] = $files[ $i ];
				}
			}
		
		if ( !empty( $templates ) ) {
			foreach ( $templates as $template ) {
				$template_name = substr( $template, 0, -4 );
				?>
				<div id="<?php echo $template_name; ?>" class="menu-content-panel">
					<?php $this->load_template( '/menu/' . $template_name ) ?>
				</div>
				<?php
			}
		}



		// $template = 
	}
}
$GLOBALS['aw_template'] = new AW_TEMPLATE();