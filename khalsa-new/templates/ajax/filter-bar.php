
<?php 
global $wp_query,$aw_Woocommecer_extend;
$filter_data = $wp_query->filter_data;

$boy_cat = $aw_Woocommecer_extend->boy_cat;
$boy_id = $boy_cat->term_id;
$girl_cat = $aw_Woocommecer_extend->girl_cat;
$girl_id = $girl_cat->term_id;

$genders = $filter_data['genders'];
$cat_list = $filter_data['cats'];
$c_types = $filter_data['c_types'];
$color_attributes = $filter_data['colors'];
$c_attributes = $filter_data['c_attributes'];

$selected = $filter_data['selected'];
$cat_filters = $selected['cat_filters'];
$type_filters = $selected['type_filters'];
$color_filters = $selected['color_filters'];

?>
<div class="filter-holder inner">
	<div class="filter-header">
		<!-- <h5> <?php _e('Filters', AW_TEXTDOMAIN) ?> </h5>
		<hr style="width:100%; height: 1px; background-color:#CACCCC;"> -->
	</div>
	<div class="filter-content">
		<div class="filter-selection">
			<div class="gender">
				<button class="aw-dropdown-trigger" data-dropdown="new-gender-filter">Gender</button>
				<div class="aw-filter-option-holder">
					<ul id="new-gender-filter" class="new-filter <?php if( $selected['cat'] == $boy_id || $selected['cat'] == $girl_id ) echo 'gender-page' ?>">
						<!-- <li data-id="<?php echo $boy_id.','.$girl_id; ?>" data-type="multiple" class="<?php echo $aw_Woocommecer_extend->get_checked( 'both' ) ?>">Unisex</li> -->
						<li data-id="<?php echo $boy_id ?>" data-type="single" class="<?php echo $aw_Woocommecer_extend->get_checked( $boy_id, $selected['genders'], $selected['cat'] ) ?>">Boy</li>
						<li data-id="<?php echo $girl_id ?>" data-type="single" class="<?php echo $aw_Woocommecer_extend->get_checked( $girl_id, $selected['genders'], $selected['cat'] ) ?>">Girl</li>
					</ul>
					<div class="aw-new-filter-button-holder <?php if( $selected['cat'] == $boy_id || $selected['cat'] == $girl_id ) echo 'gender-page' ?>">
						<button class="aw-new-filter-trigger">Filter</button>
					</div>
				</div>					
			</div>

			<div class="category-filter">
				<button class="aw-dropdown-trigger" data-dropdown="new-cat-filter">Categories</button>
				<div class="aw-filter-option-holder">
					<ul id="new-cat-filter" class="new-filter <?php if( $selected['cat'] == $boy_id || $selected['cat'] == $girl_id ) echo 'gender-page' ?>">
						<?php if ( $cat_list['depth'] == 0 ): ?>
							<?php foreach (  $cat_list['cat'] as $child_id => $child_name  ): ?>
								<li  data-id="<?php echo $child_id ?>" id="cat-<?php echo $child_id ?>" data-type="single" class="<?php echo $aw_Woocommecer_extend->get_checked( $child_id, $selected['cats'], $selected['cat'] ) ?>"><?php echo esc_attr( $child_name ); ?></li>
							<?php endforeach ?>
						<?php else: ?>
			
							<?php foreach (  $cat_list['cat'][ $cat->term_id ]['child'] as $child_id => $child_name  ): ?>
								<li  data-id="<?php echo $child_id ?>" id="cat-<?php echo $child_id ?>" data-type="single" class="<?php echo $aw_Woocommecer_extend->get_checked( $child_id, $selected['cats'], $selected['cat'] ) ?>"><?php echo esc_attr( $child_name ); ?></li>
							<?php endforeach ?>
						<?php endif; ?>
					</ul>
					<div class="aw-new-filter-button-holder <?php if( $selected['cat'] == $boy_id || $selected['cat'] == $girl_id ) echo 'gender-page' ?>">
						<button class="aw-new-filter-trigger">Filter</button>
					</div>
				</div>
			</div>
		
			<?php if( !empty($c_types ) ) : ?>
				<div class="Type">
					<button class="aw-dropdown-trigger" data-dropdown="new-cat-filter">Type</button>
						<div class="aw-filter-option-holder">
							<ul id="new-type-filter" class="new-filter <?php if( $selected['cat'] == $boy_id || $selected['cat'] == $girl_id ) echo 'gender-page' ?>">
								<?php foreach ( $c_types as $term_id => $type ):
									?>
									<li data-id="<?php echo $term_id ?>" id="attr-<?php echo $term_id ?>" data-type="single" class="<?php echo $aw_Woocommecer_extend->get_checked( $term_id, $selected['subcats'], $selected['cat'] ) ?>"><?php echo esc_attr( $type ); ?></li>
								<?php endforeach; ?>
							</ul>
							<div class="aw-new-filter-button-holder <?php if( $selected['cat'] == $boy_id || $selected['cat'] == $girl_id ) echo 'gender-page' ?>">
								<button class="aw-new-filter-trigger">Filter</button>
							</div>
						</div>
				</div>
			<?php endif; ?>
		
			<?php if( !empty($c_attributes) ) : ?>
				<div class="color">
					<button class="aw-dropdown-trigger" data-dropdown="new-color-filter">Color</button>
						<div class="aw-filter-option-holder">
							<ul id="new-color-filter" class="new-filter <?php if( $selected['cat'] == $boy_id || $selected['cat'] == $girl_id ) echo 'gender-page' ?>">
								<?php foreach ( $c_attributes as $term_id => $color ):
									?>
									<li data-id="<?php echo $term_id ?>" id="attr-<?php echo $term_id ?>" data-type="single" class="<?php echo $aw_Woocommecer_extend->get_checked( $term_id, $selected['colors'], $selected['cat'] ) ?>"><?php echo esc_attr( $color ); ?></li>
								<?php endforeach; ?>
							</ul>
							<div class="aw-new-filter-button-holder <?php if( $selected['cat'] == $boy_id || $selected['cat'] == $girl_id ) echo 'gender-page' ?>">
								<button class="aw-new-filter-trigger">Filter</button>
							</div>
						</div>
				</div>
			<?php elseif ( !empty($color_attributes) ) : ?>
				<!-- <div class="color">
					<button class="aw-dropdown-trigger" data-dropdown="new-color-filter">Color</button>
						<div class="aw-filter-option-holder">
							<ul id="new-color-filter" class="new-filter <?php if( $selected['cat'] == $boy_id || $selected['cat'] == $girl_id ) echo 'gender-page' ?>">
								<?php foreach ( $color_attributes as $term_id => $color ):
									?>
									<li data-id="<?php echo $term_id ?>" id="attr-<?php echo $term_id ?>" data-type="single" class="<?php echo $aw_Woocommecer_extend->get_checked( $term_id, $colors, $cat ) ?>"><?php echo esc_attr( $color ); ?></li>
								<?php endforeach; ?>
							</ul>
							<div class="aw-new-filter-button-holder">
								<button class="aw-new-filter-trigger">Filter</button>
							</div>
						</div>
				</div> -->
			<?php endif; ?>
			</div>
			<?php if( !empty( $cat_filters ) || !empty($color_filters) ) : ?>
				<div class="filter-variable-bar">
					<a class="filter-clear-all" href="#">Filters:</a>
					<div class="filter-clear-single-option">
						<?php foreach ($cat_filters as $ca_filter) : ?>
							<span class="filter-clear" href="#" data-id="<?php echo $ca_filter->term_id; ?>" data-type="cat"><?php echo $ca_filter->name; ?></span>
						<?php endforeach; ?>

						<?php foreach ($type_filters as $ty_filter) : ?>
							<span class="filter-clear" href="#" data-id="<?php echo $ty_filter->term_id; ?>" data-type="type"><?php echo $ty_filter->name; ?></span>
						<?php endforeach; ?>
					
						<?php foreach ($color_filters as $co_filter) : ?>
							<span class="filter-clear" href="#" data-id="<?php echo $co_filter->term_id; ?>" data-type="color"><?php echo $co_filter->name; ?></span>
						<?php endforeach; ?>
					</div>
					<?php if ( !empty( $cat_filters ) || !empty( $type_filters ) || !empty( $color_filters ) ) : ?>
							<div class="clear-filter">
								<span class="bar-clear-filter">Clear</span>
							</div>
						<?php endif; ?>
				</div>
			<?php  endif; ?>
	</div>
</div>