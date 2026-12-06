(function($) {
	var importing = false;

	// import category and school
	$('#aw-eskilmo-category-import').on( 'click', function(e){
		if ( importing == false ) {
			importing = true;
			$.ajax({
			    url: awEskimo.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-import-eskimo-category'
			    },
			    success: function( response ) {
			    	console.log( 'test' );
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Import, please try again.");
			    	} else {
			    		alert("Import Category Done");
			    	}
			    	importing = false;
				}
			});	
		}
	})

	$('#aw-eskilmo-product-import-full').on( 'click', function(e){
		if ( importing == false ) {
			importing = true;
			$.ajax({
			    url: awEskimo.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-import-eskimo-product-full'
			    },
			    success: function( response ) {
			    	console.log( 'test' );
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Import, please try again.");
			    	} else {
			    		alert("Import Products Done");
			    	}
			    	importing = false;
				}
			});	
		}
	})

	$('#aw-eskilmo-product-import').on( 'click', function(e){
		if ( importing == false ) {
			importing = true;
			$.ajax({
			    url: awEskimo.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-import-eskimo-product'
			    },
			    success: function( response ) {
			    	console.log( 'test' );
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Import, please try again.");
			    	} else {
			    		alert("Import Products Done");
			    	}
			    	importing = false;
				}
			});	
		}
	})

	$('#aw-eskilmo-product-update').on( 'click', function(e){
		if ( importing == false ) {
			importing = true;
			$.ajax({
			    url: awEskimo.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-update-eskimo-product'
			    },
			    success: function( response ) {
			    	console.log( 'test' );
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Import, please try again.");
			    	} else {
			    		alert("Import Products Done");
			    	}
			    	importing = false;
				}
			});	
		}
	})

	$('#aw-eskilmo-image-import').on( 'click', function(e){
		if ( importing == false ) {
			importing = true;
			$.ajax({
			    url: awEskimo.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-import-eskimo-image'
			    },
			    success: function( response ) {
			    	console.log( 'test' );
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Import, please try again.");
			    	} else {
			    		alert("Import Products Done");
			    	}
			    	importing = false;
				}
			});	
		}
	})


	$('#aw-eskilmo-pd-fix').on( 'click', function(e){
		if ( importing == false ) {
			importing = true;
			var identifiers = [];
			var _list = $('#missing_identifier_list').find( 'li' );
			if ( _list.length > 0 ) {
				$.each( _list, function(i,e) {
					identifiers.push( $(e).data('identifier') );
				})
			}
			if ( identifiers.length > 0 ) {
				$.ajax({
				    url: awEskimo.ajax_url,
				    type: 'POST',
				    data: {
				        action: 'aw-import-eskimo-pd-fix',
				        identifiers: identifiers
				    },
				    success: function( response ) {
				    	console.log( 'test' );
				    	// location.reload();
				    },
				    complete: function(xhr, textStatus) {
				    	if ( textStatus == 'error' ) {
				    		alert("Unable to Import, please try again.");
				    	} else {
				    		alert("Updated");
				    	}
				    	importing = false;
					}
				});	
			} else {
				alert( 'Empty List' );
				importing = false;
			}


		}
	})

	$('#aw-eskilmo-sc-fix').on( 'click', function(e){
		if ( importing == false ) {
			importing = true;
			$.ajax({
			    url: awEskimo.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-import-eskimo-sc-fix',
			    },
			    success: function( response ) {
			    	console.log( 'test' );
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Import, please try again.");
			    	} else {
			    		alert("Updated");
			    	}
			    	importing = false;
				}
			});	
		}
	})

	$('#aw-eskilmo-sc-update').on( 'click', function(e){
		if ( importing == false ) {
			importing = true;
			$.ajax({
			    url: awEskimo.ajax_url,
			    type: 'POST',
			    data: {
			        action: 'aw-import-eskimo-sc-update',
			    },
			    success: function( response ) {
			    	console.log( 'test' );
			    },
			    complete: function(xhr, textStatus) {
			    	if ( textStatus == 'error' ) {
			    		alert("Unable to Import, please try again.");
			    	} else {
			    		alert("Updated");
			    	}
			    	importing = false;
				}
			});	
		}
	})

})(jQuery);