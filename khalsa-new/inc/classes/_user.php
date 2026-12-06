<?php
// Function map
// - Admin tools: add_user_tool_page(), add_user_tool_page_callback().
// - CSV export: _export_user(), _prepare_user_array(), array_to_csv_download().
Class AW_USER {

	public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_user_tool_page' ) );
	}

    function add_user_tool_page() {
		add_submenu_page( 'users.php', 'Tools', 'Tools', 'manage_options', 'aw-user-tool', array( $this, 'add_user_tool_page_callback' ) );
	}

    function add_user_tool_page_callback() { ?>
        <div class="wrap">
			<h2><?php echo get_admin_page_title(); ?></h2>
			<a href="<?php echo admin_url( 'admin-ajax.php?action=aw-export-user' ) ?>" onclick="return confirm('Are you sure want to export')" > <?php _e( 'export', AW_TEXTDOMAIN ) ?> </a>
		</div>
	<?php }

	function _export_user() {
		$user_arr = $this->_prepare_user_array();
		$this->array_to_csv_download( $user_arr );
		// $url = admin_url( 'users.php?page=aw-user-tool' );
		// wp_safe_redirect( $url );
		exit;
	}

	// Collect WordPress user details for the export rows.
	function _prepare_user_array() {
		$users = get_users();
		$users_arr = array();
		$max_clm = 3;

		foreach( $users as $user ) {
			$roles = $user->roles;
			if( in_array( 'customer', $roles ) ) {
				$user_id = $user->ID;
				$first_name = get_user_meta( $user_id, 'first_name', true );
				$last_name = get_user_meta( $user_id, 'last_name', true );
				$user_email = $user->user_email;
				$schools = get_user_meta( $user_id, '_interested_schools', true );
				$u = array( $first_name, $last_name, $user_email );
				if( $schools && $schools != '' ) {
					$schools_arr = unserialize( $schools );
					foreach( $schools_arr as $s ) {
						$u[] = get_the_title( $s );
					}
				}
				
				$max_count = count( $u );
				if( $max_clm < $max_count ) {
					$max_clm = $max_count;
				}
			}
			$user_arr[] = $u;

		}

		$heading = array( 'First Name', 'Last Name', 'Email' );
		if( $max_clm > 3 ) {
			$school_clm = $max_clm - 3;
			for( $j = 1; $j <= $school_clm; $j++ ) {
				$heading[] = 'School ' . $j;
			}
		}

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
$GLOBALS['aw_user'] = new AW_USER();
