<?php global $aw_school,$aw_children; ?>
<?php $child_id = isset( $_GET['id'] ) ? $_GET['id'] : null; ?>
<?php if ( $child_id ): ?>
<?php do_action( 'dwqa_before_child_update_form' ); ?>
<div class="container-fluid">
    <form name="aw-child-update-form" id="aw-child-update-form" class="child-info-form" method="post" enctype="multipart/form-data">
        <div class="childInfo">
            <label> Info </label>
            <div class="row">
                <div class="col-6 col-md 6">

                    <div class="form-group">
                        <label for="chile-name">Name</label>
                        <input type="text" name="child-name" class="form-control" placeholder="Name" value="<?php echo get_the_title( $child_id ) ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="chile-school">School</label>
                        <select class="form-control" id="child-school" name="child-school">
                            <?php $schools = $aw_school->schools; ?>
                            <?php if ( $schools ) : ?>
                            <?php foreach ( $schools as $school ): ?>
                            <option <?php selected( get_post_meta( $child_id, '_school', true ) , $school->ID  ) ?> value="<?php echo $school->ID ?>"><?php echo $school->post_title ?></option>
                            <?php endforeach ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="col-6 col-md 6">
                    <div class="form-group">
                        <label for="chile-gender">Gender</label>
                        <select class="form-control" id="child-gender" name="child-gender">
                            <option <?php selected( get_post_meta( $child_id, '_gender', true ) , 'boy'  ) ?> value="boy"><?php _e( 'Boy', AW_TEXTDOMAIN ) ?></option>
                            <option <?php selected( get_post_meta( $child_id, '_gender', true ) , 'girl'  ) ?> value="girl"><?php _e( 'Girl', AW_TEXTDOMAIN ) ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="child-dob">Date of Birth: </label>
                        <input type="date" name="child-dob" class="form-control" placeholder="dd/mm/yyyy" value="<?php echo get_post_meta( $child_id, '_dob', true ) ?>">
                    </div>
                </div>
            </div>
        </div>

        <label> <?php _e( 'Measurement', AW_TEXTDOMAIN ) ?> </label>

        <div class="btn-group" data-toggle="buttons">
            <?php 
				$measureType = get_post_meta( $child_id, '_measureType', true );
			?>
            <label class="btn btn-default btn-off btn-xs <?php if( $measureType == 'cm' ) { echo 'active'; } else { echo ''; } ?>">
                <input type="radio" value="cm" class="switch-measure"><?php _e( 'cm', AW_TEXTDOMAIN ) ?>
            </label>
            <label class="btn btn-default btn-on btn-xs <?php if( $measureType == 'inches' ) { echo 'active'; } else { echo ''; } ?>">
                <input type="radio" value="inches" class="switch-measure"><?php _e( 'inches', AW_TEXTDOMAIN ) ?>
            </label>
            <input type="hidden" id="measure-type" class="measure-type" name="measureType" value="<?php echo $measureType ?>">
        </div>



        <div class="childMeasurement">
            <div class="row">
                <div class="col-6 col-md-6">
                    <div class="form">

                        <div class="form-group">
                            <label for="child-height" class=""><?php _e( 'Height', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider">
                                <input type="range" class="aw-measure custom-range" min="44.5" max="69.0" step="0.5" step="0.5" id="child-height" name="child-height" value="<?php echo get_post_meta( $child_id, '_height', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_height', true ) ?>"></output>
                                <input type="hidden" id="real-height" name="real-height" class="real-measure" value="<?php echo get_post_meta( $child_id, '_height', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="child-neck"><?php _e( 'Neck', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider">
                                <input type="range" class="aw-measure custom-range" min="4" max="17.5" step="0.5" id="child-neck" name="child-neck" value="<?php echo get_post_meta( $child_id, '_neck', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_neck', true ) ?>"></output>
                                <input type="hidden" id="real-neck" name="real-neck" class="real-measure" value="<?php echo get_post_meta( $child_id, '_neck', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="child-chest"><?php _e( 'Chest', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider">
                                <input type="range" class="aw-measure custom-range" min="20.0" max="80.0" step="0.5" id="child-chest" name="child-chest" value="<?php echo get_post_meta( $child_id, '_chest', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_chest', true ) ?>"></output>
                                <input type="hidden" id="real-chest" name="real-chest" class="real-measure" value="<?php echo get_post_meta( $child_id, '_chest', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="child-waist"><?php _e( 'Waist', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider">
                                <input type="range" class="aw-measure custom-range" min="15.0" max="70.0" step="0.5" id="child-waist" name="child-waist" value="<?php echo get_post_meta( $child_id, '_waist', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_waist', true ) ?>"></output>
                                <input type="hidden" id="real-waist" name="real-waist" class="real-measure" value="<?php echo get_post_meta( $child_id, '_waist', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="child-arm"><?php _e( 'Arm Length', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider">
                                <input type="range" class="aw-measure custom-range" min="15.0" max="50.0" step="0.5" id="child-arm" name="child-arm" value="<?php echo get_post_meta( $child_id, '_arm', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_arm', true ) ?>"></output>
                                <input type="hidden" id="real-arm" name="real-arm" class="real-measure" value="<?php echo get_post_meta( $child_id, '_arm', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="child-leg"><?php _e( 'Inside Leg', AW_TEXTDOMAIN ) ?><span class="measurement"><?php _e( '(cm)', AW_TEXTDOMAIN ) ?></span></label>
                            <div class="range-slider">
                                <input type="range" class="aw-measure custom-range" min="15.0" max="50.0" step="0.5" id="child-leg" name="child-leg" value="<?php echo get_post_meta( $child_id, '_leg', true ) ?>">
                                <output name="" class="aw-measure-display" value="<?php echo get_post_meta( $child_id, '_leg', true ) ?>"></output>
                                <input type="hidden" id="real-leg" name="real-leg" class="real-measure" value="<?php echo get_post_meta( $child_id, '_leg', true ) ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="child-shoe">Shoe Size</label>
                            <select class="form-control" id="child-shoe" name="child-shoe">
                                <?php $size = $aw_children->shoes_size(); ?>
                                <?php foreach ( $size as $key => $value ) : ?>
                                <option <?php selected( get_post_meta( $child_id, '_shoe', true ) , $key  ) ?> value="<?php echo $key ?>"><?php echo $value ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="col-6 col-md-6">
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
