(function ($) {

    var cSchool = $('#schools');
    if (cSchool) {
        cSchool.chosen({
            width: "100%"
        });
    }

    // TEMP - open size guide for styling //
    $(document).ready(() => {
        //toggleRevealMenu($('#size-guide-menu'))
    })

    /*** Breakpoint utility */
    let breakpoints = {
        sm: 576,
        md: 780,
        lg: 992,
        xl: 1200,
    }
    let screens = {
        mobile: breakpoints.sm,
        desktop: breakpoints.lg
    }

    function screenIsOver(breakpoint) {
        return window.innerWidth >= breakpoint;
    }

    function screenIsUnder(breakpoint) {
        return window.innerWidth < breakpoint;
    }


    /*------PERFECT SCROLL-------*/
    /* Not on Moblie */
    if (awMoot.not_mobile) {

        function scrollingElement() {
            return document.scrollingElement || document.documentElement;
        }

        function resetNiceScroll() {
            if (awMoot.not_mobile) {
                $(scrollingElement()).getNiceScroll().resize();
            }
        }
        var niceScrollSettings = {
            zindex: 998,
            cursorcolor: 'var(--color-theme)',
            cursorwidth: '10px',
            cursorborderradius: '1px',
            cursorborder: 'none',
            overflowy: 'false',
            horizrailenabled: false,
            autohidemode: false,
        }
        let scrollPos = 0

        function enableNiceScroll() {
            $(scrollingElement()).niceScroll({
                zindex: 998,
                cursorcolor: 'var(--color-theme)',
                cursorwidth: '10px',
                cursorborderradius: '1px',
                cursorborder: 'none',
                overflowy: 'false',
                horizrailenabled: false,
                autohidemode: false,
                // ...niceScrollSettings
            });
            $(scrollingElement()).add('body').removeClass('disableScroll')
            document.documentElement.scrollTop = scrollPos
        }

        function disableNiceScroll() {
            scrollPos = document.documentElement.scrollTop
            $(scrollingElement()).add('body').addClass('disableScroll')
            document.body.scrollTop = scrollPos
            $(scrollingElement()).getNiceScroll().hide();
        }
        $(document).ready(() => {
            enableNiceScroll()
            $('#khalsa_menu_mobile .content-panel').niceScroll({
                zindex: 998,
                cursorcolor: 'var(--color-theme)',
                cursorwidth: '10px',
                cursorborderradius: '1px',
                cursorborder: 'none',
                overflowy: 'false',
                horizrailenabled: false,
                // ...niceScrollSettings
            });
        })
    }
    /*------ CURSOR --------*/

    class cursor {
        // element
        // _updatePositionFunction
        // _attached = false
        // _timeout = setTimeout(() => {}, 0);

        constructor(selector) {
            this.element = $(selector)
        }
        attach() {
            if (!this._attached) {
                this._attached = true
                clearTimeout(this._timeout)
                this._updatePositionFunction = (e) => {
                    var xPos = e.clientX;
                    var yPos = e.clientY;
                    this.element.css({
                        'top': yPos,
                        'left': xPos
                    })
                }
                $(document).one('mousemove', () => {
                    this.element.removeClass('hide');
                })
                $(document).bind('mousemove', this._updatePositionFunction);
            }
        }
        detach() {
            if (this._attached) {
                this.element.addClass('hide')
                this._attached = false
                this._timeout = setTimeout(() => {
                    $(document).unbind('mousemove', this._updatePositionFunction);
                }, 500);
            }
        }
    }

    let scrollCursor = new cursor('#cursorScroll');
    var closeCursor = new cursor('#close-cursor');
    // Scroll Indicator Cursor
    (() => {
        "use strict";
        let progressPath = document.querySelector('.progress-wrap path');
        let pathLength = progressPath.getTotalLength();
        progressPath.style.transition = progressPath.style.WebkitTransition = 'none';
        progressPath.style.strokeDasharray = pathLength + ' ' + pathLength;
        progressPath.style.strokeDashoffset = pathLength;
        progressPath.getBoundingClientRect();
        progressPath.style.transition = progressPath.style.WebkitTransition = 'stroke-dashoffset 10ms linear';
        let updateProgress = function (event) {
            let scroll = $(window).scrollTop();
            let height = $(document).height() - $(window).height();
            let progress = pathLength - (scroll * pathLength / height);
            progressPath.style.strokeDashoffset = progress;
        }
        scrollCursor.attach()
        updateProgress();
        $(window).scroll(updateProgress);
    })();

    /*-- Close Overlay Cursor --*/
    $('.modal-overlay')
        .mouseenter(function () {
            if ($(this).hasClass('open')) {
                closeCursor.attach()
            }
        })
        .mouseleave(function () {
            closeCursor.detach()
        })


    /**  ---- REVEAL-MENU -------
   Each menu container must be nested in the "main_menu_holder" div
   and have the class "reveal-menu"
   and have a child element with class "reveal-menu-inner"
   <div class="main_menu_holder"> 
	 ...
	 <div class="reveal-menu">
	   <div class="reveal-menu-inner">
		...
	   </div>
	 </div>
   </div>
   */



    function checkRevealMenu() {
        if ($('.reveal-menu').hasClass('active')) {
            $('#aw-khalsa-back').css('display', 'none');
            $('#aw-khalsa-contact').css('display', 'none');
        } else {
            $('#aw-khalsa-back').css('display', 'block');
            $('#aw-khalsa-contact').css('display', 'block');
        }
    };

    // SET/UNSET Active Class and Height
    function toggleRevealMenu(e) {
        let thisMenu = $(e)
        let menuId = thisMenu.attr('id')
        let trigger = $(`.reveal-menu-trigger[data-target="${menuId}"]`)
        $(`.nav-menu-item.active`).removeClass('active')
        if (!thisMenu.hasClass('active')) {
            thisMenu.siblings('.active').removeClass('active').css({
                'height': '0px'
            })
            let innerMenu = thisMenu.find('.reveal-menu-inner')
            if (menuId == 'cart-menu') {
                var maxHeight = "calc(90vh - " + ($('#header').outerHeight(true) - $('.main_menu_holder').outerHeight(true)) + "px - var(--page-padding) * 2)";
            } else {
                var maxHeight = "calc(100vh - " + ($('#header').outerHeight(true) - $('.main_menu_holder').outerHeight(true)) + "px - var(--page-padding) * 2)";
            }

            innerMenu.css({
                'max-height': maxHeight,
                'overflow-x': 'hidden',
                'webkit-overflow-scrolling': 'touch'
            })

            let menuHeight = innerMenu.outerHeight(true)
            thisMenu.addClass('active');

            trigger.closest('.nav-menu-item').addClass('active');
            thisMenu.css({
                'height': menuHeight + 'px'
            })

            let windowH = document.documentElement.clientHeight;
            let realH = innerMenu.get(0).scrollHeight;
            if (realH > windowH) {
                innerMenu.css({
                    'overflow-y': 'scroll',
                })
            }

        } else {
            thisMenu.removeClass('active').css({
                'height': '0px'
            })
        }
        updateMenuHolderAndOverlay()
        if (awMoot.not_mobile) {
            checkRevealMenu();
        }
    }


    function updateMenuHolderAndOverlay() {
        if ($('.main_menu_holder').children().hasClass('active')) {
            $('.main_menu_holder').addClass('has-open-menu')
            $('.modal-overlay').addClass('open').fadeIn()
            scrollCursor.detach()
            if (awMoot.not_mobile) {
                disableNiceScroll()
            }

        } else {
            $('.main_menu_holder').removeClass('has-open-menu')
            $('.modal-overlay').removeClass('open').fadeOut()
            closeCursor.detach()
            scrollCursor.attach()
            if (awMoot.not_mobile) {
                enableNiceScroll()
            }

        }
    }

    function closeAllMenus() {
        $('.main_menu_holder>.reveal-menu.active').each((i, e) => toggleRevealMenu(e))
    }
    $(document).on('click', '.modal-overlay', function (e) {
        resetMenu();
        closeAllMenus();
    })

    /* 
	REVEAL-MENU TRIGGER
	Used to open and close header menus with class "reveal-menu".
	Use:
	Attach class "reveal-menu-trigger" to trigger
	Add [data-target] attribute with the target ID
	eg. <a href="#" class="reveal-menu-trigger" data-target="main-menu">
  */
    $(document).on('click', '.reveal-menu-trigger', function (e) {
        e.preventDefault();
        let trigger = $(this)
        let targetId = trigger.data('target');
        toggleRevealMenu($("#" + targetId));
    })


    function resetMenu() {
        $.each(menuPanels, function (i, e) {
            $(e).removeClass('active');
        })
        var targetMenu = $('#menu-default');
        $('#search-menu').css('height', 0);
        targetMenu.addClass('active');
        closeMenuContent()
    }

    // main menu toggle
    $(".khalsa-menu-toggle").on('click', function (event) {
        resetMenu();
    });

    /* Close size guide */
    $(document).on('click', 'a.guide-close', function (e) {
        toggleRevealMenu($("#size-guide-menu"));
    })


    // Help toggle

    $('#header .rigid-help-trigger a').on('click', function (event) {
        setTimeout(function () {
            $("body #customer-care.active input#s").focus();
        }, 500);
    });

    // search Toggle
    $('#header .rigid-search-trigger a').on('click', function (event) {
        setTimeout(function () {
            $("body #search-menu input[type='search']").focus();
        }, 500);
    });

    // Close filter menu 

    $(document).on('click', '#school-filter .close-filter', function (e) {
        closeAllMenus();
    })

    $(document).on('click', '#cat-filter .close-filter', function (e) {
        closeAllMenus();
    })

    // My Account and Cart

    $('#khalsa-account-link').on('click', function (e) {

    });
    /****** ON SCROLL - SHRINKING NAV BAR ********/
    (() => {
        const scrollMin = 50

        const scrollMax = screenIsOver(screens.mobile) ? 800 : 400;
        const logoSwitchScrollPosition = screenIsOver(screens.mobile) ? 500 : 200;
        const heightStart = $('.main_menu_holder').outerHeight()
        const heightEnd = 50
        let headerTransparent = false;
        let logoSwitched = false;


        if ($('body').hasClass('rigid_transparent_header')) {
            headerTransparent = true;
        } else {
            $("#header").addClass("rigid-sticksy")
        }

        $(window).on("scroll", function () {
            const scrollTop = $(this).scrollTop();
            if (headerTransparent) {
                scrollTop > 2 ? $("#header").addClass("rigid-sticksy") : $("#header").removeClass("rigid-sticksy");
            }
            if (scrollTop > logoSwitchScrollPosition && !logoSwitched) {
                $("#header").addClass("shrunk")
                $('#logo>a').css({
                    'overflow': 'hidden'
                })
                setTimeout(() => {
                    $('#logo>a').css({
                        // 'overflow': 'visible'
                    })
                }, 300);
                logoSwitched = true;
            } else if (scrollTop < logoSwitchScrollPosition && logoSwitched) {
                $("#header").removeClass("shrunk");
                logoSwitched = false;
                $('#logo>a').css({
                    'overflow': 'hidden'
                })
                setTimeout(() => {
                    $('#logo>a').css({
                        // 'overflow': 'visible'
                    })
                }, 300);
            }
            // defineMegaMenuSizing();
            resizeHeader($(this).scrollTop())

            // school Badge
            var schoolBadge = $('.school-badge');
            if (schoolBadge.length > 0) {
                var defaultTop = $('.school-badge').offset().top;
                resizeBadge(schoolBadge.get(0), $(this).scrollTop());
            }

            //  sticky School Badge
            if (awMoot.filter_scroll) {
                var stickySchoolBadege = $('#school-header');
                if (stickySchoolBadege.length > 0) {
                    stickySchoolBadge(stickySchoolBadege, $(this).scrollTop());
                }
            }

            //            var stickySchoolBadegeMobile = $('#school-header-mobile');
            //            if (stickySchoolBadege.length > 0) {
            //                stickySchoolBadge(stickySchoolBadegeMobile, $(this).scrollTop());
            //            }
            // Stick add to cart to bottom
            // var productAddToCart = $('#single-product-info');
            // if (productAddToCart.length > 0) {
            // 	stickyProductAddToCart(productAddToCart, $(this).scrollTop());
            // }

            $('.expand-animation').each(function () {
                if (isScrolledIntoView(this) === true) {
                    $(this).addClass('expanded');
                }
            });

            $('.khalsa-content').each(function () {
                if (isScrolledIntoView(this) === true) {
                    $(this).addClass('wpb_start_animation animated');
                }
            });

            $('.aw-owl-carousel').each(function () {
                if (isScrolledIntoView(this) === true) {
                    $(this).find('.owl-item').addClass('fadeIn');
                    $(this).find('.owl-prev').addClass('fadeIn');
                    $(this).find('.owl-next').addClass('fadeIn');
                }
            });

            if (awMoot.not_mobile) {
                resetNiceScroll();
            }

            if ($("#fixed-sidebar").length) {
                checkOffset();
            }
            // if ( awMoot.filter_scroll ) {
            //      if ( !$('#school-filter-menu').hasClass('active') ) {
            //          toggleRevealMenu('#school-filter-menu');
            //      }
            //  }

            if ($('#aw-show-filter').length) {
                var filterBox = $('.fixed-filter-box');
                filterFixed(filterBox, scrollTop);
            }


        });


        function isScrolledIntoView(elem) {
            var docViewTop = $(window).scrollTop();
            var docViewBottom = docViewTop + $(window).height();

            var elemTop = $(elem).offset().top + ($(elem).height() / 8);

            var elemBottom = elemTop + ($(elem).height() / 4);

            return ((elemBottom <= docViewBottom) && (elemTop >= docViewTop));
        };




        let currentHeight = 0

        function resizeHeader(scrollTop) {
            let percentageTravelled = (scrollTop - scrollMin) / (scrollMax - scrollMin)
            let distanceToTravel = heightEnd - heightStart
            let distanceTravelled = distanceToTravel * percentageTravelled
            let newHeight = scrollTop >= scrollMax ? heightEnd : (scrollTop <= scrollMin ? heightStart : (heightStart + distanceTravelled))
            if (newHeight !== currentHeight) {
                $('#header .main_menu_holder').css({
                    'height': newHeight + 'px'
                }).css({
                    'line-height': newHeight + 'px'
                })
                $('#header .main_menu_holder #logo .svg-logo.logo-big .cls-2').css({
                    'opacity': 1 - percentageTravelled * 3
                })
                if (screenIsUnder(screens.mobile)) {
                    $('.hamburger').css({
                        'top': (scrollTop >= scrollMax ? 0 : (scrollTop <= scrollMin ? -6 : (-6 + 6 * percentageTravelled))) + "px"
                    })
                    $('#rigid-quick-cart-link').css({
                        'top': (scrollTop >= scrollMax ? 0 : (scrollTop <= scrollMin ? -6 : (-6 + 6 * percentageTravelled))) + "px"
                    })
                    $('#khalsa-account-link .nav-icon').css({
                        'transform': "translateY(" + (scrollTop >= scrollMax ? 0 : (scrollTop <= scrollMin ? -5 : (-5 + 5 * percentageTravelled))) + "px)"
                    })
                }
            }
            currentHeight = newHeight
        }


        function resizeBadge(badge, scrollTop) {
            let percentageTravelled = (scrollTop - scrollMin) / (scrollMax - scrollMin)
            let distanceToTravel = heightEnd - heightStart
            let distanceTravelled = distanceToTravel * percentageTravelled
            let newHeight = scrollTop >= scrollMax ? heightEnd : (scrollTop <= scrollMin ? heightStart : (heightStart + distanceTravelled))


            // if ( distanceTravelled > -30 ) {
            $(badge).css({
                'top': $('#header').outerHeight() - 1 + 'px'
            }).css({
                'height': newHeight + 'px'
            })
            // }
        }

        function stickySchoolBadge(section, scrollTop) {

            var pos = beforeScollPos(section, scrollTop);

        }

        var isFixedFilter = false;

        function filterFixed(section, scrollTop) {
            var filterPos = $('#aw-show-filter').offset().top + $('#aw-show-filter').height();
            var headerH = $('#header').height();

            if (isFixedFilter == false && scrollTop + headerH < filterPos) {
                $(section).hide();
            } else if (isFixedFilter == false && scrollTop + headerH >= filterPos) {
                $(section).show();
                $(section).css({
                    'top': headerH - 1
                });
                isFixedFilter = true;
            } else if (isFixedFilter == true && scrollTop + headerH >= filterPos) {
                $(section).css({
                    'top': headerH - 1
                });
            } else if (isFixedFilter == true && scrollTop + headerH < filterPos) {
                isFixedFilter = false;
                $(section).hide();
                $(section).css({
                    'top': 0,
                });
            }
        };

        var isFixedHeader = false;

        function beforeScollPos(section, scrollTop) {

            var wH = $(window).height();

            // var hT = $('.school-detail').offset().top;
            /* Scroll over show filter */
            var hT = $('#aw-show-filter').offset().top;
            var hTmobile = $('#aw-show-filter').offset().top;
            // var hTmobile = $('.school-detail-mobile').offset().top;


            var hTmobileHeight = $('.school-detail-mobile').height();

            var headerH = $('#header').height();


            //            Check device
            if (!$('.school-detail-mobile').is(':visible')) {
                if (isFixedHeader == false && scrollTop + headerH < hT) {
                    $(section).removeClass('fix-to-head');

                } else if (isFixedHeader == false && scrollTop + headerH >= hT) {
                    $(section).addClass('fix-to-head');
                    $(section).css({
                        'top': headerH - 1,
                        'display': 'none'
                    });
                    $(section).slideDown(200);
                    isFixedHeader = true;
                } else if (isFixedHeader == true && scrollTop + headerH >= hT) {
                    $(section).css({
                        'top': headerH - 1
                    });
                } else if (isFixedHeader == true && scrollTop + headerH < hT) {
                    isFixedHeader = false;
                    $(section).removeClass('fix-to-head');
                    $(section).css({
                        'top': 0,
                    });
                }

            } else {
                if (isFixedHeader == false && scrollTop + headerH < hTmobile) {
                    $(section).removeClass('fix-to-head');
                    $('.school-detail').css({
                        'display': 'none'
                    });
                } else if (isFixedHeader == false && scrollTop + headerH >= hTmobile + hTmobileHeight) {
                    isFixedHeader = true;
                    $(section).addClass('fix-to-head');
                    $(section).css({
                        'top': headerH - 1,
                        'display': 'none'
                    });
                    $('.school-detail').css({
                        'display': 'block'
                    });
                    $(section).slideDown(200);
                    isFixedHeader = true;
                } else if (isFixedHeader == true && scrollTop + headerH >= hTmobile + hTmobileHeight) {
                    $(section).css({
                        'top': headerH - 1
                    });
                } else if (isFixedHeader == true && scrollTop + headerH < hTmobile) {
                    isFixedHeader = false;
                    $(section).removeClass('fix-to-head');
                    $('.school-detail').css({
                        'display': 'none'
                    });
                }
            }
        }


        function stickyProductAddToCart(section, scrollTop) {
            var pos = afterScollPos(section, scrollTop);
        }

        var isActive = false;

        function afterScollPos(section, scrollTop) {
            var productSection = $(section).find('#single-product-section');
            var hT = $(section).offset().top + $(section).outerHeight(true);


            if (isActive == true && scrollTop < hT) {
                productSection.removeClass('mobile-fix-to-bottom');

                productSection.removeClass('active');
                isActive = false;
            } else if (scrollTop > hT && isActive == false) {
                productSection.addClass('mobile-fix-to-bottom');
                setTimeout(function () {
                    productSection.addClass('active');
                }, 100);

                isActive = true;
            } else if (scrollTop > hT && isActive == true) {
                return;
            }
        }

    })()




    /******** MAIN MENU *************/
    // Menu hover action
    var menuPanels = $('.menu-content-panel');

    $(document).on('mouseenter', '#mobile-menu.desktop-only .menu-item', function (e) {
        var thisMenuItem = $(this);
        $('.menu-item.active').removeClass('active');
        thisMenuItem.addClass('active')
        var targetMenuName = thisMenuItem.find('a').data('menu');
        if (targetMenuName) {


            $('.menu-content-panel.active').removeClass('active');
            var targetMenu = $('#menu-' + targetMenuName);
            targetMenu.addClass('active');

            // targetMenu.css({
            //     'height': targetMenu.height()
            // })

            newHeight = targetMenu.height() + 200
            if (newHeight > 500) {
                $('#khalsa_menu_mobile').css({
                    'height': newHeight + 'px'
                })
            } else {
                $('#khalsa_menu_mobile').css({
                    'height': '500px'
                })
            }



        }
    });
    $(document).on('click', '#mobile-menu.mobile-only .menu-item', function (e) {
        var thisMenuItem = $(this);
        if (!thisMenuItem.hasClass('mobile-rdr')) {
            e.preventDefault()
            $('.menu-item.active').removeClass('active');
            thisMenuItem.addClass('active')
            var targetMenuName = thisMenuItem.find('a').data('menu');
            if (targetMenuName) {
                thisMenuItem.closest('#main-menu-flex-container').addClass('content-open')
                $('.menu-content-panel.active').removeClass('active');

                // Fadeout menu items and contact
                thisMenuItem.closest('.link-panel').children('#mobile-menu, .contact-block, .menu-search-block, .media-block').fadeOut('fast', function () {
                    // Then fade in back arrow
                    $('.link-panel #link-panel-back-trigger').fadeIn()
                })
                var targetMenu = $('#menu-' + targetMenuName);
                setTimeout(() => {
                    targetMenu.addClass('active');
                }, 300);
            }
        }
    });
    $(document).on('click', '.link-panel #link-panel-back-trigger', function () {
        closeMenuContent()
    });

    function closeMenuContent() {
        $('#main-menu-flex-container').removeClass('content-open')
        $('.link-panel #link-panel-back-trigger').fadeOut('fast', function () {
            $(this).closest('.link-panel').children('#mobile-menu, .contact-block, .menu-search-block, .media-block').fadeIn()
        })
    }

    /*------- PROMOTION SLIDER -------*/
    (() => {
        const singleItemPauseTime = 7500 //ms
        const viewAllPauseTime = 7000 //ms

        let promotions = $('#promotion-slider .promotion')
        let currentPromotionIndex = 0;

        let isLastPromotion = () => currentPromotionIndex + 1 === promotions.length;
        let isFirstPromotion = () => currentPromotionIndex === 0;


        let currentTimer = setTimeout(() => {}, 0);
        if (promotions.length > 0) {
            animateNext()
        }

        function animateNext() {
            if ($('#promotion-slider .promotion').hasClass('expand')) {
                animatePromotion(true)
            } else {
                animateAllPromotions(true)
            }
        }

        function animateAllPromotions(half = false) {
            currentTimer = setTimeout(() => {
                if (isLastPromotion()) {
                    currentPromotionIndex = 0
                } else {
                    currentPromotionIndex++
                }
                if (isFirstPromotion()) {
                    $('#promotion-slider').addClass('justify-content-start').removeClass('justify-content-end')
                } else if (isLastPromotion()) {
                    $('#promotion-slider').addClass('justify-content-end').removeClass('justify-content-start')
                } else {
                    $('#promotion-slider').removeClass('justify-content-start').removeClass('justify-content-end')
                }
                let promotion = promotions[currentPromotionIndex]
                $(promotion).addClass("expand")
                animatePromotion()
            }, viewAllPauseTime * (half ? 0.5 : 1));
        }

        function animatePromotion(half = false) {
            currentTimer = setTimeout(() => {
                let promotion = promotions[currentPromotionIndex]
                $(promotion).removeClass("expand")
                animateAllPromotions()
            }, singleItemPauseTime * (half ? 0.5 : 1));
        }

        $('#promotion-slider').hover(() => {
            clearTimeout(currentTimer)
        }, () => {
            animateNext()
        })
    })();

    /**------ COOKIE POLICY BANNER------ */
    (() => {
        // TO DO: CHECK USER PREVIOUSLY ACCEPTED COOKIES
        var isCookieSet = true

        if (isCookieSet === false) {
            $("#cookie-policy-container").slideDown();
        }
        $("#cookie-policy-container #policy-accept").click(function () {
            $('#cookie-policy-container').slideUp();
            // TO DO: SET COOKIE (USER ACCEPTED COOKIES) TO TRUE
            isCookieSet = true
        })
    })();
    /*-------- Logo interactive animation ---------*/


    // $(document).ready(function () {
    //   const triggerArea = 50;
    //   const maxMoveDistance = 100;
    //   const minMoveDistance = 20;
    //   const bigLogoSvg = document.getElementById('logo-big')
    //   const miniLogoSvg = document.getElementById('mini-logo')

    //   $(bigLogoSvg).add(miniLogoSvg).find('.dot').each((i, dot) => {
    //     let box = dot.getBBox()
    //     let newCircle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
    //     const randomDistance = Math.random() * maxMoveDistance / 2 + minMoveDistance
    //     newCircle.setAttributeNS(null, 'cx', box.x + box.width / 2);
    //     newCircle.setAttributeNS(null, 'cy', box.y + box.height / 2);
    //     newCircle.setAttributeNS(null, 'r', 1);
    //     newCircle.setAttributeNS(null, 'class', 'dot-pos');
    //     newCircle.setAttributeNS(null, 'data-dot-id', i);
    //     newCircle.setAttributeNS(null, 'data-move-dist', randomDistance);
    //     dot.setAttributeNS(null, 'id', 'dot' + i);
    //     $(dot).closest('.svg-container').find('.dots-positions').append(newCircle)
    //   })

    //   $('#logo .hover-area').each((i,hoverArea)=>{
    //     let svgContainer = $(hoverArea).closest('.svg-container')
    //     $(hoverArea).mousemove(function (e) {
    //       const mouseX = e.clientX;
    //       const mouseY = e.clientY;
    //       svgContainer.find('.svg-logo .dot-pos').each((i, path) => {
    //         const id = $(path).data('dot-id')
    //         const dotMoveDist = $(path).data('move-dist')
    //         const box = path.getBoundingClientRect()
    //         const dotX = box.x + box.width / 2
    //         const dotY = box.y + box.height / 2
    //         const dist = getDistance(mouseX, mouseY, dotX, dotY);

    //         if (dist < triggerArea) {
    //           // const moveDistance = dotMoveDist - dotMoveDist * dist / 100;

    //           const alpha = getAlpha(dotX, dotY, mouseX, mouseY); // angle in radians
    //           const moveY = getFactor(dotY, mouseY) * Math.sin(alpha) * dotMoveDist
    //           const moveX = getFactor(dotX, mouseX) * Math.cos(alpha) * dotMoveDist
    //           updateDotPosition(svgContainer,id, moveX, moveY)
    //         } else if (dotX !== mouseX && dotY !== mouseY) {
    //           updateDotPosition(svgContainer,id, 0, 0)
    //         }
    //       })

    //     }).mouseenter(function(e){
    //     }).mouseleave(function (e) {
    //       svgContainer.find('.dot-pos').each((i, path) => {
    //         const id = $(path).data('dot-id')
    //         updateDotPosition(svgContainer,id, 0, 0)
    //       })
    //     })

    //   })
    //   $('#logo').hover(scrollCursor.detach,scrollCursor.attach)


    //   function getAlpha(x1, y1, x2, y2) {
    //     return Math.abs(Math.atan((y1 - y2) / (x1 - x2)));
    //   }
    //   function getFactor(a, b) {
    //     const diff = a - b;
    //     return diff ? diff / Math.abs(diff) : 1;
    //   }

    //   function getDistance(x1, y1, x2, y2) {
    //     const a = x1 - x2;
    //     const b = y1 - y2;
    //     return Math.sqrt(a ** 2 + b ** 2);
    //   }

    //   function updateDotPosition(container,id, x, y) {
    //     $(container).find('.dot#dot' + id).css({ 'transform': `translate(${x}px,${y}px)` })
    //   }
    // })


    // PARALLAX SCROLLING IMAGE BACKGROUND
    /* Show Filters */

    // $(document).on('click', '#aw-show-filter', function (e) {
    //     var t = $(this);
    //     e.preventDefault();
    //     t.addClass('hide');
    //     $('.khalsa-filter').addClass('show');
    // })

    // $(document).on('click', '.close-filter #hideButton', function (e) {
    //     var t = $(this);
    //     e.preventDefault();
    //     $('#aw-show-filter').removeClass('hide');
    //     $('.khalsa-filter').removeClass('show');
    // })




    // Back button
    $(document).on('click', '#aw-khalsa-back', function (e) {
        history.back();
    })

    var homeSlider = $('#khalsa-home-slider');

    /* Home Slider on window resize */
    // $( window ).resize(function() {
    // 	let windowW = $( window ).width();
    // 	if ( windowW === 576 || windowW === 890 || windowW > 1800 ) {
    // 		homeSlider.css({
    // 			'height' : '100vh'
    // 		})
    // 	} else {

    // 		if ( 890 < windowW <= 1800 ) {
    // 			maxW = 1800;
    // 		} else if ( 576 < windowW <= 890 ) {
    // 			maxW = 890;
    // 		} else if ( windowW <= 576 ) {
    // 			maxW = 576;
    // 		}

    // 		var percent = windowW / maxW / 2;

    // 		height = 200 - ( 100 * percent );


    // 		homeSlider.css({
    // 			'height' : height + 'vh'
    // 		})

    // 	}
    // });


    // Home page custom animation ( home slider )
    // 2 Slider : id ""

    // Fix for Sidebar positioning //
    function checkOffset() {

        if ($('.term-sidebar').length) {
            if ($('#fixed-sidebar').offset().top + $('#fixed-sidebar').height() >=
                $('.sidebar').offset().top + $('.sidebar').height()) {
                $('#fixed-sidebar').css({
                    'position': 'absolute',
                    'bottom': 0,
                });
            } else if ($(document).scrollTop() + window.innerHeight < $('.sidebar').offset().top + $('.sidebar').height()) {
                $('#fixed-sidebar').css({
                    'position': 'fixed',
                    'bottom': '',
                });
            }
        }
        if ($('.contact-sidebar').length) {
            if ($('#fixed-sidebar').offset().top + $('#fixed-sidebar').innerHeight() >=
                $('.sidebar').offset().top + $('.sidebar').height()) {
                $('#fixed-sidebar').css({
                    'position': 'absolute',
                    'bottom': 0,
                });
            } else if ($(document).scrollTop() + window.innerHeight < $('.sidebar').offset().top + $('.sidebar').height()) {
                $('#fixed-sidebar').css({
                    'position': 'fixed',
                    'bottom': '',
                });
            }
        }

    };

    var _hdHeight = 95; // hight of header and promobar
    if (window.innerWidth < 768) {
        _hdHeight = 90;
    }
    $(window).on( 'load', function () {
        if (window.location.hash != null && window.location.hash != '') {
            if( window.location.hash != '#register' ) {
                // var scrollSectionPos = $(window.location.hash).offset().top - $(window.location.hash).outerHeight();
                var scrollSectionPos = $(window.location.hash).offset().top - _hdHeight;
                $('html, body').animate({
                    scrollTop: scrollSectionPos
                }, 1500);
            }
        }
    })


    $(document).ready(function () {
        // $(document).on('click', '.reveal-menu-trigger', function (e) {
        //     if (awMoot.not_mobile) {
        //         checkRevealMenu();
        //     }
        // });

        // setTimeout(function () {
        //     console.log( $('.jarallax') );
        //     $('.jarallax').jarallax();
        // }, 3000);


        var aboutBlocks = $('.about-text');
        if (aboutBlocks.length > 0) {
            var i = 0;
            var step = 0.12;

            $.each(aboutBlocks, function (index, aboutBlock) {
                $(aboutBlock).addClass('khalsa-unique-block');
                $(aboutBlock).css({
                    'animation-delay': i + 's',
                })
                i = i + step;
            })
        };



        var shopSliders = $('.desktop-menu .shopFigures');
        var shopSlidersMobile = $('.mobile-menu .shopFigures');
        if (shopSliders.length > 0) {
            var i = 0;
            var step = 0.12;

            $.each(shopSliders, function (index, shopSlider) {
                $(shopSlider).addClass('khalsa-unique-block');
                $(shopSlider).css({
                    'animation-delay': i + 's',
                })
                i = i + step;
            })
        };

        if (shopSlidersMobile.length > 0) {
            var i = 0;
            var step = 0.12;

            $.each(shopSlidersMobile, function (index, shopSlider) {
                $(shopSlider).addClass('khalsa-unique-block');
                $(shopSlider).css({
                    'animation-delay': i + 's',
                })
                i = i + step;
            })
        };

        var shopItems = $('.desktop-menu .shopItems li');
        var shopItemsMobile = $('.mobile-menu .shopItems li');
        if (shopItems.length > 0) {
            var i = 0.4;
            //            var step = 0.2;

            $.each(shopItems, function (index, shopItem) {
                $(shopItem).addClass('khalsa-unique-block');
                $(shopItem).css({
                    'animation-delay': i + 's',
                })
                //                i = i + step;
            })
        };
        if (shopItemsMobile.length > 0) {
            var i = 0.4;
            //            var step = 0.12;

            $.each(shopItemsMobile, function (index, shopItem) {
                $(shopItem).addClass('khalsa-unique-block');
                $(shopItem).css({
                    'animation-delay': i + 's',
                })
                //                i = i + step;
            })
        };



        khalsaSliders = $('.aw-owl-carousel');
        if (khalsaSliders.length > 0) {
            $.each(khalsaSliders, function (index, slider) {

                var blocks = $(slider).find('.owl-stage .owl-item');
                var navPrev = $(slider).find('.owl-prev');
                var navNext = $(slider).find('.owl-next');
                var i = 0;
                var step = 0.2;



                if (blocks.length > 0) {
                    $.each(blocks, function (_index, block) {
                        if (i < 8) {
                            $(block).addClass('khalsa-unique-block');
                            $(block).css({
                                'animation-delay': '.' + i + 's',
                            })
                            i = i + step;
                        }

                    })
                }

                $(navPrev).addClass('khalsa-unique-nav');
                $(navPrev).css({
                    'animation-delay': '.' + i + 's',
                })

                $(navNext).addClass('khalsa-unique-nav');
                $(navNext).css({
                    'animation-delay': '.' + i + 's',
                })


            })
        }



        if (awMoot.not_mobile) {
            $('.term-collapse').on('show.bs.collapse', function (e) {
                resetNiceScroll();

            });
        }

        $('.term-collapse').on('hidden.bs.collapse', function (e) {
            checkOffset();
        })

        $('.term-collapse').on('shown.bs.collapse', function (e) {
            var t = $(this);
            var _target = e.target;
            if ($(_target).hasClass('faq-collapse') || $(_target).hasClass('payment-collapse')) {
                var $panel = $(_target).attr("id");
            } else {
                var $panel = t.attr("id");
            }

            $('html, body').animate({
                scrollTop: $('#' + $panel).offset().top - _hdHeight - 55
            }, 500);

        });

        $('.term-collapse').on('show.bs.collapse', function (e) {
            var currentTarget = e.target;

            if (!$(currentTarget).hasClass('payment-collapse') && !$(currentTarget).hasClass('faq-collapse')) {
                $('.term-collapse.collapse.show').each(function () {
                    $(this).collapse('hide');
                });
            }

        });

        $('#paymentMoreInfo').click(function () {
            $("#payment-information").fadeToggle();
        });


        if (window.location.hash != '') {
            $(window.location.hash + '.collapse').collapse('show');
        }

        var links = $(".contact-sidebar a");
        $(links).click(function () {
            var linkLocation = $(this).attr("href");
            $('html, body').animate({
                scrollTop: $(linkLocation).offset().top - _hdHeight
            }, 500);
            $(links).removeClass('active');
            $(this).addClass('active');

        });


        var aLinks = $("a.aw-anchor");
        $(aLinks).click(function () {
            var linkLocation = $(this).attr("href");
            $('html, body').animate({
                scrollTop: $(linkLocation).offset().top - _hdHeight
            }, 500);
            $(aLinks).removeClass('active');
            $(this).addClass('active');

        });



        var footerLinks = $("#footer a");
        $(footerLinks).click(function () {
            var temp = $(this).attr('href').indexOf('#');
            var tag = $(this).attr('href').slice(temp);
            $(tag + '.collapse').collapse('show');
        });

        var customerLinks = $(".menu-customer-care a");
        $(customerLinks).click(function () {
            var temp = $(this).attr('href').indexOf('#');
            var tag = $(this).attr('href').slice(temp);
            $(tag + '.collapse').collapse('show');
        });


        $('#search-bar').keyup(function () {
            $('.mobile-only #mobile-search-action').addClass('active');
            $('.mobile-only #mobile-search-action').html('<p>Go</p>');
        });

        $('#search-bar').on("search", function () {
            $('.mobile-only #mobile-search-action').removeClass('active');
            $('.mobile-only #mobile-search-action').html('');
        });


        $('.measurement-text').addClass('collapse');
        $('#select-measurement-htm').change(function () {
            var selected = '.measurement-' + $(this).val();
            $('.measurement-text').collapse('hide');
            $(selected).collapse('show');

            var temp = $(this).children(":selected").attr("id");
            var sliderIndex = parseInt(temp.substr(temp.indexOf('m') + 1));
            $('#htm-carousel-mobile').carousel(sliderIndex);
        });

        $('.switch-measure.gender-sizing').change(function () {
            var t = $(this).val();
            if (t == "cm") {
                $('.measurement-cm.gender-sizing').show();
                $('.measurement-inches.gender-sizing').hide();
            } else if (t == "inches") {
                console.log('test');
                $('.measurement-cm.gender-sizing').hide();
                $('.measurement-inches.gender-sizing').show();
            }
        });

        $('.switch-measure.other-sizing').change(function () {
            var t = $(this).val();
            if (t == "cm") {
                $('.measurement-cm.other-sizing').show();
                $('.measurement-inches.other-sizing').hide();
            } else if (t == "inches") {
                console.log('test');
                $('.measurement-cm.other-sizing').hide();
                $('.measurement-inches.other-sizing').show();
            }
        });

        // How to Measure Slider //

        $('.htm-carousel').carousel({
            interval: false
        });

        $('.htm-content a').click(function () {
            var temp = $(this).attr('href');
            var slide = parseInt(temp.substr(temp.indexOf('m') + 1));
            $('#htm-carousel').carousel(slide);
        });

        $('#htm-carousel').bind('slide.bs.carousel', function (e) {
            var temp = e.relatedTarget.id;
            var id = '#htm' + temp.substr(temp.indexOf('-') + 1);
            $(id + '.collapse').collapse('show');
        });

        $('#htm-carousel-mobile').bind('slide.bs.carousel', function (e) {
            var temp = e.relatedTarget.id;
            var optionID = '#htm' + temp.substr(temp.indexOf('-') + 1);
            var optionVal = $('option[id=' + optionID + ']').val();
            var selected = '.measurement-' + optionVal;
            $('.measurement-text').collapse('hide');
            $(selected).collapse('show');
            $('option[id=' + optionID + ']').prop("selected", true);
        });


        $('.htm-collapse').on('show.bs.collapse', function (e) {

            $('.collapse.show').each(function () {
                $(this).collapse('hide');
            });
        });

        function checkExpanded(element) {
            return ($(element).attr('aria-expanded') == 'false');
        };



        $('.htm-collapse').on('hidden.bs.collapse', function (e) {
            var htmCollapse = $(".htm-content a");
            if (htmCollapse.toArray().every(checkExpanded) == true) {
                $('#htm-carousel').carousel(0);
            }

        });


        $('div.gender-sizing table').on('scroll', function () {
            $('.mobile-message-overlay').hide();
        })


        $('.select-516 select').change(function () {
            if ($(this).val() == "Other") {
                $('#otherMessage').css('display', 'block');
            } else {
                $('#otherMessage').css('display', 'none');
            }
        });


    });
})(jQuery);

