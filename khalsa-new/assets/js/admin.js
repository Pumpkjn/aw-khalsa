(function($) {

	// chosen js
	var school = $('#aw-school');
	if ( school ) {
		school.chosen({width: "95%"});
	}

	var manufacture = $('#aw-manufacture');
	if ( manufacture ) {
		manufacture.chosen({width: "95%"});
	}

	var sizingGuides = $('#aw-guide');
	if ( sizingGuides ) {
		sizingGuides.chosen({width: "95%"});
	}

	var sizingCat = $('#aw-sizing-cat');
	if ( sizingCat ) {
		sizingCat.chosen({width: "95%"});
	}

	var schoolFilterSelect = $('.school-filters');
	if ( schoolFilterSelect ) {
		schoolFilterSelect.chosen({width: "95%"});
	}

	var year_groups = $('.year-groups');
	if ( year_groups ) {
		year_groups.chosen({width: "95%"});
	}

	var additionProds = $('.addition-prods');
	if ( additionProds ) {
		additionProds.chosen({width: "95%"});
	}
	var freeSchool = $('.free-schools');
	if ( freeSchool ) {
		freeSchool.chosen({width: "95%"});
	}

	// var termSliders = $('#term-sliders');
	// if ( termSliders ) {
	// 	termSliders.chosen({width: "95%"});
	// }

	var defaultWooCat = $('#default-woo-cat');
	if ( defaultWooCat ) {
		defaultWooCat.chosen({width: "95%"});
	}

	var gridWooCat = $('#grid-woo-cat');
	if ( gridWooCat ) {
		gridWooCat.chosen({width: "95%"});
	}

	var catAdditinalProd = $('#cat-additional-prod');
	if ( catAdditinalProd ) {
		catAdditinalProd.chosen({width: "95%"});
	}

	// var schoolInclude = $('#school_include');
	// if ( schoolInclude ) {
	// 	schoolInclude.chosen({width: "95%"});
	// }

	

	// import sizing guide
	var importing = false;
	$('#aw-sizing-import').on( 'click', function(e){
		if ( importing == false ) {
			importing = true;
			$.ajax({
			    url: awMoot.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-import-sizing-guide'
			    },
			    success: function( response ) {
		    		alert("Import Done");
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Import, please try again.");
			    	}
			    	importing = false;
				}
			});	
		}
	})

	// manufacturer
	function openCity(evt, cityName) {
	  var i, tabcontent, tablinks;
	  tabcontent = document.getElementsByClassName("tabcontent");
	  for (i = 0; i < tabcontent.length; i++) {
	    tabcontent[i].style.display = "none";
	  }
	  tablinks = document.getElementsByClassName("tablinks");
	  for (i = 0; i < tablinks.length; i++) {
	    tablinks[i].className = tablinks[i].className.replace(" active", "");
	  }
	  document.getElementById(cityName).style.display = "block";
	  evt.currentTarget.className += " active";
	}


	// create new size guide
	var isCreating = false;
	$('#manufacture-add-size-guide').on( 'click', function(e){
		e.preventDefault();
		if ( isCreating == false ) {
			isCreating = true;
			var t = $(this);
			var type = $('#manufacture-type').val();
			var postID = t.data('postid');
			$.ajax({
			    url: awMoot.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-create-sizing-guide',
			        postID: postID,
			        type: type,
			    },
			    success: function( response ) {
			    	location.reload();
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Create, please try again.");
			    	}
			    	importing = false;
				}
			});
		}
	} )

	// create guide
	var tablinks = $('.tablinks ');
	var tabcontents = $('.tabcontent');
	$(document).on( 'click', '.aw-size-list .tablinks', function(e){
		e.preventDefault();
		var t = $(this);
		$.each( tablinks, function(i,e){
			$(e).removeClass('active');
		} )
		$.each( tabcontents, function(i,e){
			$(e).removeClass('active');
		} )

		t.addClass('active');
		var _tabcontent = t.data('tab');
		$('#'+_tabcontent).addClass('active');
	})


	// save guide
	var isSaving = false
	$(document).on( 'click', '.guide-save', function(e){
		if ( isSaving == false ) {
			isSaving = true;
			var t = $(this);
			var guideID = t.data('guide');
			var tab = $('#tab-'+guideID);
			var display_name = tab.find('.guide-display-name').val();
			var imgURL = tab.find('.guide-img-link').val();
			var htm = tab.find('.guide-htm').val()
			var chart = tab.find('.guide-chart').val()
			var carring = tab.find('.guide-carring').val()
			$.ajax({
			    url: awMoot.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-save-sizing-guide',
			        guideID: guideID,
			        display_name: display_name,
			        imgURL: imgURL,
			        htm: htm,
			        chart: chart,
			        carring: carring,
			    },
			    success: function( response ) {
			    	alert( 'Saved!' );
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Create, please try again.");
			    	}
			    	isSaving = false;
				}
			});
		}
	} )


	// delete guide
	var isDeleting = false
	$(document).on( 'click', '.guide-delete', function(e){
		if ( isDeleting == false ) {
			isDeleting = true;
			var t = $(this);
			var manufacturerID = t.data('manufacturer');
			var guideID = t.data('guide');
			$.ajax({
			    url: awMoot.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-delete-sizing-guide',
			        guideID: guideID,
			        manufacturerID: manufacturerID,
			    },
			    success: function( response ) {
			    	location.reload();
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Create, please try again.");
			    	}
			    	isDeleting = false;
				}
			});

		}
	} )


	// product sortable
	var removed = [];
	$(document).on( 'click', '.delete-prod',function(e){
		var t = $(this);
		var id = t.parent().data('id');
		t.parent().remove();
		removed.push( id );
	} )

	$('.school-prod-list').sortable();
	var isOrderSaving = false;
	$(document).on( 'click', '.save-prod-order', function(e){
		e.preventDefault();
		var t = $(this);
		if ( isOrderSaving == false ) {
			isOrderSaving = true;
			var school = t.data('school');
			var list = t.parent().find('.sort-prod');
			var listArr = [];
			$( list ).each( function(i,e){
				listArr.push( $(e).data('id') );
			})

			$.ajax({
			    url: awMoot.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-school-order-saving',
			        school: school,
			        listArr: listArr,
			        removed: removed,
			    },
			    success: function( response ) {
			    	location.reload();
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Create, please try again.");
			    	}
			    	isOrderSaving = false;
				}
			});
		}
	})

	// var scUserExporting = false;
	// $('#user-export').on( 'click', function(e){
	// 	if ( scUserExporting == false ) {
	// 		scUserExporting = true;
	// 		var t = $(this);
	// 		var school = t.data('school');
	// 		$.ajax({
	// 		    url: awMoot.ajax_url,
	// 		    type: 'POST',
	// 		    data: {
	// 		        action: 'aw-sc-export-user',
	// 		    },
	// 		    success: function( response ) {
	// 	    		alert("Export Done");
	// 		    },
	// 		    complete: function(xhr, textStatus) {
	// 		    	if ( textStatus == 'error' ) {
	// 		    		alert("Unable to Import, please try again.");
	// 		    	}
	// 		    	scUserExporting = false;
	// 			}
	// 		});	
	// 	}
	// })

	
	// var exporting = false;
	// $('#aw-user-export').on( 'click', function(e){
	// 	if ( exporting == false ) {
	// 		exporting = true;
	// 		$.ajax({
	// 		    url: awMoot.ajax_url,
	// 		    type: 'POST',
	// 		    data: {
	// 		        action: 'aw-export-user'
	// 		    },
	// 		    success: function( response ) {
	// 	    		alert("Export Done");
	// 		    },
	// 		    complete: function(xhr, textStatus) {
	// 		    	if ( textStatus == 'error' ) {
	// 		    		alert("Unable to Import, please try again.");
	// 		    	}
	// 		    	exporting = false;
	// 			}
	// 		});	
	// 	}
	// })


	$(document).on( 'click','.fast-swicht-odsts', function(e){
		e.preventDefault();
		var t = $(this);
		var orderid = t.data('orderid');
		var status = t.data('status');
		$.ajax({
			url: awMoot.ajax_url,
			type: 'POST',
			data: {
				action: 'aw-switch-order-status',
				orderid: orderid,
				status:status,
			},
			success: function( response ) {
				location.reload();
			},
			complete: function(xhr, textStatus) {
				if ( textStatus == 'error' ) {
					alert("Unable to Create, please try again.");
				}
				isSaving = false;
			}
		});
	} )

})(jQuery);