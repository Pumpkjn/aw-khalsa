<?php global $aw_school,$aw_children; ?>
<?php $child_id = isset( $_GET['id'] ) ? $_GET['id'] : null; ?>
<?php if ( $child_id ): ?>
<?php do_action( 'dwqa_before_child_update_form' ); ?>
<div class="container-fluid">
    <form name="aw-child-update-form" id="aw-child-update-form" class="child-info-form" method="post" enctype="multipart/form-data">
        <div class="childInfo">
           <!--  <div style="margin-bottom: 10px">
                <a class="family-action" href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ) . "add-child" ?>"> <?php _e( 'Add Child', AW_TEXTDOMAIN ) ?> </a>
            </div> -->
            <div class="row">
                <div class="col-md-6 col-sm-12">

                    <div class="form-group">

                        <input type="text" name="child-name" class="form-control" placeholder="Name" value="<?php echo get_the_title( $child_id ) ?>" disabled>
                    </div>

                    <div class="form-group form-select">

                        <select class="form-control" id="child-gender" name="child-gender">
                            <option <?php selected( get_post_meta( $child_id, '_gender', true ) , 'boy'  ) ?> value="boy"><?php _e( 'Boy', AW_TEXTDOMAIN ) ?></option>
                            <option <?php selected( get_post_meta( $child_id, '_gender', true ) , 'girl'  ) ?> value="girl"><?php _e( 'Girl', AW_TEXTDOMAIN ) ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group form-select">

                        <select class="form-control" id="child-school" name="child-school">
                            <?php $schools = $aw_school->schools; ?>
                            <?php if ( $schools ) : ?>
                            <?php foreach ( $schools as $school ): ?>
                            <option <?php selected( get_post_meta( $child_id, '_school', true ) , $school->ID  ) ?> value="<?php echo $school->ID ?>"><?php echo $school->post_title ?></option>
                            <?php endforeach ?>
                            <?php endif; ?>
                        </select>
                    </div>


                    <div class="form-group">

                        <input type="date" name="child-dob" class="form-control" placeholder="dd/mm/yyyy" value="<?php echo get_post_meta( $child_id, '_dob', true ) ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="measurementSelect">
            <div class="row">
                <div class="col-md-12">
                    <p style="color:#ED6044">Please select the following</p>
                </div>

            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="btn-group measurement-buttons" data-toggle="buttons">
                        <?php 
				$measureType = get_post_meta( $child_id, '_measureType', true );
			?>
                        <label class="btn btn-default btn-off btn-xs cm-button <?php if( $measureType == 'cm' ) { echo 'active'; } else { echo ''; } ?>">
                            <input type="radio" value="cm" class="switch-measure"><?php _e( 'cm', AW_TEXTDOMAIN ) ?>
                        </label>
                        <label class="btn btn-default btn-on btn-xs inch-button <?php if( $measureType == 'inches' ) { echo 'active'; } else { echo ''; } ?>">
                            <input type="radio" value="inches" class="switch-measure"><?php _e( 'inches', AW_TEXTDOMAIN ) ?>
                        </label>
                        <input type="hidden" id="measure-type" class="measure-type" name="measureType" value="<?php echo $measureType ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <!-- <button class="btn btn-primary measurement-clear-filter">Clear Filter</button> -->
                </div>
                <div class="col-md-4">
                    <a href="#childMeasurement">Click here to learn how to measure</a>
                </div>
            </div>
        </div>



        <div class="childMeasurement" id="childMeasurement">
            <div class="row">
                <div class="col-md-4">
                    <p style="color:#ED6044">Select your childs measurements</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-7 col-sm-12">
                    <div class="form">

                        <div class="form-group row">
                            <label for="child-height" class="col-2 col-form-label"><?php _e( 'Height', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider col-9">
                                <input type="range" class="aw-measure custom-range" min="44.5" max="69.0" step="0.5" step="0.5" id="child-height" name="child-height" value="<?php echo get_post_meta( $child_id, '_height', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_height', true ) ?>"></output>
                                <input type="hidden" id="real-height" name="real-height" class="real-measure" value="<?php echo get_post_meta( $child_id, '_height', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="child-neck" class="col-2 col-form-label"><?php _e( 'Neck', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider col-9">
                                <input type="range" class="aw-measure custom-range" min="4" max="17.5" step="0.5" id="child-neck" name="child-neck" value="<?php echo get_post_meta( $child_id, '_neck', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_neck', true ) ?>"></output>
                                <input type="hidden" id="real-neck" name="real-neck" class="real-measure" value="<?php echo get_post_meta( $child_id, '_neck', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="child-chest" class="col-2 col-form-label"><?php _e( 'Chest', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider col-9">
                                <input type="range" class="aw-measure custom-range" min="20.0" max="80.0" step="0.5" id="child-chest" name="child-chest" value="<?php echo get_post_meta( $child_id, '_chest', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_chest', true ) ?>"></output>
                                <input type="hidden" id="real-chest" name="real-chest" class="real-measure" value="<?php echo get_post_meta( $child_id, '_chest', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="child-waist" class="col-2 col-form-label"><?php _e( 'Waist', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider col-9">
                                <input type="range" class="aw-measure custom-range" min="15.0" max="70.0" step="0.5" id="child-waist" name="child-waist" value="<?php echo get_post_meta( $child_id, '_waist', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_waist', true ) ?>"></output>
                                <input type="hidden" id="real-waist" name="real-waist" class="real-measure" value="<?php echo get_post_meta( $child_id, '_waist', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="child-arm" class="col-2 col-form-label"><?php _e( 'Arm Length', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider col-9">
                                <input type="range" class="aw-measure custom-range" min="15.0" max="50.0" step="0.5" id="child-arm" name="child-arm" value="<?php echo get_post_meta( $child_id, '_arm', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_arm', true ) ?>"></output>
                                <input type="hidden" id="real-arm" name="real-arm" class="real-measure" value="<?php echo get_post_meta( $child_id, '_arm', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="child-leg" class="col-2 col-form-label"><?php _e( 'Inside Leg', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider col-9">
                                <input type="range" class="aw-measure custom-range" min="15.0" max="50.0" step="0.5" id="child-leg" name="child-leg" value="<?php echo get_post_meta( $child_id, '_leg', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_leg', true ) ?>"></output>
                                <input type="hidden" id="real-leg" name="real-leg" class="real-measure" value="<?php echo get_post_meta( $child_id, '_leg', true ) ?>">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="child-shoe" class="col-2 col-form-label">Shoe Size</label>
                            <div class="range-slider col-9">
                                <input type="range" class="aw-measure custom-range form-control" min="1.0" max="15.0" step="0.5" id="child-shoe" name="child-shoe" value="<?php echo get_post_meta( $child_id, '_shoe', true ) ?>">
                                <output name="" class="aw-measure-display"><?php echo get_post_meta( $child_id, '_shoe', true ) ?></output>
                                <input type="hidden" id="real-shoe" class="real-measure" name="real-shoe" value="<?php echo get_post_meta( $child_id, '_shoe', true ) ?>">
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

        <input type="hidden" name="aw-action-update" value="update-child">
        <input type="hidden" name="aw-child" value="<?php echo $child_id ?>">
        <?php wp_nonce_field( '_aw_update_child' ) ?>
        <div class="text-center">
            <button type="submit" class="btn btn-primary" id="update-child">Update</button>
        </div>
    </form>
</div>
<?php do_action( 'aw_after_child_update_form' ); ?>
<?php endif ?>
