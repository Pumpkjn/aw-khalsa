<?php
    global $aw_Woocommecer_extend;
//    $boy_link = get_term_link( 1323 , 'product_cat' );
//    $girl_link = get_term_link( 1343 , 'product_cat' );

    $boy_link = 'https://khalsaschoolwear.co.uk/product-category/boys/';
    $girl_link = 'https://khalsaschoolwear.co.uk/product-category/girls/';

?>
<div class="container-fluid">
    <div class="desktop-menu">
        <div class="row">
            <div class="col-md-11">
                <div class="row mb-5">
                    <div class="col-md-4">

                        <a href="<?php echo esc_url( get_post_type_archive_link( 'aw-school' ) ) ?>">
                            <div class="shopMenu-container">
                                <div class="shopMenu-content">
                                    <h5>FIND<br> YOUR SCHOOL</h5>
                                </div>
                                <div class="shopFigures shopLink1 fadeIn">
                                </div>
                            </div>
                        </a>

                    </div>
                    <div class="col-md-4">

                        <a href="<?php echo esc_url( $boy_link ) ?>">
                            <div class="shopMenu-container">
                                <div class="shopMenu-content">
                                    <h5>SHOP BOYS<br> PLAIN UNIFORM</h5>
                                </div>
                                <div class="shopFigures shopLink2 fadeIn">

                                </div>
                            </div>
                        </a>

                    </div>
                    <div class="col-md-4">

                        <a href="<?php echo esc_url( $girl_link ) ?>">
                            <div class="shopMenu-container">
                                <div class="shopMenu-content">
                                    <h5>SHOP GIRLS<br> PLAIN UNIFORM</h5>
                                </div>
                                <div class="shopFigures shopLink3 fadeIn">

                                </div>
                            </div>
                        </a>

                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-11">
                <div class="row">
                    <div class="col-md-3">
                        <ul class="shopItems">
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/sale/"><strong style="color:red">Sale</strong></a></li>
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/socks-and-tights/">Socks and Tights</a></li>
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/trousers/">Trousers</a></li>
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/girl-skirts/">Skirts</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <ul class="shopItems">

                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/footwear/">Footwear</a></li>
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/sportswear/">Sportswear</a></li>
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/bags/">Bags</a></li>
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/accessories/">Accessories</a></li>

                        </ul>
                    </div>
                    <div class="col-md-3">
                        <ul class="shopItems">

                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/outerwear/">Outerwear</a></li>
                            <!-- <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/stationery/">Stationery</a></li> -->
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/swimwear/">Swimwear</a></li>
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/seasonal-must-haves/">Seasonal must haves</a></li>
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/water-bottles/">Water Bottles</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <ul class="shopItems">
                            
                            <li class="fadeIn"><a href="<?php echo site_url(); ?>/product/iron-on-name-tags/">Name Tags</a></li>
                            <!-- <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/covid-19-essentials/">Covid-19 Essentials</a></li> -->
                            <!-- <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/something-for-the-grownups/">Something for the grownups</a></li> -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-menu  mobile-menu-shop">
        <div class="row">
            <div class="col-12">
                <h5>Shop</h5>
            </div>
        </div>
        <div class="row">
            <div class="col-7">

                <a href="<?php echo esc_url( get_post_type_archive_link( 'aw-school' ) ) ?>">
                    <div class="shopFigures shopLink1 fadeIn">
                        <h5>FIND<br> YOUR SCHOOL</h5>
                    </div>
                </a>


                <a href="<?php echo esc_url( $boy_link ) ?>">
                    <div class="shopFigures shopLink2 fadeIn">
                        <h5>SHOP<br>BOYS PLAIN UNIFORM</h5>
                    </div>
                </a>


                <a href="<?php echo esc_url( $girl_link ) ?>">
                    <div class="shopFigures shopLink3 fadeIn">
                        <h5>SHOP<br>GIRLS PLAIN UNIFORM</h5>
                    </div>
                </a>
            </div>
            <div class="col-5" style="padding-left: 5px">
                <ul class="shopItems">
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/sale/"><strong style="color:red">Sale</strong></a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/socks-and-tights/">Socks and Tights</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/trousers/">Trousers</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/girl-skirts/">Skirts</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/footwear/">Footwear</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/sportswear/">Sportswear</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/bags/">Bags</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/accessories/">Accessories</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/outerwear/">Outerwear</a></li>
                    <!-- <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/stationery/">Stationery</a></li> -->
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/swimwear/">Swimwear</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/seasonal-must-haves/">Seasonal must haves</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/water-bottles/">Water Bottles</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product/iron-on-name-tags/">Name Tags</a></li>
                    <!-- <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/covid-19-essentials/">Covid-19 Essentials</a></li>
                    <li class="fadeIn"><a href="<?php echo site_url(); ?>/product-category/something-for-the-grownups/">Something for the grownups</a></li> -->

                </ul>
            </div>
        </div>
    </div>
</div>
