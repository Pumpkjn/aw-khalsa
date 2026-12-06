<?php
// School Page Widget
add_action( 'widgets_init', 'aw_khalsa_shop_filter_init' );
function aw_khalsa_shop_filter_init() {
	register_widget( 'AW_khalsa_shop_filter_Widget' );
	register_widget( 'AW_khalsa_shop_attribute_Widget' );
}

class AW_khalsa_shop_filter_Widget extends WP_Widget {
	public function __construct() {
		$widget_ops = array( 'classname' => 'aw_shop_filter_widget', 'description' => 'Product Filter for shop' );
		parent::__construct( 'aw-shop-filter-widget', 'AW Widget: Khalsa Shop Filter', $widget_ops );
		add_action( 'save_post', array( $this, 'flush_widget_cache' ) );
		add_action( 'deleted_post', array( $this, 'flush_widget_cache' ) );
		add_action( 'switch_theme', array( $this, 'flush_widget_cache' ) );
	}
	public function widget($args, $instance) {
		$cache = array();
		if ( ! $this->is_preview() ) {
			$cache = wp_cache_get( 'aw_shop_filter_widget', 'widget' );
		}

		if ( ! is_array( $cache ) ) {
			$cache = array();
		}

		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		if ( isset( $cache[ $args['widget_id'] ] ) ) {
			echo $cache[ $args['widget_id'] ];
			return;
		}

		ob_start();
		?>
		<?php echo $args['before_widget']; ?>
		<ul>
		<?php
			$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'child_of' => 353 ) ); ?>
			<ul class="button-group" data-filter-group="school-product">
				<li><a class="school-prod-filter" data-filter="*" href="#">All Category</a></li>
				<?php foreach ( $terms as $term ) { ?>
					<li><a data-filter=".cat-<?php echo $term->term_id; ?>" href="#" class="school-prod-filter"><?php echo esc_attr( $term->name ); ?></a></li>
				<?php } ?>
			</ul>	
		
		<?php echo $args['after_widget']; ?>
		<?php


		if ( ! $this->is_preview() ) {
			$cache[ $args['widget_id'] ] = ob_get_flush();
			wp_cache_set( 'aw_shop_filter_widget', $cache, 'widget' );
		} else {
			ob_end_flush();
		}
	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = strip_tags( $new_instance['title'] );
		$this->flush_widget_cache();

		$alloptions = wp_cache_get( 'alloptions', 'options' );
		if ( isset( $alloptions['aw_shop_filter_widget'] ) ) {
			delete_option( 'aw_shop_filter_widget' );
		}
		return $instance;
	}

	public function flush_widget_cache() {
		wp_cache_delete( 'aw_shop_filter_widget', 'widget' );
	}

	public function form( $instance ) {
			$title = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
	?>
			<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php _e( 'Title:', 'dw-carousel' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" /></p>
	<?php
	}
}


// Shop Page Widget
class AW_khalsa_shop_attribute_Widget extends WP_Widget {
	public function __construct() {
		$widget_ops = array( 'classname' => 'aw_shop_attribute_widget', 'description' => 'Attribute Filter for shop' );
		parent::__construct( 'aw-shop-attribute-filter-widget', 'AW Widget: Khalsa Shop Attribute', $widget_ops );
		add_action( 'save_post', array( $this, 'flush_widget_cache' ) );
		add_action( 'deleted_post', array( $this, 'flush_widget_cache' ) );
		add_action( 'switch_theme', array( $this, 'flush_widget_cache' ) );
	}
	public function widget($args, $instance) {
		$cache = array();
		if ( ! $this->is_preview() ) {
			$cache = wp_cache_get( 'aw_shop_attribute_widget', 'widget' );
		}

		if ( ! is_array( $cache ) ) {
			$cache = array();
		}

		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		if ( isset( $cache[ $args['widget_id'] ] ) ) {
			echo $cache[ $args['widget_id'] ];
			return;
		}

		ob_start();
		?>
		<?php echo $args['before_widget']; ?>
		<ul>
		<?php
			$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'child_of' => 353 ) ); ?>
			<ul class="button-group" data-filter-group="school-product">
				<li><a class="school-prod-filter" data-filter="*" href="#">All Category</a></li>
				<?php foreach ( $terms as $term ) { ?>
					<li><a data-filter=".cat-<?php echo $term->term_id; ?>" href="#" class="school-prod-filter"><?php echo esc_attr( $term->name ); ?></a></li>
				<?php } ?>
			</ul>	
		
		<?php echo $args['after_widget']; ?>
		<?php
		wp_reset_postdata();

		if ( ! $this->is_preview() ) {
			$cache[ $args['widget_id'] ] = ob_get_flush();
			wp_cache_set( 'aw_shop_attribute_widget', $cache, 'widget' );
		} else {
			ob_end_flush();
		}
	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = strip_tags( $new_instance['title'] );
		$this->flush_widget_cache();

		$alloptions = wp_cache_get( 'alloptions', 'options' );
		if ( isset( $alloptions['aw_shop_attribute_widget'] ) ) {
			delete_option( 'aw_shop_attribute_widget' );
		}
		return $instance;
	}

	public function flush_widget_cache() {
		wp_cache_delete( 'aw_shop_attribute_widget', 'widget' );
	}

	public function form( $instance ) {
			$title = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
	?>
			<p><label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php _e( 'Title:', 'dw-carousel' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" /></p>
	<?php
	}
}