(function ($) {

    function makeMap1() {
        let map = new google.maps.Map(document.getElementById('map-1'), {
            center: new google.maps.LatLng(51.52668, -0.061371),
            zoom: 17,
            mapTypeId: google.maps.MapTypeId.ROADMAP,
            fullscreenControl: true,
            disableDefaultUI: true,
            //            styles: [{
            //                featureType: "poi",
            //                stylers: [
            //                    {
            //                        visibility: "off"
            //                    }
            //     ]
            //    }]

        });
        var marker = new google.maps.Marker({
            position: new google.maps.LatLng(51.52668, -0.061371),
            animation: google.maps.Animation.DROP,
            label: {
                text: 'K',
                color: "white"
            },
        });
        marker.setMap(map);
    }

    var _map1 = $('#map-1');
    if (_map1.length > 0) {
        var _gmap1 = google.maps.event.addDomListener(window, 'load', makeMap1);
        // $('.view-full-map1').on( 'click', function(e){
        //     e.preventDefault();
        //     _map1.addClass('fullscreen');
        // })

    }

    function makeMap2() {
        let map = new google.maps.Map(document.getElementById('map-2'), {
            center: new google.maps.LatLng(51.448964, 0.177187),
            zoom: 16,
            mapTypeId: google.maps.MapTypeId.ROADMAP,
            fullscreenControl: true,
            disableDefaultUI: true,
            //          styles: [{
            //              "featureType": "water",
            //              "elementType": "geometry",
            //              "stylers": [{
            //                  "color": "#e9e9e9"
            // 	}, {
            //                  "lightness": 17
            // 	}]
            // }, {
            //              "featureType": "landscape",
            //              "elementType": "geometry",
            //              "stylers": [{
            //                  "color": "#f5f5f5"
            // 	}, {
            //                  "lightness": 20
            // 	}]
            // }, {
            //              "featureType": "road.highway",
            //              "elementType": "geometry.fill",
            //              "stylers": [{
            //                  "color": "#ffffff"
            // 	}, {
            //                  "lightness": 17
            // 	}]
            // }, {
            //              "featureType": "road.highway",
            //              "elementType": "geometry.stroke",
            //              "stylers": [{
            //                  "color": "#ffffff"
            // 	}, {
            //                  "lightness": 29
            // 	}, {
            //                  "weight": 0.2
            // 	}]
            // }, {
            //              "featureType": "road.arterial",
            //              "elementType": "geometry",
            //              "stylers": [{
            //                  "color": "#ffffff"
            // 	}, {
            //                  "lightness": 18
            // 	}]
            // }, {
            //              "featureType": "road.local",
            //              "elementType": "geometry",
            //              "stylers": [{
            //                  "color": "#ffffff"
            // 	}, {
            //                  "lightness": 16
            // 	}]
            // }, {
            //              "featureType": "poi",
            //              "elementType": "geometry",
            //              "stylers": [{
            //                  "color": "#f5f5f5"
            // 	}, {
            //                  "lightness": 21
            // 	}]
            // }, {
            //              "featureType": "poi.park",
            //              "elementType": "geometry",
            //              "stylers": [{
            //                  "color": "#dedede"
            // 	}, {
            //                  "lightness": 21
            // 	}]
            // }, {
            //              "elementType": "labels.text.stroke",
            //              "stylers": [{
            //                  "visibility": "on"
            // 	}, {
            //                  "color": "#ffffff"
            // 	}, {
            //                  "lightness": 16
            // 	}]
            // }, {
            //              "elementType": "labels.text.fill",
            //              "stylers": [{
            //                  "saturation": 36
            // 	}, {
            //                  "color": "#333333"
            // 	}, {
            //                  "lightness": 40
            // 	}]
            // }, {
            //              "elementType": "labels.icon",
            //              "stylers": [{
            //                  "visibility": "off"
            // 	}]
            // }, {
            //              "featureType": "transit",
            //              "elementType": "geometry",
            //              "stylers": [{
            //                  "color": "#f2f2f2"
            // 	}, {
            //                  "lightness": 19
            // 	}]
            // }, {
            //              "featureType": "administrative",
            //              "elementType": "geometry.fill",
            //              "stylers": [{
            //                  "color": "#fefefe"
            // 	}, {
            //                  "lightness": 20
            // 	}]
            // }, {
            //              "featureType": "administrative",
            //              "elementType": "geometry.stroke",
            //              "stylers": [{
            //                  "color": "#fefefe"
            // 	}, {
            //                  "lightness": 17
            // 	}, {
            //                  "weight": 1.2
            // 	}]
            // }]

        });
        var marker = new google.maps.Marker({
            position: new google.maps.LatLng(51.448631, 0.173694),
            animation: google.maps.Animation.DROP,
            label: {
                text: 'K',
                color: "white"
            },
        });
        marker.setMap(map);
    }

    var _map2 = $('#map-2');
    if (_map2.length > 0) {
        google.maps.event.addDomListener(window, 'load', makeMap2);
        // $('.view-full-map2').on( 'click', function(e){
        //     e.preventDefault();
        //     _map2.addClass('fullscreen');
        // })
    }



    $(document).on('keydown', function (e) {
        if (e.which == 27 || e.keyCode == 27) {
            var _map1 = $('#map-1');
            if (_map1.length > 0 && _map1.hasClass('fullscreen')) {
                _map1.removeClass('fullscreen');
            }

            var _map2 = $('#map-2');
            if (_map2.length > 0 && _map2.hasClass('fullscreen')) {
                _map2.removeClass('fullscreen');
            }
        }
    })
    // google Map script



})(jQuery);

