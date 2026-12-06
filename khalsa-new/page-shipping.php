<?php
/*
 * Template Name: Shipping */

get_header();
?>
<div class="container-fluid">
    <div class="inner fixed">
        <div class="cat-banner">
            <div data-jarallax data-type="scroll" data-speed="0.75" data-img-size="cover" class="jarallax cat-info" style="background-image: url( <?php echo get_the_post_thumbnail_url() ?> )">
                <h2 class="product_title entry-title heading-title"><?php echo esc_attr( get_the_title() ); ?></h2>
            </div>

        </div>
    </div>

    <div class="inner">
        Shipping Content
    </div>
</div>
<?php
get_footer();
?>
