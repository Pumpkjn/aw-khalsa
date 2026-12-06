<?php

get_header();
?>
<div id="content" class="container-fluid page-template-404">

    <div id="content-inner">
        <div class="inner" style="margin-top: 40px">
            <!-- CONTENT WRAPPER -->


            <div class="sub-header">
                <h2 class="sub-header-title">
                    404 </h2>
            </div>
            <div>
                <div class="errorMessage">
                    <p>Apologies, but no results were found. Perhaps searching will help find a related post.</p>

                    <form action="https://test.khalsaschoolwear.co.uk/" id="searchform" method="get">
                        <div>
                            <input type="search" id="s" name="s" data-swplive="true" value="" placeholder="Start typing what you’re looking for">
                            <input type="submit" id="searchsubmit" value="Search">
                        </div>
                    </form>
                </div>
            </div>
            <!-- PAGINATION -->
            <div class="box box-common">
            </div>
            <!-- END OF PAGINATION -->


            <!-- SIDEBARS -->
            <!-- END OF SIDEBARS -->
            <div class="clear"></div>

        </div>
        <!-- END OF CONTENT WRAPPER -->
    </div>
    <style>
        .sub-header {
            border: none !important;
        }

        .sub-header-title {
            font-size: 80px !important;
        }

        .errorMessage {
            padding: 5px;
            margin: 0;
            clear: both;
            text-align: center;
            color: #999999;
        }

        .errorMessage input#s {
            width: 80%;
            text-align: center;
            font-size: 19px;
            padding: 20px 10px;
            margin-bottom: 50px;
            border: 1px solid #e5e5e5;
        }

    </style>
</div>

<?php
get_footer();
?>
