(function ($) {

	$( document ).ready(function() {
	    call_back_carousel();
	});

	function call_back_carousel() {
		$('.product-owl-carousel').owlCarousel({
			loop: true,
			margin: 20,
			dots: false,
			responsiveClass: true,
			navText: ['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11.36 16.04"><defs><style>.cls-1{fill:none;stroke:#7a7b7c;stroke-miterlimit:10;}</style></defs><title>Asset 2</title><g id="Layer_2" data-name="Layer 2"><g id="Layer_1-2" data-name="Layer 1"><polygon class="cls-1" points="10.86 0.97 0.87 8.06 10.86 15.08 10.86 0.97"/></g></g></svg>', '<svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11.36 16.04"><defs><style>.cls-1{fill:none;stroke:#7a7b7c;stroke-miterlimit:10;}</style></defs><title>arrow</title><polygon class="cls-1" points="0.5 15.07 10.49 7.98 0.5 0.96 0.5 15.07"/></svg>'],
			responsive: {
				0: {
					items: 2,
					nav: true,
					center: true,
					startPosition:1,
				},
				320: {
					items: 2,
					nav: true,
					center: true,
					startPosition:1,
				},
				767: {
					items: 3,
					nav: true
				},
				1200: {
					items: 4,
					nav: true,
					loop: true
				}
			}
		})

		$('.aw-owl-carousel').owlCarousel({
			loop: true,
			margin: 20,
			dots: false,
			responsiveClass: true,
			navText: ['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11.36 16.04"><defs><style>.cls-1{fill:none;stroke:#7a7b7c;stroke-miterlimit:10;}</style></defs><title>Asset 2</title><g id="Layer_2" data-name="Layer 2"><g id="Layer_1-2" data-name="Layer 1"><polygon class="cls-1" points="10.86 0.97 0.87 8.06 10.86 15.08 10.86 0.97"/></g></g></svg>', '<svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11.36 16.04"><defs><style>.cls-1{fill:none;stroke:#7a7b7c;stroke-miterlimit:10;}</style></defs><title>arrow</title><polygon class="cls-1" points="0.5 15.07 10.49 7.98 0.5 0.96 0.5 15.07"/></svg>'],
			responsive: {
				0: {
					items: 2,
					nav: true,
					center: true,
					startPosition:1,
				},
				320: {
					items: 2,
					nav: true,
					center: true,
					startPosition:1,
				},
				767: {
					items: 3,
					nav: true
				},
				1200: {
					items: 4,
					nav: true,
					loop: true
				}
			}
		})
	}



	function scrollingElement() {
		return document.scrollingElement || document.documentElement;
	}

	function resetNiceScroll() {
		if (awMoot.not_mobile) {
			$(scrollingElement()).getNiceScroll().resize();
		}
	}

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
		resetNiceScroll()
	});

	// isotope click
	$(document).on('click', '.school-glossary .button-group a', function (e) {
		var t = $(this);
		var glossary = t.data('glossary');
		var tab = $('.glossary.' + glossary);
		tab.removeClass('hide closed');

		// var current_url = window.location.href;
		if (typeof glossary !== 'undefined') {

			window.history.pushState("", "", '?glossary=' + glossary);
		} else {
			window.history.pushState("", "", '?glossary=');
		}
		var newHeight = tab.outerHeight() + 1 + 'px';
		$('#school-list').css( 'height', newHeight  );
		$('#glossary-school-search').val('');
		$('#glossary-school-search').trigger( 'keyup' );

		if ( !awMoot.not_mobile ) {
			if ( typeof glossary !== 'undefined' ) {
				$('html, body').animate({
					scrollTop: $('#school-list').offset().top - 100
				}, 500);
			}
		}

		resetNiceScroll()
	})

	// school search filter
	$(document).on('keyup', '#glossary-school-search', function (e) {
		if ( e.which == 13 || e.keyCode == 13 ) {
			$('html, body').animate({
				scrollTop: $('#school-list').offset().top - 80
			}, 500);
		} else {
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
					$(holder).addClass('closed hide');
				})
				$.each(hasResult, function (i, result) {
					$(result).removeClass('closed hide');
				})


			} else {
				$.each(elements, function (i, elem) {
					$(elem).css('display', 'inline-block');
				})

				var glossary = getUrlParameter('glossary');
				if (typeof glossary == 'undefined' || glossary == 'All' || glossary == '' ) {
					$.each(holders, function (i, holder) {
						$(holder).addClass('closed');
						$(holder).removeClass('hide');
					})
				} else {
					var tab = $('.glossary.' + glossary);
					tab.removeClass('closed');
				}

			}
		}
		$grid.isotope();
		resetNiceScroll()
	})

	// open and close school tab
	$(document).on('click', '.glossary-flag', function (e) {
		var t = $(this);
		t.parent().toggleClass('closed ');
		$grid.isotope();
		resetNiceScroll()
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
	// var $schoolProductGrid = $('#school-product-grid');
	// $(document).on('click', '.aw_shop_filter_widget .school-prod-filter', function (e) {
	// 	e.preventDefault();
	// 	var t = $(this);
	// 	var filterValue = t.data('filter');
	// 	$schoolProductGrid.isotope({
	// 		filter: filterValue
	// 	});
	// 	resetNiceScroll()
	// })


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
					resetNiceScroll()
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
			var bothCat = '.'+ boyCat + '.' + girlCat;

			if (gender == 'both') {
				var _filters = '.cat-' + catFilter;
				var _gender_filters = '.' + boyCat + '.' + girlCat;
			} else {
				if (gender == 'boy') {
					var _filters = '.cat-' + catFilter;
					var _gender_filters = '.' + boyCat;
				} else if (gender == 'girl') {
					var _filters = '.cat-' + catFilter;
					var _gender_filters = '.' + girlCat;
				}
			}
		} else if (typeof (gender) !== 'undefined') {
			// have gender
			var boyCat = boyFilter.val();
			var girlCat = girlFilter.val();
			var bothCat = '.'+ boyCat + '.' + girlCat;
			if (gender == 'both') {
				var _gender_filters = '.' + boyCat + '.' + girlCat;
			} else {
				if (gender == 'boy') {
					var _gender_filters = '.' + boyCat;
				} else if (gender == 'girl') {
					var _gender_filters = '.' + girlCat;
				}
			}
			var _filters = '';
		} else if (typeof (cat) !== 'undefined') {
			// have cat
			var catFilter = cat.split(',').join('.cat-');
			var _filters = '.cat-' + catFilter;
			var _gender_filters = '';
		} else {
			var _gender_filters = '';
			var _filters = '';
		}

		var avilableProducts = [];


		if ( _filters != '' && _gender_filters != '' ) {
			if ( _gender_filters == bothCat ) {
				_split_filter = '.' + _filters.split('.').splice(1).join( ', .' );
				$.each(initProducts, function (i, e) {
					if ($(e).is(_split_filter)) {
						avilableProducts.push(e);
					}
				})
			} else {
				_split_filter = '.' + _filters.split('.').splice(1).join( ', .' );
				$.each(initProducts, function (i, e) {
					if ($(e).is(_split_filter)) {
						if ( _gender_filters == ( '.' + boyCat ) ) { // boy
							if ( !$(e).is( '.' + girlCat ) ) { // boy
								avilableProducts.push(e);
							}
						} else {
							if ( !$(e).is( ( '.' + boyCat ) ) ) { // boy
								avilableProducts.push(e);
							}
						}
					}
				})
			}
		} else if ( _filters != '' )  {
			_split_filter = '.' + _filters.split('.').splice(1).join( ', .' );
			$.each(initProducts, function (i, e) {
				if ($(e).is(_split_filter)) {
					avilableProducts.push(e);
				}
			})
		} else if ( _gender_filters != '' ) {
			if ( _gender_filters == bothCat ) {
				$.each(initProducts, function (i, e) {
					avilableProducts.push(e);
				})

			} else {
				$.each(initProducts, function (i, e) {
					if ( _gender_filters == ( '.' + boyCat ) ) { // boy
							if ( !$(e).is( '.' + girlCat ) ) { // boy
								avilableProducts.push(e);
							}
						} else {
							if ( !$(e).is( '.' + boyCat ) ) { // gỉl
								avilableProducts.push(e);
							}
						}
				})
			}
		} else {
			avilableProducts = initProducts;
		}

		$grid1.html('');
		// $grid2.html('');
		if (avilableProducts.length > 0) {
			// if (avilableProducts.length < 4) {
				for (var i = 0; i < avilableProducts.length; i++) {
					$grid1.append(avilableProducts[i]);
				}
			// } else {
			// 	for (var i = 0; i < avilableProducts.length; i++) {
			// 		if (i < 4) {
			// 			$grid1.append(avilableProducts[i]);
			// 		} else {
			// 			$grid2.append(avilableProducts[i]);
			// 		}
			// 	}
			// }
		}

		resetNiceScroll()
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
			var boyCat = '.cat-' + awMoot.boy_id;
			var girlCat = '.cat-' + awMoot.girl_id;
			var bothCat = boyCat + girlCat;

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

				var _gender_filters = '.' + gender;
				var _filters = '.' + cat;

			} else if (cat != '') {
				var _gender_filters = '';
				var _filters = '.' + cat;
			} else if (gender != '') {
				var _gender_filters = '.' + gender;
				var _filters = '';
			} else {
				var _gender_filters = '';
				var _filters = '';
			}

			if ( _filters != '' && _gender_filters != '' ) {
				if ( _gender_filters == bothCat ) {
					_split_filter = '.' + _filters.split('.').splice(1).join( ', .' );
					$.each(initProducts, function (i, e) {
						if ($(e).is(_split_filter)) {
							avilableProducts.push(e);
						}
					})
				} else {

					_split_filter = '.' + _filters.split('.').splice(1).join( ', .' );
					$.each(initProducts, function (i, e) {
						if ($(e).is(_split_filter)) {
							if ( _gender_filters == boyCat ) { // boy
								if ( ( !$(e).is( girlCat ) ) || ( $(e).is( girlCat ) && $(e).is( boyCat ) )  ) { // boy
									avilableProducts.push(e);
								}
							} else {
								if ( ( !$(e).is( boyCat ) ) || ( $(e).is( girlCat ) && $(e).is( boyCat ) ) ) { // boy
									avilableProducts.push(e);
								}
							}
							
						}
					})
					
				}


			} else if ( _filters != '' )  {
				_split_filter = '.' + _filters.split('.').splice(1).join( ', .' );
				$.each(initProducts, function (i, e) {
					if ($(e).is(_split_filter)) {
						avilableProducts.push(e);
					}
				})
			} else if ( _gender_filters != '' ) {
				if ( _gender_filters == bothCat ) {
					$.each(initProducts, function (i, e) {
						avilableProducts.push(e);
					})

				} else {
					$.each(initProducts, function (i, e) {
						if ( _gender_filters == boyCat ) { // boy
							if ( ( !$(e).is( girlCat ) ) || ( $(e).is( girlCat ) && $(e).is( boyCat ) )  ) {
								avilableProducts.push(e);
							}
						} else {
							if ( ( !$(e).is( boyCat ) ) || ( $(e).is( girlCat ) && $(e).is( boyCat ) ) ) { // girl
								avilableProducts.push(e);
							}
						}
					})
				}
			} else {
				avilableProducts = initProducts;
			}

			// Clear result first

			$grid1.html('');
			// $grid2.html('');
			$('#school-filter .res-count').html( avilableProducts.length + ' found' );
			if (avilableProducts.length > 0) {
				// if (avilableProducts.length < 4) {
					for (var i = 0; i < avilableProducts.length; i++) {
						$grid1.append(avilableProducts[i]);
					}
				// } else {
				// 	for (var i = 0; i < avilableProducts.length; i++) {
				// 		if (i < 4) {
				// 			$grid1.append(avilableProducts[i]);
				// 		} else {
				// 			$grid2.append(avilableProducts[i]);
				// 		}
				// 	}
				// }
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
				// $grid2.parent().parent().removeClass('loading');
			}, 1000);

			$('#school-filter').removeClass('disable');
			resetNiceScroll()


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

	$(document).on('click', '#school-filter .clear-filter', function (e) {
		$('.gender input').prop('checked', false);
		$('.cat-filter input').prop('checked', false);
		var avilableProducts = initProducts;
		$grid1.html('');
		// $grid2.html('');
		$('#school-filter .res-count').html('');
		if (avilableProducts.length > 0) {
			// if (avilableProducts.length < 4) {
				for (var i = 0; i < avilableProducts.length; i++) {
					$grid1.append(avilableProducts[i]);
				}
			// } else {
			// 	for (var i = 0; i < avilableProducts.length; i++) {
			// 		if (i < 4) {
			// 			$grid1.append(avilableProducts[i]);
			// 		} else {
			// 			$grid2.append(avilableProducts[i]);
			// 		}
			// 	}
			// }
		}
		window.history.pushState("", "", location.pathname);
		resetNiceScroll()
	})


		

	var is_school_prod_loading = false;
	// Infinite load for school products
	$(document).scroll(function(e){
		if ( awMoot.is_school ) {
			var catHolder = $('#product-grid2');
			if ( catHolder.length > 0 ) {
				if ( element_in_scroll('#product-grid2') ) {
					if ( !is_school_prod_loading ) {
						var next = $('#aw-load-school-prod-next');
						if ( next.length > 0 ) {
							is_school_prod_loading = true;

							var school = $('#aw-load-school-prod-next').data('school');
							var page = $('#aw-load-school-prod-next').data('page');
							var child = $('#aw-load-school-prod-next').data('child');
							var remove = $('#aw-load-school-prod-next').data('remove');
							$('#aw-load-school-prod-next').remove();
							$('#product-grid2').parent().append( '<div id="aw-load-school-prod-next-loading"><div class="loader"><div class="loader-text">Loading more</div><div class="loader--dot"></div><div class="loader--dot"></div><div class="loader--dot"></div><div class="loader--dot"></div></div></div>' );
							$.ajax({
								url: awMoot.ajax_url,
								type: 'POST',
								data: {
									action: 'aw-school-prod-load-next',
									school: school,
									page: page,
									child: child,
									remove: remove,
								},
								success: function( response ){

									if ( response.success ) {
										data = response.data;
										$.each( data.html, function(i,e){
											$('#product-grid2').append( e );
											initProducts.push( e )
										})
										
										// products = 
										
										_school_filter( initProducts );

										var next = data.next;
										if ( next ) {
											$('#product-grid2').parent().append( next );
										} else {
											$('.school-slider-holder').addClass('show');
										}
									}
									$('#aw-load-school-prod-next-loading').remove();
									is_school_prod_loading = false;
									
								},
								complete: function(xhr, textStatus) {
									is_school_prod_loading = false;
									if ( xhr.status == 404 ) {
										$(document).unbind('scroll');
									}
									
								}

							});
						}
						else {
							$(document).unbind('scroll');
						}
					};
				};
			}
		}
	});


	function _school_filter() {
		var gender = getUrlParameter('gender');
		var cat = getUrlParameter('cat');
		if (typeof (gender) !== 'undefined' && typeof (cat) !== 'undefined') {
			var boyCat = boyFilter.val();
			var girlCat = girlFilter.val();
			var catFilter = cat.split(',').join('.cat-');
			var bothCat = '.'+ boyCat + '.' + girlCat;

			if (gender == 'both') {
				var _filters = '.cat-' + catFilter;
				var _gender_filters = '.' + boyCat + '.' + girlCat;
			} else {
				if (gender == 'boy') {
					var _filters = '.cat-' + catFilter;
					var _gender_filters = '.' + boyCat;
				} else if (gender == 'girl') {
					var _filters = '.cat-' + catFilter;
					var _gender_filters = '.' + girlCat;
				}
			}
		} else if (typeof (gender) !== 'undefined') {
			// have gender
			var boyCat = boyFilter.val();
			var girlCat = girlFilter.val();
			var bothCat = '.'+ boyCat + '.' + girlCat;
			if (gender == 'both') {
				var _gender_filters = '.' + boyCat + '.' + girlCat;
			} else {
				if (gender == 'boy') {
					var _gender_filters = '.' + boyCat;
				} else if (gender == 'girl') {
					var _gender_filters = '.' + girlCat;
				}
			}
			var _filters = '';
		} else if (typeof (cat) !== 'undefined') {
			// have cat
			var catFilter = cat.split(',').join('.cat-');
			var _filters = '.cat-' + catFilter;
			var _gender_filters = '';
		} else {
			var _gender_filters = '';
			var _filters = '';
		}

		var avilableProducts = [];

		if ( _filters != '' && _gender_filters != '' ) {
			if ( _gender_filters == bothCat ) {
				_split_filter = '.' + _filters.split('.').splice(1).join( ', .' );
				$.each(initProducts, function (i, e) {
					if ($(e).is(_split_filter)) {
						avilableProducts.push(e);
					}
				})
			} else {
				_split_filter = '.' + _filters.split('.').splice(1).join( ', .' );
				$.each(initProducts, function (i, e) {
					if ($(e).is(_split_filter)) {
						if ( _gender_filters == ( '.' + boyCat ) ) { // boy
							if ( ( !$(e).is( '.' + girlCat ) ) || ( $(e).is( '.' + girlCat ) && $(e).is( '.' + boyCat ) )  ) { // boy
								avilableProducts.push(e);
							}
						} else {
							if ( ( !$(e).is( '.' + boyCat ) ) || ( $(e).is( '.' + girlCat ) && $(e).is( '.' + boyCat ) ) ) { // girl
								avilableProducts.push(e);
							}
						}
					}
				})
			}
		} else if ( _filters != '' )  {
			_split_filter = '.' + _filters.split('.').splice(1).join( ', .' );
			$.each(initProducts, function (i, e) {
				if ($(e).is(_split_filter)) {
					avilableProducts.push(e);
				}
			})
		} else if ( _gender_filters != '' ) {
			if ( _gender_filters == bothCat ) {
				$.each(initProducts, function (i, e) {
					avilableProducts.push(e);
				})

			} else {
				$.each(initProducts, function (i, e) {
					if ( _gender_filters == ( '.' + boyCat ) ) { // boy
							if ( ( !$(e).is( '.' + girlCat ) ) || ( $(e).is( '.' + girlCat ) && $(e).is( '.' + boyCat ) ) ) { // boy
								avilableProducts.push(e);
							}
						} else {
							if ( ( !$(e).is( '.' + boyCat ) ) || ( $(e).is( '.' + girlCat ) && $(e).is( '.' + boyCat ) ) ) { // girl
								avilableProducts.push(e);
							}
						}
				})
			}
		} else {
			$.each(initProducts, function (i, e) {
				avilableProducts.push(e);
			})
		}

		$grid1.html('');
		// $grid2.html('');
		if (avilableProducts.length > 0) {
			// if (avilableProducts.length < 4) {
				for (var i = 0; i < avilableProducts.length; i++) {
					$grid1.append(avilableProducts[i]);
				}
			// } else {
			// 	for (var i = 0; i < avilableProducts.length; i++) {
			// 		if (i < 4) {
			// 			$grid1.append(avilableProducts[i]);
			// 		} else {
			// 			$grid2.append(avilableProducts[i]);
			// 		}
			// 	}
			// }
		}
		$('#school-filter .res-count').html( avilableProducts.length + ' found' );
		resetNiceScroll()
	}

	/*===========================================================*/
	/* Archive Product Filter */
	var archivefiltersHolder = $('#cat-filter');
	var colorfilters = $('#cat-filter').find('.color-check');
	var catfilters = $('#cat-filter').find('.cat-check');
	// var catNumber = archivefilters.length;
	var productGrid = $('#prod-grid')
	// Prepare Products based on query parameter
	var ajaxFiltering = false;
	$(document).on('click', '#cat-filter .cat-filter-check', function (e) {
		// flag if there is a cat check selected
		var curCat = $('#shop-current-cat').val();
		var colorArray = [];
		var colorTextArray = [];
		var catArray = [];
		var catTextArray = [];

		// Color check
		$.each(colorfilters, function (i, e) {
			if ($(e).is(':checked')) {
				var colorVal = $(e).val();
				colorArray.push(colorVal);
			}
		})

		// Cat check

		$.each(catfilters, function (i, e) {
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
					color: colorArray,
					cat: catArray,
					currentcat: curCat,
				},
				success: function (response) {
					$('#cat-filter .res-count').html('');
					var catText = catArray.join(',');
					var colorText = colorArray.join(',');

					if ( catArray.length > 0 && colorArray.length > 0 ) {

						window.history.pushState("", "", '?cat_ids=' + catText + '&color=' + colorText + '');
					} else if ( catArray.length > 0 ) {
						window.history.pushState("", "", '?cat_ids=' + catText + '');
					} else if ( colorArray.length > 0 ) {
						window.history.pushState("", "", '?color=' + colorText);
					} else {
						window.history.pushState("", "", location.pathname);
					}

					productGrid.html(response);

					var _totalPost = $('#cat-total-prod').val();
					$('#cat-filter .res-count').html( _totalPost + ' found');

				},
				complete: function (xhr, textStatus) {

					if (textStatus == 'error') {
						alert("No Products, please try again.");
					}
					archivefiltersHolder.removeClass('disabled');
					productGrid.css('opacity', '1');
					ajaxFiltering = false;
					resetNiceScroll()
				}
			});
		}
	})

	var ajaxProd = false
	$(document).on('click', '.load-more .aw-load-more', function (e) {
		var t = $(this);
		var page = t.data('page');
		var cat = t.data('cat');
		var cat_ids = t.data('ids');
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
					cat_ids: cat_ids,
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
					resetNiceScroll()
				}
			});
		}
	});

	$(document).on('click', '#cat-filter .clear-filter', function (e) {
		var curCat = $('#shop-current-cat').val();
		var catArray = [];
		var catTextArray = [];
		var colorTextArray = [];
		var colorArray = [];


		$.each(colorfilters, function (i, e) {
			var colorVal = $(e).val();
			colorArray.push(colorVal);
			if ($(e).is(':checked')) {
				$(e).prop('checked', false);
			}
		})

		$.each(catfilters, function (i, e) {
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
					resetNiceScroll()
				}
			});
		}
	});


	$( ".single_variation_wrap" ).on( "show_variation", function ( event, variation ) {
		var _sku = variation.sku;
		var _price = variation.price_html;
		var _available = variation.availability_html;
		// mobile
		$('.single-product .product-mobile-initial').find( '.sku_wrapper .sku' ).html( _sku );

		// desktop
		$('.single-product .summary').find( '.sku_wrapper .sku' ).html( _sku );
		$('.single-product .summary').find( '.price' ).html( _price );

		if ( variation.is_in_stock ) {
			$('.single-product .summary').find( '.prod-stock' ).html( 'Available in Stock' );
		} else {
			$('.single-product .summary').find( '.prod-stock' ).html( 'Out of Stock' );
		}
		


	} );


	var ajaxSearching = false;
	$(document).on( 'keydown', 'input#s' , function(e) {
		if ( e.which == 13 || e.keyCode == 13 ) {
			e.preventDefault();
			if ( ajaxSearching == false ) {
				ajaxSearching = true
				var t = $(this);
				var _search = t.val();
				if ( _search != '' ) {
					$.ajax({
						url: awMoot.ajax_url,
						type: 'POST',
						data: {
							action: 'aw-search-products',
							search: _search,
						},
						success: function (response) {
							$('#search-res-holder').html('');
							$('#search-res-holder').html(response);

							$products = $('#search-res-holder').find('.prod_hold');
							if ($products.length > 0) {
								$.each($products, function (i, e) {
									$(e).css('opacity', '1');
								})
							}

							$('#search-menu').css({ height: 'auto' });

							window.history.pushState("", "", awMoot.site_url + '?s=' + _search );

						},
						complete: function (xhr, textStatus) {
							if (textStatus == 'error') {
								alert("Unable to Import, please try again.");
							}

							ajaxSearching = false;
							resetNiceScroll()
						}
					});
				} else {
					$('#search-res-holder').html('');
					ajaxSearching = false;
				}
			}
		}
	})


	$(document).on( 'change', 'input#s' , function(e) {
		e.preventDefault();
		if ( ajaxSearching == false ) {
			ajaxSearching = true
			var t = $(this);
			var _search = t.val();
			if ( _search != '' ) {
				$.ajax({
					url: awMoot.ajax_url,
					type: 'POST',
					data: {
						action: 'aw-search-products',
						search: _search,
					},
					success: function (response) {
						$('#search-res-holder').html('');
						$('#search-res-holder').html(response);

						$products = $('#search-res-holder').find('.prod_hold');
						if ($products.length > 0) {
							$.each($products, function (i, e) {
								$(e).css('opacity', '1');
							})
						}

						$('#search-menu').css({ height: 'auto' });

						window.history.pushState("", "", awMoot.site_url + '?s=' + _search );

					},
					complete: function (xhr, textStatus) {
						if (textStatus == 'error') {
							alert("Unable to Import, please try again.");
						}

						ajaxSearching = false;
						resetNiceScroll()
					}
				});
			} else {
				$('#search-res-holder').html('');
				ajaxSearching = false;
			}
		}
	})

	$("input[type='search']").on('search', function(e) {
		if ('' == this.value) {
			$('#search-res-holder').html('');
			$('#mobile-search-holder').html('');
		}
	});

	var ajaxSearchingLoadMore = false;
	$(document).on( 'click', '.search-load-more' , function(e) {
		e.preventDefault();
		if ( ajaxSearchingLoadMore == false ) {
			ajaxSearchingLoadMore = true
			$('#search-res-holder').addClass('loader-bg');
			var t = $(this);
			var _search = t.data('search');
			var _paged = t.data('page')
			if ( _search != '' ) {
				$.ajax({
					url: awMoot.ajax_url,
					type: 'POST',
					data: {
						action: 'aw-search-load-more-products',
						search: _search,
						paged: _paged,
					},
					success: function (response) {
						t.parent().remove();

						$('#search-res-holder').append(response);
						$('#search-res-holder').removeClass('loader-bg');
					},
					complete: function (xhr, textStatus) {
						if (textStatus == 'error') {
							alert("Unable to Import, please try again.");
						}
						ajaxSearchingLoadMore = false;
						resetNiceScroll()
					}
				});
			}
		}
	})

	var ajaxMoblieSearching = false;
	$(document).on( 'keypress', '#search-bar' , function(e) {
		if ( e.which == 13 || e.keyCode == 13 ) {
			if ( ajaxMoblieSearching == false ) {
				ajaxMoblieSearching = true
				var _search = $('#search-bar').val();
				if ( _search != '' ) {
					$.ajax({
						url: awMoot.ajax_url,
						type: 'POST',
						data: {
							action: 'aw-mobile-search-products',
							search: _search,
						},
						success: function (response) {
							$('#mobile-search-holder').html('');
							$('#mobile-search-holder').html(response);

							$products = $('#mobile-search-holder').find('.prod_hold');
							if ($products.length > 0) {
								$.each($products, function (i, e) {
									$(e).css('opacity', '1');
								})
							}

							$('#search-menu').css({ height: 'auto' });
							window.history.pushState("", "", awMoot.site_url + '?s=' + _search );
						},
						complete: function (xhr, textStatus) {
							if (textStatus == 'error') {
								alert("Unable to Import, please try again.");
							}
							ajaxMoblieSearching = false;
							resetNiceScroll()
						}
					});
				} else {

					$('#mobile-search-holder').html('');
					ajaxMoblieSearching = false;
				}
			}
		}
	})

	$(document).on( 'click', '#mobile-search-action' , function(e) {
		e.preventDefault();
		if ( ajaxMoblieSearching == false ) {
			ajaxMoblieSearching = true
			var _search = $('#search-bar').val();
			if ( _search != '' ) {
				$.ajax({
					url: awMoot.ajax_url,
					type: 'POST',
					data: {
						action: 'aw-mobile-search-products',
						search: _search,
					},
					success: function (response) {
						$('#mobile-search-holder').html('');
						$('#mobile-search-holder').html(response);

						$products = $('#mobile-search-holder').find('.prod_hold');
						if ($products.length > 0) {
							$.each($products, function (i, e) {
								$(e).css('opacity', '1');
							})
						}

						$('#search-menu').css({ height: '100vh' });
						window.history.pushState("", "", awMoot.site_url + '?s=' + _search );
					},
					complete: function (xhr, textStatus) {
						if (textStatus == 'error') {
							alert("Unable to Import, please try again.");
						}
						ajaxMoblieSearching = false;
						resetNiceScroll()
					}
				});
			} else {

				$('#mobile-search-holder').html('');
				ajaxMoblieSearching = false;
			}
		}
	})


	var ajaxMobileSearchingLoadMore = false;
	$(document).on( 'click', '.mobile-search-load-more' , function(e) {
		e.preventDefault();
		if ( ajaxMobileSearchingLoadMore == false ) {
			ajaxMobileSearchingLoadMore = true
			$('#mobile-search-holder').addClass('loader-bg');
			var t = $(this);
			var _search = t.data('search');
			var _paged = t.data('page')
			if ( _search != '' ) {
				$.ajax({
					url: awMoot.ajax_url,
					type: 'POST',
					data: {
						action: 'aw-mobile-search-load-more-products',
						search: _search,
						paged: _paged,
					},
					success: function (response) {
						t.parent().remove();

						$('#mobile-search-holder').append(response);
						$('#mobile-search-holder').removeClass('loader-bg');
					},
					complete: function (xhr, textStatus) {
						if (textStatus == 'error') {
							alert("Unable to Import, please try again.");
						}
						ajaxMobileSearchingLoadMore = false;
						resetNiceScroll()
					}
				});
			}
		}
	})

	var ajaxSearchingPageLoadMore = false;
	$(document).on( 'click', '.search-page-load-more' , function(e) {
		e.preventDefault();
		if ( ajaxSearchingPageLoadMore == false ) {
			ajaxSearchingPageLoadMore = true
			$('#search-page-res-holder').addClass('loader-bg');
			var t = $(this);
			var _search = t.data('search');
			var _paged = t.data('page')
			if ( _search != '' ) {
				$.ajax({
					url: awMoot.ajax_url,
					type: 'POST',
					data: {
						action: 'aw-search-page-load-more-products',
						search: _search,
						paged: _paged,
					},
					success: function (response) {
						t.parent().remove();
						$('#search-page-res-holder').append(response);
						$('#search-page-res-holder').removeClass('loader-bg');
					},
					complete: function (xhr, textStatus) {
						if (textStatus == 'error') {
							alert("Unable to Import, please try again.");
						}
						ajaxSearchingPageLoadMore = false;
						resetNiceScroll()
					}
				});
			}
		}
	})
	// $(document).on( 'change', 'input#s', function(e){
	// 	console.log('test');
	// } )

	// $(document).on( 'click', '.woocommerce-cart-form .rigid-qty-plus, .woocommerce-cart-form .rigid-qty-minus', function(e){
	// 	e.preventDefault();

	if ( awMoot.is_checkout ) {
		 var ajaxSchoolDeliveryOption = false;
		$(document).on( 'change', '#deliver_to_school', function(e){
			var t = $(this);
			var schoolID = t.val();
			if ( schoolID == 0 ) {
				$('#delivery_option').html( '<option value="">Select a school Frist</option>' );
			} else {
				$.ajax({
					url: awMoot.ajax_url,
					type: 'POST',
					data: {
						action: 'aw-school-delivery-change',
						school_id: schoolID,
					},
					success: function (response) {
						if ( response.success ) {
							$('#delivery_option').html( '' );
							var html = '';
							$.each( response.data, function(key,res){
								html += '<option value="'+ key +'">'+res+'</option>';
							})
							$('#delivery_option').html( html );
						} else {
							$('#delivery_option').html( '<option value="none">No option available</option>' );
						}
					},
					complete: function (xhr, textStatus) {
						if (textStatus == 'error') {
							alert("Error, please try again.");
						}
						ajaxSchoolDeliveryOption = false;
					}
				});
			}
		})
	}


	// Infinite Scroll Slider

	var is_slider_loading = false;
	function element_in_scroll(elem)
	{
	    var docViewTop = $(window).scrollTop();
	    var docViewBottom = docViewTop + $(window).height();

	    var elemTop = $(elem).offset().top;
	    var elemBottom = elemTop + $(elem).height();

	    // return ((elemBottom <= docViewBottom) && (elemTop >= docViewTop));

	    return ((elemBottom <= docViewBottom));
	}

	$(document).scroll(function(e){
		if ( awMoot.is_archive_product ) {
			var catHolder = $('#category-holder');
			if ( catHolder.length > 0 ) {
				if ( element_in_scroll('#category-holder') ) {
					if ( !is_slider_loading ) {
						var next = $('#aw-load-slider-next');
						if ( next.length > 0 ) {
							is_slider_loading = true;
							var term = $('#aw-load-slider-next').data('term');
							var start = $('#aw-load-slider-next').data('start');
							$('#aw-load-slider-next').remove();
							$('#category-holder').append( '<div id="aw-load-slider-next-loading"><div class="loader"><div class="loader-text">Loading more</div><div class="loader--dot"></div><div class="loader--dot"></div><div class="loader--dot"></div><div class="loader--dot"></div></div></div>' );
							$.ajax({
								url: awMoot.ajax_url,
								type: 'POST',
								data: {
									action: 'aw-slider-load-next',
									term: term,
									start: start,
								},
								success: function( response ){
									if ( response.success ) {
										data = response.data;
										$.each( response.data.sliders , function( index, value ) {
											$('#category-holder').append( value );
										})

										var next = response.data.next;
										if ( next ) {
											$('#category-holder').append( '<div id="aw-load-slider-next" data-term="'+term+'" data-start="'+next+'"></div>' );
										}
									}
									$('#aw-load-slider-next-loading').remove();
									call_back_carousel()
									is_slider_loading = false;
								},
								complete: function(xhr, textStatus) {
									is_slider_loading = false;
									if ( xhr.status == 404 ) {
										$(document).unbind('scroll');
									}
								}

							});
						}
						else {
							$(document).unbind('scroll');
						}
					};
				};
			}
		}
	});


	// Quick View
	viewLoading = false
	var quickViewArr = [];
	$(document).on('click', '.prod-quickview',function(e){
		if( viewLoading == false ) {
			e.preventDefault();
			var t = $(this);
			var productID = t.data('product');
			var schoolID = t.data('school');
			
			
			if( quickViewArr[productID] != undefined ) {
				$('.quickview-modal').addClass('show');
				setTimeout(function(){ $('.quickview-modal-container').addClass('show'); }, 200);
				$('.quickview-modal .quickview-inner').html( quickViewArr[productID].html );
				_recall();
			} else {
				$('.quickview-modal').addClass('show').append( '<div class="lds-ring"><div></div><div></div><div></div><div></div></div>' );
				$.ajax({
					url: awMoot.ajax_url,
					type: 'POST',
					data: {
						action: 'aw-product-quick-view',
						productID: productID,
						schoolID: schoolID,
					},
					success: function( response ){
						if ( response.success ) {
							let html = { html: response.data.html }
							quickViewArr[productID] = html;
							$('.quickview-modal .quickview-inner').html( response.data.html );
							$('.quickview-modal').find('.lds-ring').remove();
							setTimeout(function(){ $('.quickview-modal-container').addClass('show'); }, 200);
							
							_recall();
						}
						
					},
					complete: function(xhr, textStatus) {
						viewLoading = false;
						if ( xhr.status == 404 ) {
							alert('No info')
						}
					}

				});
			}

			
		}
	})
	
	$(document).on('click', '.close-qvmodal', function(e){
		$('.quickview-modal-container').removeClass('show');
		setTimeout(function(){ $('.quickview-modal').removeClass('show'); }, 200);
	})

	function _recall() {
		$( '.woocommerce-product-gallery' ).each( function() {

			$( this ).trigger( 'wc-product-gallery-before-init', [ this, wc_single_product_params ] );
	
			$( this ).wc_product_gallery( wc_single_product_params );
	
			$( this ).trigger( 'wc-product-gallery-after-init', [ this, wc_single_product_params ] );
	
		} );

		$( '.variations_form' ).each( function() {
			$( this ).wc_variation_form();
		});

		$('.variations.d-flex').each( function() {
			$( this).addClass( 'swatches-support' );
		});

		
		$( ".single_variation_wrap" ).on( "show_variation", function ( event, variation ) {
			var _sku = variation.sku;
			var _price = variation.price_html;
			var _available = variation.availability_html;
			// mobile
			$('.single-product .product-mobile-initial').find( '.sku_wrapper .sku' ).html( _sku );
	
			// desktop
			$('.single-product .summary').find( '.sku_wrapper .sku' ).html( _sku );
			$('.single-product .summary').find( '.price' ).html( _price );
	
			if ( variation.is_in_stock ) {
				$('.single-product .summary').find( '.prod-stock' ).html( 'Available in Stock' );
			} else {
				$('.single-product .summary').find( '.prod-stock' ).html( 'Out of Stock' );
			}
			
	
	
		} );

		// exchange
		if( typeof global_rnx != 'undefined' ) {
			if (global_rnx.exchange_session == 1) 
			{
			// jQuery(document).on('change','.variations .value select',function(){
			// 	var add_to_cart_btn_class = jQuery( '.single_add_to_cart_button' ).attr('class');
			// 	if(add_to_cart_btn_class.match('wc-variation-is-unavailable') == 'wc-variation-is-unavailable')	
			// 	{
			// 		jQuery('.ced_rnx_add_to_exchanged_detail_variable').attr('disabled','disabled');
			// 		jQuery('.ced_rnx_add_to_exchanged_detail_variable').hide();
			// 	}
			// 	else
			// 	{
			// 		jQuery('.ced_rnx_add_to_exchanged_detail_variable').removeAttr('disabled');
			// 		jQuery('.ced_rnx_add_to_exchanged_detail_variable').show()
			// 	}

			// });
			if(global_rnx.ced_rnx_add_to_cart_enable != 'yes')
				{
					jQuery( '.single_add_to_cart_button' ).hide();
				}
			}
		}
	}


	

    // New Filter

	$(document).on( 'click', '.aw-dropdown-trigger', function(e) {
		e.preventDefault();
		let t = $(this);
		if( !t.hasClass('active') ) {
			$('.aw-dropdown-trigger').removeClass('active');
			$('.aw-filter-option-holder').removeClass('show');
		}
		t.toggleClass('active')
		let dropdownId = t.data('dropdown');
		$(this).parent().find('.aw-filter-option-holder').toggleClass('show')
	} )

    // $(document).on( 'click', '#gender-filter li', function(e) {
	// 	e.preventDefault();
	// 	var t = $(this);
	// 	t.toggleClass('checked');
    //     getNewFilter()

	// })

	// $(document).on( 'click', '#color-filter li', function(e) {
	// 	e.preventDefault();
	// 	var t = $(this);
	// 	t.toggleClass('checked');
    //     getNewFilter()
	// })


	$(document).on( 'click', '.new-filter li', function(e) {
		e.preventDefault();
		var t = $(this);
		
		let isGenderPage = false;
		if( t.parent().hasClass('gender-page') ) {
			isGenderPage = true;
		} else {
			isGenderPage = false
		}
		if( t.parent().is('#new-gender-filter') && isGenderPage ) {
			t.parent().find('li').removeClass('checked');
			t.addClass('checked');
			// getNewFilter( 'gender', isGenderPage )
		} else if ( t.parent().is('#new-gender-filter') ) {
			t.toggleClass('checked');
		} else if( t.parent().is('#new-cat-filter') ) {
			t.toggleClass('checked');
			// getNewFilter( 'cat', isGenderPage )
		} else {
			t.toggleClass('checked');
			// getNewFilter( 'none', isGenderPage )
		}
	})

	$(document).on( 'click', 'button.aw-new-filter-trigger', function(e) {
		e.preventDefault();
		var t = $(this);
		
		let isGenderPage = false;
		if( t.parent().hasClass('gender-page') ) {
			isGenderPage = true;
		} else {
			isGenderPage = false
		}
		if( t.parent().parent().is('#new-gender-filter') && isGenderPage ) {
			t.parent().parent().find('li').removeClass('checked');
			t.addClass('checked');
			getNewFilter( 'gender', isGenderPage )
		} else if ( t.parent().parent().is('#new-gender-filter') ) {
			t.toggleClass('checked');
			getNewFilter( 'gender', isGenderPage )
		} else if( t.parent().parent().is('#new-cat-filter') ) {
			t.toggleClass('checked');
			getNewFilter( 'cat', isGenderPage )
		} else {
			t.toggleClass('checked');
			getNewFilter( 'none', isGenderPage )
		}
	})


	

    function getNewFilter( change = true, isGenderPage = false ) {
        // let gender = []
		var curCat = $('#shop-current-cat').val();
        let colors = []
        let cats = []
		let subCats = []
		let genders = []

        $(document).find('#new-gender-filter li.checked').each( (index,gender) => {
            let type = $(gender).data('type')
            if( type == 'multiple' ) {
                let arr = $(gender).data('id').split(',')
                arr.forEach(val => {
                    cats.push( parseInt(val) )
					genders.push( parseInt(val) )
                });
				
            } else {
                cats.push( $(gender).data('id') )
				genders.push( $(gender).data('id') )
            }
        });

        $(document).find('#new-color-filter li.checked').each( (index,color) => {
            let type = $(color).data('type')
            if( type == 'multiple' ) {
                let arr = $(color).data('id').split(',')
                arr.forEach(val => {
                    colors.push( parseInt(val) )
                });
            } else {
                colors.push( $(color).data('id') )
            }
        });

        $(document).find('#new-cat-filter li.checked').each( (index,cat) => {
            let type = $(cat).data('type')
            if( type == 'multiple' ) {
                let arr = $(cat).data('id').split(',')
                arr.forEach(val => {
                    cats.push( parseInt(val) )
                });
            } else {
                cats.push( $(cat).data('id') )
            }
        });


		$(document).find('#new-type-filter li.checked').each( (index,subCat) => {
            let type = $(subCat).data('type')
            if( type == 'multiple' ) {
                let arr = $(subCat).data('id').split(',')
                arr.forEach(val => {
                    subCats.push( parseInt(val) )
                });
            } else {
                subCats.push( $(subCat).data('id') )
            }
        });

		
		if( isGenderPage  ) {
			getPageTitle( colors, cats, subCats, curCat )
		}  

		// if( isGenderPage ) {
			getFilterBar( colors, cats, subCats, curCat, genders, isGenderPage )
		// }

		
		getFilterData( colors, cats, subCats, curCat, genders, isGenderPage )

		
    }

	var ajaxPageChanging = false;
	var ajaxGetFilterBar = false;

	function getPageTitle( colors, cats, subCats, curCat, isGenderPage ) {
		if (ajaxPageChanging == false) {
			ajaxPageChanging = true;

			$.ajax({
				url: awMoot.ajax_url,
				type: 'POST',
				data: {
					action: 'aw-get-product-page-title',
					colors: colors,
					cats: cats,
					subcats: subCats,
					currentcat: curCat,
				},
				success: function (response) {
					$('.product_title.entry-title.heading-title').text(response.data)
				},
				complete: function (xhr, textStatus) {
					if (textStatus == 'error') {
						alert("Error Title");
					}
					ajaxPageChanging = false;
				}
			});
		}
	}

	function getFilterBar( colors, cats, subCats, curCat, genders, isGenderPage ) {
		if (ajaxGetFilterBar == false) {
			$('#new-aw-filters').addClass('disabled')
			ajaxGetFilterBar = true;

			if ( isGenderPage ) {
				if( genders[0] != curCat ) {
					curCat = genders[0];
					cats = [];
					colors = [];
					$('#shop-current-cat').val(curCat)
				}
			}

			$.ajax({
				url: awMoot.ajax_url,
				type: 'POST',
				data: {
					action: 'aw-get-product-filter-bar',
					colors: colors,
					cats: cats,
					subcats: subCats,
					currentcat: curCat,
					genders:genders,
				},
				success: function (response) {
					$('#new-aw-filters').html(response)
					$('#new-aw-filters').removeClass('disabled')
					// $('.product_title.entry-title.heading-title').text(response.data)
				},
				complete: function (xhr, textStatus) {
					if (textStatus == 'error') {
						alert("Error Title");
					}
					ajaxGetFilterBar = false;
				}
			});
		}
	}

	function getFilterData( colors, cats, subCats, curCat, genders, isGenderPage ) {

		if (ajaxFiltering == false) {
			ajaxFiltering = true;
			archivefiltersHolder.addClass('disabled');
			productGrid.css('opacity', '0');

			if ( isGenderPage ) {
				if( genders[0] != curCat ) {
					curCat = genders[0];
					cats = [];
					colors = [];
					$('#shop-current-cat').val(curCat)
				}

				if( cats.length == 1 && cats[0] == curCat ) {
					cats = []
				}

			}

			$.ajax({
				url: awMoot.ajax_url,
				type: 'POST',
				data: {
					action: 'aw-get-products-by-filter',
					color: colors,
					cat: cats,
					subcats: subCats,
					currentcat: curCat,
				},
				success: function (response) {
					$('#cat-filter .res-count').html('');
					var catText = cats.join(',');
					var subCatText = subCats.join(',');
					var colorText = colors.join(',');

					if ( isGenderPage ) {
						// 1891 : boy
						// 1912 : girl
						if (genders[0] == 1891 ) {
							domain = '/product-category/boys/'
						} else if (genders[0] == 1912) {
							domain = '/product-category/girls/'
						} else {
							domain = ""
						}

						let cText = catText.replace( curCat+',','').replace( curCat,'');

							window.history.pushState("", "", domain + '?cat_ids=' + cText + '&subcat_ids=' + subCatText + '&color=' + colorText + '');
						// switch url for boy or girl
						// if ( cats.length > 0 && $subcats.length > 0 && colors.length > 0 ) {
							
						// } else if ( cats.length > 0 ) {
						// 	window.history.pushState("", "", domain + '?cat_ids=' + catText + '');
						// } else if ( colors.length > 0 ) {
						// 	window.history.pushState("", "", domain + '?color=' + colorText);
						// } else {
						// 	window.history.pushState("", "", domain);
						// }
					} else {
						window.history.pushState("", "", '?cat_ids=' + catText + '&subcat_ids=' + subCatText + '&color=' + colorText + '');
						// if ( cats.length > 0 && colors.length > 0 ) {
						// 	window.history.pushState("", "", '?cat_ids=' + catText + '&color=' + colorText + '');
						// } else if ( cats.length > 0 ) {
						// 	window.history.pushState("", "", '?cat_ids=' + catText + '');
						// } else if ( colors.length > 0 ) {
						// 	window.history.pushState("", "", '?color=' + colorText);
						// } else {
						// 	window.history.pushState("", "", location.pathname);
						// }
					}

					productGrid.html(response);

					var _totalPost = $('#cat-total-prod').val();
					$('#cat-filter .res-count').html( _totalPost + ' found');

				},
				complete: function (xhr, textStatus) {

					if (textStatus == 'error') {
						alert("No Products, please try again.");
					}
					archivefiltersHolder.removeClass('disabled');
					productGrid.css('opacity', '1');
					ajaxFiltering = false;
					resetNiceScroll()
				}
			});
		}

	}

	$(document).on( 'click', '.bar-clear-filter', function(e) {
		e.preventDefault();
		window.location = window.location.href.split("?")[0];
	} )



})(jQuery);
