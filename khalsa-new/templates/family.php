<?php global $aw_children; ?>
<div class="user-family">
<div>
	<a class="family-action" href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ) . "add-child" ?>"> <?php _e( 'Add Child', AW_TEXTDOMAIN ) ?> </a>
</div>
<?php
	$parent = get_current_user_id();
?>

<?php if ( $parent ): ?>
	<table class="table">
	<?php $children = $aw_children->get_children( $parent ); ?>
	<?php if ( $children ): ?>
		<?php foreach ( $children as $child ): ?>
			<tr>
				<td scope="row">
					<a href="<?php echo add_query_arg ('id', $child->ID, get_permalink( get_option('woocommerce_myaccount_page_id') ) . "child") ?>"><?php echo $child->post_title ?></a>
					<?php
					$modify_date = get_post_meta( $child->ID, '_modify_date', true );
					if ( $modify_date && $modify_date != '' ) {
						if ( $aw_children->more_than_3m( $modify_date ) ) { ?>
							<p class="notify"> Child has not been updated for 3 months. </p>
						<?php }
					}
					?>
				</td>
				<?php
					$school = get_post_meta( $child->ID, '_school', true );
					$gender = get_post_meta( $child->ID, '_gender', true );

					if ( $school != '' ) { 
						$link = add_query_arg( array( 'child' => $child->ID, 'gender' => $gender ), get_permalink( $school ) );
					?>
						<td class="family-buy-action"><a href="<?php echo esc_url( $link ) ?>">Buy <span> Items for <?php echo $child->post_title ?></span></a></td>
					<?php } else {
						// $link = get
						?>
						<td class="family-buy-action"><a href="http://khalsa.moot.ltd/school/">Buy <span> Items for <?php echo $child->post_title ?></span></a></td>
					<?php } ?>
			  		<td class="family-delete-action"><a href="<?php echo add_query_arg (array('id' => $child->ID, 'action' => 'aw-delete-child'), get_permalink( get_option('woocommerce_myaccount_page_id') ) . "family") ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
			</tr>


		<?php endforeach ?>
	<?php endif ?>
	</table>
<?php endif ?>
</div>