/* Slide to register */

(function ($) {
    // Register
    $(document).ready(function () {
        if (awMoot.is_myaccount) {
            if (window.location.hash) {
                if (window.location.hash == '#register') {
                    setTimeout(function () {
                            $('#customer_login .owl-nav .owl-next').trigger('click');
                        },
                        800);

                }
            }
        }
    });

    $(document).ready(function () {

        setTimeout(function () {
            $('#aw-khalsa-back').addClass('show');
        }, 300);
        setTimeout(function () {
            $('#aw-khalsa-contact').addClass('show');
        }, 500);

    });

    // Filters Scroll
    // $(window).on("scroll", function(e) {

    //   // #school-filter, #cat-filter
    //   var schoolFilter = $('#school-filter');
    //   var catFilter = $('#cat-filter');

    //   if ( schoolFilter.length > 0 ) {
    //       if ( schoolFilter.hasClass('show') ) {
    //           schoolFilter.removeClass('show');
    //           $('#aw-show-filter').removeClass('hide');
    //       }
    //   }

    //   if ( catFilter.length > 0 ) {
    //       if ( catFilter.hasClass('show') ) {
    //           catFilter.removeClass('show');
    //           $('#aw-show-filter').removeClass('hide');
    //       }
    //   }


    // })


    // Mouse effect

    if (awMoot.mouse_effect) {
        $(document).ready(function () {

            var mousePos = {};

            function getRandomInt(min, max) {
                return Math.round(Math.random() * (max - min + 1)) + min;
            }

            $(window).mouseleave(function (e) {
                mousePos.x = -1;
                mousePos.y = -1;
            });

            var previousEvent = false;
            $(window).mousemove(function (e) {
                e.time = Date.now();
                mousePos.x = e.pageX;
                mousePos.y = e.pageY;
                var res;
                res = makeVelocityCalculator(e, previousEvent);
                previousEvent = e;



                if (mousePos.x > 0 && mousePos.y > 0 && res > 0.4) {

                    var range = 15;

                    var color = "background: #EF5F3D;";

                    var sizeInt = getRandomInt(5, 12);
                    size = "height: " + sizeInt + "px; width: " + sizeInt + "px;";

                    var left = "left: " + getRandomInt(mousePos.x - range - sizeInt, mousePos.x + range) + "px;";

                    var top = "top: " + getRandomInt(mousePos.y - range - sizeInt, mousePos.y + range) + "px;";

                    var style = left + top + color + size;
                    $("<div class='ball' style='" + style + "'></div>").appendTo('html').one("webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend", function () {
                        $(this).remove();
                    });
                }
            });


            function makeVelocityCalculator(e_init, e) {
                var x = e_init.clientX,
                    new_x, new_y, new_t,
                    x_dist, y_dist, interval, velocity,
                    y = e_init.clientY,
                    t;
                if (e === false) {
                    return 0;
                }
                t = e.time;
                new_x = e.clientX;
                new_y = e.clientY;
                new_t = Date.now();
                x_dist = new_x - x;
                y_dist = new_y - y;
                interval = new_t - t;
                // update values:
                x = new_x;
                y = new_y;
                velocity = Math.sqrt(x_dist * x_dist + y_dist * y_dist) / interval;
                return velocity;
            }

            // }, 1);
        });

    }


    //* Fix cart *
    if (!awMoot.not_mobile) {
        if (awMoot.is_cart) {
            var carts = $('.cart_item');
            if (carts.length > 0) {
                carts.each(function (i, e) {
                    var nameHeight = $(e).find('.product-name').height();
                    var newHeight = nameHeight + 7;
                    $(e).find('.product-price').css('top', newHeight + 10 + 'px');
                    $(e).find('.product-quantity').css('top', newHeight + 30 + 'px');
                    $(e).find('.product-subtotal').css('top', newHeight + 70 + 'px');
                    $(e).css('min-height', newHeight + 140 + 'px');
                })
            }
        }
    }


    // var e = $('#scroll-indicator');
    // var dHeight = $('body').get(0).scrollHeight;
    // var heightRoutine = 300;

    // // scroll indicator
    // $(window).on( 'scroll',function(e){
    //   var pos = $(window).scrollTop();
    //   var laps = pos % heightRoutine;

    //   percent = laps / heightRoutine;
    //   var newTop = percent*60;

    //   if ( pos < 80  ) {
    //       $('#scroll-indicator span').css({ 'top': '10px' });
    //       $('#scroll-indicator span').css({ 'opacity': '1' });
    //   } else {
    //       $('#scroll-indicator span').css({ 'top': newTop });
    //       var mid = 28;
    //       var oPos = Math.abs( newTop - 28 );
    //       var oPosPercent = oPos / 28;
    //       $('#scroll-indicator span').css({ 'opacity': 1 - oPosPercent });
    //   }
    // });

    // function reset_position() {
    //   console.log( 'test' );
    // }

    // $('#shipping_method').on('click', 'li .shipping-info-button', function(e){
    //     var t = $(this);
    //     t.find('.detail-text').addClass('show');
    // })

    // $( document ).on( 'updated_shipping_method', function(){
    //     // Code stuffs

    //     // has the function initialized after the event trigger?
    //     console.log('on updated_shipping_method: function fired'); 
    //   });



})(jQuery);



