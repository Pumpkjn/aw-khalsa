<?php
/*
 * Template Name: Sizing Assistant */

get_header();



if ( !is_user_logged_in() ) {
    wp_safe_redirect( get_permalink( get_option('woocommerce_myaccount_page_id') ) );
    exit;
} else {
global $khalsa_svg;
?>
<div id="content" class="container-fluid unique-page-footer">
    <div id="content-inner">
        <div class="inner fixed">
            <div class="cat-banner">
                <div data-jarallax data-type="scroll" data-speed="0.75" data-img-size="cover" class="jarallax cat-info" style="background-image: url( <?php echo get_the_post_thumbnail_url() ?> )">
                    <h2 class="product_title entry-title heading-title"><?php echo esc_attr( get_the_title() ); ?></h2>
                </div>

            </div>
        </div>

        <div class="coming-soon">
            <h4>Coming Very Soon!</h4>
            <p>We are busy putting the finishing touches to our sizing assistant and can’t wait to share <br> it with you. Please check back again soon.<br>
                In the meantime did you know every product on our site has its own bespoke sizing <br> guide to help you select the correct size for your child? Simply click on the sizing guide<br> link on the respective product page. </p>
        </div>

        <!--
    <div class="inner sizing-assistance-box">
        <?php global $aw_school,$aw_children; ?>
        <form name="aw-child-submit-form" id="aw-child-submit-form" class="child-info-form" method="post" enctype="multipart/form-data">
            <div class="childInfo">
                <div class="row">
                    <div class="col-md-12">
                        <h4 style="color:#ED6044">Welcome to your sizing assistant</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <p style="color:#ED6044">Please select the following</p>
                    </div>
                    <div class="col-md-3">
                        <a href="#sizing-htm">Click here to learn how to measure</a>
                    </div>
                </div>
                <div class="row" style="margin-top: 30px">
                    <div class="col-md-2 khalsa-select">
                        <div class="form-group">
                             <label for="chile-gender"><?php _e( 'Gender', AW_TEXTDOMAIN ) ?></label> 
                            <select class="form-control" id="child-gender" name="child-gender">
                                <option value="" disabled selected>Gender</option>
                                <option value="boy"><?php _e( 'Boy', AW_TEXTDOMAIN ) ?></option>
                                <option value="girl"><?php _e( 'Girl', AW_TEXTDOMAIN ) ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="btn-group measurement-buttons" data-toggle="buttons">
                            <label class="btn btn-default btn-off btn-xs cm-button active">
                                <input type="radio" value="cm" class="switch-measure"><?php _e( 'cm', AW_TEXTDOMAIN ) ?>
                            </label>
                            <label class="btn btn-default btn-on btn-xs inch-button">
                                <input type="radio" value="inches" class="switch-measure"><?php _e( 'inches', AW_TEXTDOMAIN ) ?>
                            </label>
                            <input type="hidden" id="measure-type" class="measure-type" name="measureType" value="cm">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button id="clear-measure" class="btn btn-primary measurement-clear-filter">Clear Filter</button>
                    </div>
                </div>

            </div>


            <div class="childMeasurement">
                <div class="row">
                    <div class="col-md-4" style="margin-bottom: 30px;">
                        <p style="color:#ED6044">Select your childs measurements</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7 col-sm-12">
                        <div class="form">

                            <div class="form-group row">
                                <label for="child-height" class="col-2 col-form-label"><?php _e( 'Height', AW_TEXTDOMAIN ) ?><span class="measurement"></span></label>
                                <div class="range-slider col-9">
                                    <input type="range" class="aw-measure custom-range form-control" min="112.5" max="172.5" step="0.5" id="child-height" name="child-height" value="115.5">
                                    <output name="" class="aw-measure-display">115.5</output>
                                    <input type="hidden" id="real-height" class="real-measure" name="real-height" value="115.5">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="child-neck" class="col-2 col-form-label"><?php _e( 'Neck', AW_TEXTDOMAIN ) ?><span class="measurement"></span></label>
                                <div class="range-slider col-9">
                                    <input type="range" class="aw-measure custom-range form-control" min="10" max="45" step="0.5" id="child-neck" name="child-neck" value="11.5">
                                    <output name="" class="aw-measure-display">11.5</output>
                                    <input type="hidden" id="real-neck" class="real-measure" name="real-neck" value="11.5">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="child-chest" class="col-2 col-form-label"><?php _e( 'Chest', AW_TEXTDOMAIN ) ?><span class="measurement"></span></label>
                                <div class="range-slider col-9">
                                    <input type="range" class="aw-measure custom-range form-control" min="51" max="203" step="0.5" id="child-chest" name="child-chest" value="53.5">
                                    <output name="" class="aw-measure-display">53.5</output>
                                    <input type="hidden" id="real-chest" class="real-measure" name="real-chest" value="53.5">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="child-waist" class="col-2 col-form-label"><?php _e( 'Waist', AW_TEXTDOMAIN ) ?><span class="measurement"></span></label>
                                <div class="range-slider col-9">
                                    <input type="range" class="aw-measure custom-range form-control" min="38.5" max="177.5" step="0.5" id="child-waist" name="child-waist" value="56">
                                    <output name="" class="aw-measure-display">56</output>
                                    <input type="hidden" id="real-waist" class="real-measure" name="real-waist" value="56">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="child-arm" class="col-2 col-form-label"><?php _e( 'Arm Length', AW_TEXTDOMAIN ) ?><span class="measurement"></span></label>
                                <div class="range-slider col-9">
                                    <input type="range" class="aw-measure custom-range form-control" min="38.5" max="127" step="0.5" id="child-arm" name="child-arm" value="42">
                                    <output name="" class="aw-measure-display">42</output>
                                    <input type="hidden" id="real-arm" class="real-measure" name="real-arm" value="42">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="child-leg" class="col-2 col-form-label"><?php _e( 'Inside Leg', AW_TEXTDOMAIN ) ?><span class="measurement"></span></label>
                                <div class="range-slider col-9">
                                    <input type="range" class="aw-measure custom-range form-control" min="38.5" max="127" step="0.5" id="child-leg" name="child-leg" value="42">
                                    <output name="" class="aw-measure-display">42</output>
                                    <input type="hidden" id="real-leg" class="real-measure" name="real-leg" value="42">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="child-shoe" class="col-2 col-form-label">Shoe Size</label>
                                <div class="range-slider col-9">
                                    <input type="range" class="aw-measure custom-range form-control" min="1.0" max="15.0" step="0.5" id="child-shoe" name="child-shoe" value="3.5">
                                    <output name="" class="aw-measure-display">3.5</output>
                                    <input type="hidden" id="real-shoe" class="real-measure" name="real-shoe" value="3.5">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <div id="child-figure-container">
                            <canvas id="child-figure"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="aw-action" value="add-child">
        </form>
    </div>
-->

        <!--
    <div id="sizing-htm" class="sizing-how-to-measure container-fluid">
        <div class="row">
            <div class="col-md-3 col-3 sidebar">
                <div class="term-sidebar" id="">
                    <ul>
                        <li>
                            <a data-toggle="collapse" href="#htm1" aria-expanded="false" aria-controls="collapseKhalsa" class="collapsed">
                                How to Measure 
                            </a>
                        </li>

                        <li>
                            <a data-toggle="collapse" href="#htm2" aria-expanded="false" aria-controls="collapseKhalsa" class="collapsed">
                                Garment Care
                            </a>
                        </li>

                        <li>
                            <a data-toggle="collapse" href="#htm3" aria-expanded="false" aria-controls="collapseKhalsa" class="collapsed">
                                Sizing guide
                            </a>
                        </li>

                        <li>
                            <a data-toggle="collapse" href="#htm4" aria-expanded="false" aria-controls="collapseKhalsa" class="collapsed">
                                How to Tie a Tie
                            </a>
                        </li>

                    </ul>
                </div>
            </div>

            <div class="col-md-9">
                <div class="row term-content" style="padding-bottom: 50px;">
                    <div class="col-md-12">
                        <p>
                            <a data-toggle="collapse" href="#htm1" aria-expanded="false" aria-controls="collapseKhalsa" class="collapsed">
                                How to Measure
                            </a>
                        </p>
                        <div class="collapse term-collapse" id="htm1">
                            <div class="card card-body">
                                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident.
                            </div>
                        </div>

                        <p>
                            <a data-toggle="collapse" href="#htm2" aria-expanded="false" aria-controls="collapseKhalsa" class="collapsed">
                                Garment care
                            </a>
                        </p>
                        <div class="collapse term-collapse" id="htm2">
                            <div class="card card-body">
                                
                            </div>
                        </div>

                        <p>
                            <a data-toggle="collapse" href="#htm3" aria-expanded="false" aria-controls="collapseKhalsa" class="collapsed">
                                Sizing guide
                            </a>
                        </p>
                        <div class="collapse term-collapse" id="htm3">
                            <div class="card card-body">
                                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident.
                            </div>
                        </div>

                        <p>
                            <a data-toggle="collapse" href="#htm4" aria-expanded="false" aria-controls="collapseKhalsa" class="collapsed">
                                How to tie a tie
                            </a>
                        </p>
                        <div class="collapse term-collapse" id="htm4">
                            <div class="card card-body">
                                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident.
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
-->
    </div>
</div>
<?php } ?>
<?php
get_footer();
?>
