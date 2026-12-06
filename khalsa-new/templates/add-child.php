<?php global $aw_school,$aw_children; ?>
<?php do_action( 'dwqa_before_child_submit_form' ); ?>
<div class="container-fluid">
    <form name="aw-child-submit-form" id="aw-child-submit-form" class="child-info-form" method="post" enctype="multipart/form-data">
        <div class="childInfo">
            <!-- <div style="margin-bottom: 10px">
                <a class="family-action" href="<?php echo get_permalink( get_option('woocommerce_myaccount_page_id') ) . "add-child" ?>"> <?php _e( 'Add Child', AW_TEXTDOMAIN ) ?> </a>
            </div> -->
            <div class="row">
                <div class="col-md-6 col-sm-12">

                    <div class="form-group">
                        <input type="text" name="child-name" class="form-control" placeholder="<?php _e( 'Name/Surname', AW_TEXTDOMAIN ) ?>" required>
                    </div>


                    <div class="form-group form-select">
                        <select class="form-control" id="child-school" name="child-school">
                            <option selected disabled>School</option>
                            <?php $schools = $aw_school->schools; ?>
                            <?php if ( $schools ) : ?>
                            <?php foreach ( $schools as $school ): ?>
                            <option value="<?php echo $school->ID ?>"><?php echo $school->post_title ?></option>
                            <?php endforeach ?>
                            <?php endif; ?>
                        </select>
                    </div>


                    <!--
                    <div class="form-group">
                        <input type="text" name="child-lastname" class="form-control" placeholder="<?php _e( 'Last Name', AW_TEXTDOMAIN ) ?>" required>
                    </div>
-->
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group form-select">
                        <select class="form-control" id="child-gender" name="child-gender">
                            <option selected disabled>Gender</option>
                            <option value="boy"><?php _e( 'Boy', AW_TEXTDOMAIN ) ?></option>
                            <option value="girl"><?php _e( 'Girl', AW_TEXTDOMAIN ) ?></option>
                        </select>
                    </div>

                    <!-- 	<div class="form-group">
		<label for="chile-year"><?php _e( 'Year Group', AW_TEXTDOMAIN ) ?></label>
		<select class="form-control" id="child-year" name="child-year">
			<?php $year = $aw_year->years; ?>
			<?php if ( $years ) : ?>
					<?php foreach ( $years as $year ): ?>
						<option value="<?php echo $year->id ?>"><?php echo $year->post_title ?></option>
					<?php endforeach ?>
			<?php endif; ?>
		</select>
	</div> -->



                    <div class="form-group">
                        <input type="date" name="child-dob" class="form-control" placeholder="Date of Birth">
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
                        <label class="btn btn-default btn-off btn-xs cm-button active">
                            <input type="radio" value="cm" class="switch-measure"><?php _e( 'cm', AW_TEXTDOMAIN ) ?>
                        </label>
                        <label class="btn btn-default btn-on btn-xs inch-button">
                            <input type="radio" value="inches" class="switch-measure"><?php _e( 'inches', AW_TEXTDOMAIN ) ?>
                        </label>
                        <input type="hidden" id="measure-type" class="measure-type" name="measureType" value="cm">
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
                <div class="col-md-6 col-sm-12">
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
                <div class="col-md-6 col-sm-12">
                    <div id="child-figure-container">
                        <canvas id="child-figure"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" name="aw-action" value="add-child">
        <?php wp_nonce_field( '_aw_add_new_child' ) ?>
        <div class="text-center">
            <button type="submit" class="btn btn-primary" id="add-child">Add</button>
        </div>
    </form>
</div>
<?php do_action( 'dwqa_after_child_submit_form' ); ?>
