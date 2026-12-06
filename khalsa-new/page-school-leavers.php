<?php
/*
 * Template Name: School Leavers */

get_header();
global $khalsa_svg;
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2 col-12 khalsa-fadeInUp">
            <div class="khalsa-content wpb_animate_when_almost_visible wpb_fadeInUp fadeInUp">
            <div class="school-leavers-img align-self-center">
            <?php $khalsa_svg->accessories_logo(); ?>
            </div>
            </div>
        </div>

    </div>

    <div class="row mt-5">
        <div class="col-md-5 offset-md-2 col-12">
            <h5>School Leavers first title line here</h5>
            <h5>Second line here</h5>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-2 offset-md-2 col-12 khalsa-fadeInUp">
            <!-- wpb_start_animation animated -->
            <div class="khalsa-content wpb_animate_when_almost_visible wpb_fadeInUp fadeInUp">
            <p>Information for School leavers here. Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
            </div>
        </div>

        <div class="col-md-4 offset-md-1 col-12">
            <?php echo do_shortcode('[contact-form-7 id="135" title="Contact form Khalsa"]') ?>
        </div>

    </div>
</div>
<?php
get_footer();
?>
