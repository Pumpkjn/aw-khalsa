(function ($) {



    $('.product-owl-carousel').owlCarousel({
        loop: true,
        margin: 10,
        dots: false,
        responsiveClass: true,
        navText: ["<i class='fa fa-play'></i>", "<i class='fa fa-play'></i>"],
        responsive: {
            0: {
                items: 2,
                nav: true,
                center: true,
            },
            320: {
                items: 2,
                nav: true,
                center: true,
            },
            767: {
                items: 3,
                nav: true
            },
            1200: {
                items: 4,
                nav: true,
                loop: false
            }
        }
    })

    $('.aw-owl-carousel').owlCarousel({
        loop: true,
        margin: 10,
        dots: false,
        responsiveClass: true,
        navText: ["<i class='fa fa-play'></i>", "<i class='fa fa-play'></i>"],
        responsive: {
            0: {
                items: 2,
                nav: true,
                center: true,
            },
            320: {
                items: 2,
                nav: true,
                center: true,
            },
            767: {
                items: 3,
                nav: true
            },
            1200: {
                items: 4,
                nav: true,
                loop: false
            }
        }
    })

})(jQuery);

(function ($) {
    // get url
    var getUrlParameter = function getUrlParameter(sParam) {
        var sPageURL = window.location.search.substring(1),
            sURLVariables = sPageURL.split('&'),
            sParameterName,
            i;

        for (i = 0; i < sURLVariables.length; i++) {
            sParameterName = sURLVariables[i].split('=');

            if (sParameterName[0] === sParam) {
                return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
            }
        }
    };


    // isotope grid
    var $grid = $('#school-list').isotope({
        itemSelector: '.portfolio-unit',
    });

    // prefilter
    $(document).ready(function () {
        var glossary = getUrlParameter('glossary');
        if (typeof glossary !== 'undefined' && glossary != 'All') {
            if (glossary != '') {
                $('#school-list').isotope({
                    filter: '.' + glossary
                });

                var tab = $('.glossary.' + glossary);
                tab.removeClass('closed');
            }
        } else {
            $('#school-list').isotope({
                // filter: '.A'
            });
        }
    });

    // isotope click
    $(document).on('click', '.school-glossary .button-group a', function (e) {
        var t = $(this);
        var glossary = t.data('glossary');
        var tab = $('.glossary.' + glossary);
        tab.removeClass('closed');
        // var current_url = window.location.href;
        if (typeof glossary !== 'undefined') {

            window.history.pushState("", "", '?glossary=' + glossary);
        } else {
            window.history.pushState("", "", '?glossary=');
        }
    })

    // school search filter
    $(document).on('keyup', '#glossary-school-search', function (e) {
        var t = $(this);
        var key = t.val();
        var elements = t.parent().find('.school-unit');
        var holders = $('#school-list').find('.portfolio-unit');
        var hasResult = [];
        if (key != '') {
            $.each(elements, function (i, elem) {
                var title = $(elem).data('title');
                var check = (new RegExp(key, 'i')).test(title);
                if (check == false) {
                    $(elem).css('display', 'none');
                } else {
                    $(elem).css('display', 'inline-block');
                    hasResult.push($(elem).parent().parent());
                }
            })

            $.each(holders, function (i, holder) {
                $(holder).addClass('closed');
            })
            $.each(hasResult, function (i, result) {
                $(result).removeClass('closed');
            })


        } else {
            $.each(elements, function (i, elem) {
                $(elem).css('display', 'inline-block');
            })

            var glossary = getUrlParameter('glossary');
            if (typeof glossary == 'undefined' || glossary == 'All') {
                $.each(holders, function (i, holder) {
                    $(holder).addClass('closed');
                })
            } else {
                var tab = $('.glossary.' + glossary);
                tab.removeClass('closed');
            }

        }


        $grid.isotope();
    })

    // open and close school tab
    $(document).on('click', '.glossary-flag', function (e) {
        var t = $(this);
        t.parent().toggleClass('closed ');
        $grid.isotope();
    })

    // Freresh
    $(document).on('click', '.isotop-refresh', function (e) {
        e.preventDefault();
        $('#school-list').isotope({
            filter: '*'
        });
        window.history.pushState("", "", '?glossary=');
    })

    // isotope on school page
    var $schoolProductGrid = $('#school-product-grid');
    $(document).on('click', '.aw_shop_filter_widget .school-prod-filter', function (e) {
        e.preventDefault();
        var t = $(this);
        var filterValue = t.data('filter');
        $schoolProductGrid.isotope({
            filter: filterValue
        });
    })


    /* shop page script */
    var shopProductGrid = $('.khalsa-shop-grid');
    var ajaxLoading = false;
    $(document).on('click', '.cat-filter .filter-option', function (e) {
        e.preventDefault();
        if (!ajaxLoading) {
            ajaxLoading = true;
            var t = $(this);
            var category = t.data('category');
            $.ajax({
                url: awMoot.ajax_url,
                type: 'POST',
                data: {
                    action: 'aw-import-get-product-by-category',
                    category: category,
                },
                success: function (response) {
                    $('.khalsa-shop-grid .product-grid').html('');
                    $('.khalsa-shop-grid .product-grid').html(response);
                    // display the box

                    $products = $('.product-grid').find('.prod_hold');
                    if ($products.length > 0) {
                        $.each($products, function (i, e) {
                            $(e).css('opacity', '1');
                        })
                    }
                },
                complete: function (xhr, textStatus) {
                    if (textStatus == 'error') {
                        alert("Unable to Import, please try again.");
                    }
                    ajaxLoading = false;
                }
            });
        }
    })

    //=====================================
    /* School shop Scripts */
    var schoolProductGrid = $('.school-product-grid');
    var $grid1 = $('#product-grid1');
    var $grid2 = $('#product-grid2');
    var products = $('.prod_hold.product');
    // gender check box behaviour
    var boyFilter = $('#boy-filter');
    var girlFilter = $('#girl-filter');

    var initProducts = [];
    if (products) {
        $.each(products, function (i, e) {
            initProducts.push(e.outerHTML);
        })
    }


    // 4 products on grid 1 and the rest on grid 2.
    /* Grid at First Load */
    $(document).ready(function () {
        var gender = getUrlParameter('gender');
        var cat = getUrlParameter('cat');
        if (typeof (gender) !== 'undefined' && typeof (cat) !== 'undefined') {
            var boyCat = boyFilter.val();
            var girlCat = girlFilter.val();
            var catFilter = cat.split(',').join('.cat-');
            if (gender == 'both') {
                var _filters = '.' + boyCat + '.' + girlCat + '.cat-' + catFilter;
            } else {
                if (gender == 'boy') {
                    var _filters = '.' + boyCat + '.cat-' + catFilter;
                } else if (gender == 'girl') {
                    var _filters = '.' + girlCat + '.cat-' + catFilter;
                }
            }
        } else if (typeof (gender) !== 'undefined') {
            // have gender
            var boyCat = boyFilter.val();
            var girlCat = girlFilter.val();
            if (gender == 'both') {
                var _filters = '.' + boyCat + '.' + girlCat;
            } else {
                if (gender == 'boy') {
                    var _filters = '.' + boyCat;
                } else if (gender == 'girl') {
                    var _filters = '.' + girlCat;
                }
            }
        } else if (typeof (cat) !== 'undefined') {
            // have cat
            var catFilter = cat.split(',').join('.cat-');
            var _filters = '.cat-' + catFilter;
        } else {
            var _filters = '';
        }

        var avilableProducts = [];
        if (_filters != '') {
            $.each(products, function (i, e) {
                if ($(e).is(_filters)) {
                    avilableProducts.push(e.outerHTML);
                }
            })

            $grid1.html('');
            $grid2.html('');
            if (avilableProducts.length > 0) {
                if (avilableProducts.length < 4) {
                    for (var i = 0; i < avilableProducts.length; i++) {
                        $grid1.append(avilableProducts[i]);
                    }
                } else {
                    for (var i = 0; i < avilableProducts.length; i++) {
                        if (i < 4) {
                            $grid1.append(avilableProducts[i]);
                        } else {
                            $grid2.append(avilableProducts[i]);
                        }
                    }
                }
            }
        }
    });

    var shopLoading = false;

    /* Grid when filter change */
    $(document).on('change', '#school-filter .filter-check', function (e) {
        e.preventDefault();
        if (!shopLoading) {
            shopLoading = true;
            $('#school-filter').addClass('disable');
            $grid1.parent().parent().addClass('loading');
            $grid2.parent().parent().addClass('loading');

            // push link url
            var schoolLink = $('#school-filter').data('schoolLink');
            var schoolID = $('#school-filter').data('schoolid');

            var t = $(this);



            if (boyFilter.is(':checked') && girlFilter.is(':checked')) {
                var gender = boyFilter.val() + '.' + girlFilter.val()
                var genderText = 'both';
            } else if (boyFilter.is(':checked')) {
                var gender = boyFilter.val();
                var genderText = 'boy';
            } else if (girlFilter.is(':checked')) {
                var gender = girlFilter.val();
                var genderText = 'girl';
            } else {
                var gender = '';
                var genderText = 'none';
            }
            // ===========================

            // category checkbox behaviour
            var catfilters = $('.cat-filter').find('.cat-check');
            var catNum = catfilters.length;

            if (t.hasClass('cat-check')) {
                var j = 0;
                $.each(catfilters, function (i, e) {
                    if ($(e).is(':checked')) {
                        j++;
                    }
                })
            }
            // flag if there is a cat check selected
            var catArray = [];
            var catTextArray = [];

            $.each(catfilters, function (i, e) {
                if ($(e).is(':checked')) {
                    var catVal = $(e).val();
                    catArray.push(catVal);
                    catTextArray.push(catVal.substr(4));
                }
            })


            if (catArray.length > 0) {
                cat = catArray.join('.');
                catText = catTextArray.join(',');
            } else {
                cat = '';
                catText = 'none';
            }

            var avilableProducts = [];
            if (cat != '' && gender != '') {
                var _filters = '.' + gender + '.' + cat;
            } else if (cat != '') {
                var _filters = '.' + cat;
            } else if (gender != '') {
                var _filters = '.' + gender;
            } else {
                var _filters = '';
            }

            if (_filters != '') {
                $.each(products, function (i, e) {
                    if ($(e).is(_filters)) {
                        avilableProducts.push(e.outerHTML);
                    }
                })
            } else {
                avilableProducts = initProducts;
            }
            // Clear result first

            $grid1.html('');
            $grid2.html('');
            if (avilableProducts.length > 0) {
                if (avilableProducts.length < 4) {
                    for (var i = 0; i < avilableProducts.length; i++) {
                        $grid1.append(avilableProducts[i]);
                    }
                } else {
                    for (var i = 0; i < avilableProducts.length; i++) {
                        if (i < 4) {
                            $grid1.append(avilableProducts[i]);
                        } else {
                            $grid2.append(avilableProducts[i]);
                        }
                    }
                }
            }

            if (genderText == 'none' && catText == 'none') {
                window.history.pushState("", "", '?');
            } else if (genderText == 'none') {
                window.history.pushState("", "", '?cat=' + catText + '');
            } else if (catText == 'none') {
                window.history.pushState("", "", '?gender=' + genderText);
            } else {
                window.history.pushState("", "", '?gender=' + genderText + '&cat=' + catText + '');
            }

            shopLoading = false;
            setTimeout(function () {
                $grid1.parent().parent().removeClass('loading');
                $grid2.parent().parent().removeClass('loading');
            }, 1000);

            $('#school-filter').removeClass('disable');


            // console.log( _filters );
            // console.log( avilableProducts );




            // $.ajax({
            //     url: awMoot.ajax_url,
            //     type: 'POST',
            //     data: {
            //         action: 'aw-get-product-for-school',
            //         schoolID: schoolID,
            // 		gender : gender,			        
            //         cat: cat,
            //     },
            //     success: function (response) {
            // window.history.pushState("", "", '?gender='+gender+'&cat='+cat+'');
            //     	schoolProductGrid.html('');
            //     	schoolProductGrid.html(response);

            //     	$products = $('.product-grid').find('.prod_hold');
            // 		if ($products.length > 0) {
            // 			$.each($products, function (i, e) {
            // 				$(e).css('opacity', '1');
            // 			})
            // 		}

            //     },
            //     complete: function (xhr, textStatus) {
            //         if (textStatus == 'error') {
            //             alert("Unable to Import, please try again.");
            //         }
            //         $('#school-filter').removeClass('disable');
            // 		ajaxshopLoading = false;
            //     }
            // });



        }
    })

    $(document).on('click', '.gender .clear-filter', function (e) {
        $('.gender input').prop('checked', false);
        $('.cat-filter input').prop('checked', false);
        var avilableProducts = initProducts;
        $grid1.html('');
        $grid2.html('');
        if (avilableProducts.length > 0) {
            if (avilableProducts.length < 4) {
                for (var i = 0; i < avilableProducts.length; i++) {
                    $grid1.append(avilableProducts[i]);
                }
            } else {
                for (var i = 0; i < avilableProducts.length; i++) {
                    if (i < 4) {
                        $grid1.append(avilableProducts[i]);
                    } else {
                        $grid2.append(avilableProducts[i]);
                    }
                }
            }
        }
        window.history.pushState("", "", location.pathname);
    })

    /*===========================================================*/
    /* Archive Product Filter */
    var archivefiltersHolder = $('#cat-filter');
    var archivefilters = $('#cat-filter').find('.cat-filter-check');
    var catNum = archivefilters.length;
    var productGrid = $('#prod-grid')
    // Prepare Products based on query parameter
    var ajaxFiltering = false;
    $(document).on('click', '#cat-filter .cat-filter-check', function (e) {
        // flag if there is a cat check selected
        var curCat = $('#shop-current-cat').val();
        var catArray = [];
        var catTextArray = [];

        $.each(archivefilters, function (i, e) {
            if ($(e).is(':checked')) {
                var catVal = $(e).val();
                catArray.push(catVal);
            }
        })

        if (ajaxFiltering == false) {
            ajaxFiltering = true;
            archivefiltersHolder.addClass('disabled');
            productGrid.css('opacity', '0');
            $.ajax({
                url: awMoot.ajax_url,
                type: 'POST',
                data: {
                    action: 'aw-get-products-by-filter',
                    cat: catArray,
                    currentcat: curCat,
                },
                success: function (response) {

                    if (catArray.length > 0) {
                        catText = catArray.join(',');
                        window.history.pushState("", "", "?color=" + catText);
                    } else {
                        window.history.pushState("", "", location.pathname);
                    }
                    productGrid.html(response);

                },
                complete: function (xhr, textStatus) {

                    if (textStatus == 'error') {
                        alert("No Products, please try again.");
                    }
                    archivefiltersHolder.removeClass('disabled');
                    productGrid.css('opacity', '1');
                    ajaxFiltering = false;

                }
            });
        }
    })

    var ajaxProd = false
    $(document).on('click', '.load-more .aw-load-more', function (e) {
        var t = $(this);
        var page = t.data('page');
        var cat = t.data('cat');
        var color = t.data('color');
        if (!color) {
            color = '';
        }
        if (ajaxProd == false) {
            ajaxProd = true;
            productGrid.addClass('loader-bg');
            $.ajax({
                url: awMoot.ajax_url,
                type: 'POST',
                data: {
                    action: 'aw-load-more-product',
                    page: page,
                    cat: cat,
                    color: color,
                },
                success: function (response) {
                    t.parent().remove();

                    productGrid.append(response);
                    productGrid.removeClass('loader-bg');
                },
                complete: function (xhr, textStatus) {
                    if (textStatus == 'error') {
                        alert("No Products, please try again.");
                    }
                    // $('#school-filter').removeClass('disable');
                    ajaxProd = false;
                }
            });
        }
    });

    $(document).on('click', '#cat-filter .clear-filter', function (e) {
        var curCat = $('#shop-current-cat').val();
        var catArray = [];
        var catTextArray = [];

        $.each(archivefilters, function (i, e) {
            var catVal = $(e).val();
            catArray.push(catVal);
            if ($(e).is(':checked')) {
                $(e).prop('checked', false);
            }
        })


        if (ajaxFiltering == false) {
            ajaxFiltering = true;
            archivefiltersHolder.addClass('disabled');
            productGrid.css('opacity', '0');
            $.ajax({
                url: awMoot.ajax_url,
                type: 'POST',
                data: {
                    action: 'aw-get-products-by-filter',
                    currentcat: curCat,
                },
                success: function (response) {
                    window.history.pushState("", "", location.pathname);
                    productGrid.html(response);
                },
                complete: function (xhr, textStatus) {

                    if (textStatus == 'error') {
                        alert("No Products, please try again.");
                    }
                    archivefiltersHolder.removeClass('disabled');
                    productGrid.css('opacity', '1');
                    ajaxFiltering = false;

                }
            });
        }
    });







})(jQuery);