(function ($) {
    // covid 21/12
    var _cvBanner = $('#cv-banner');
    // console.log(_cvBanner);
    if (_cvBanner.length > 0) {
        setTimeout(function () {
            // $('#cv-banner').addClass('show')
        }, 500);
        setTimeout(function () {
            // $('#cv-banner .cv-bn-content').addClass('show')
        }, 1000);
        $(document).on('click', '#cv-shopping', function (e) {
            e.preventDefault();
            _cvBanner.removeClass('show');
        })
    }

    var convoTrigger = $('#aw-convo-toggle');
    var convoModal = $('#aw-convo-holder');
    var refundTrigger = $('#aw-refund-toggle');
    var refundModal = $('#aw-refund-holder');
    var exchangeTrigger = $('#aw-exchange-toggle');
    var exchangeModal = $('#aw-exchange-holder');

    function resetHolder() {
        convoTrigger.removeClass('active');
        refundTrigger.removeClass('active');
        exchangeTrigger.removeClass('active');
        convoModal.removeClass('show');
        refundModal.removeClass('show');
        exchangeModal.removeClass('show');
    }
    
    // order page task button
    $(document).on('click', '#aw-convo-toggle', function(e){
        e.preventDefault();
        var t = $(this);
        if( !t.hasClass( 'active' ) ) {
            resetHolder();
            t.addClass('active');
            convoModal.addClass( 'show' );
        } else {
            t.removeClass('active');
            convoModal.removeClass( 'show' );
        }
    })

    $(document).on('click', '#aw-refund-toggle', function(e){
        e.preventDefault();
        var t = $(this);
        if( !t.hasClass( 'active' ) ) {
            resetHolder();
            t.addClass('active');
            refundModal.addClass( 'show' );
        } else {
            t.removeClass('active');
            refundModal.removeClass( 'show' );
        }
    })

    $(document).on('click', '#aw-exchange-toggle', function(e){
        e.preventDefault();
        var t = $(this);
        if( !t.hasClass( 'active' ) ) {
            resetHolder();
            t.addClass('active');
            exchangeModal.addClass( 'show' );
        } else {
            t.removeClass('active');
            exchangeModal.removeClass( 'show' );
        }
    })

    $(document).on('click', '.task-modal-holder .modal-close', function(e){
        e.preventDefault();
        resetHolder();
    })


    // checkout click refresh

    

})(jQuery);
