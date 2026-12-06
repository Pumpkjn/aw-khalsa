(function($) {
	console.log( 'Create Child Figure based on their measure, draw by pixel' );
	console.log( '1cm = 2px' );

	// options.stageWidth          = options.hasOwnProperty('stageWidth') ? options.stageWidth : 1920;

	// add awChildFigure
	let awChildFigure = function() {
		this.self = this;
	};

	awChildFigure.prototype.defaultMeasureParam = function() {
		var measureParam = {
				inches: {
					type: 'inches',
					height: {
						min: 44.5,
						max: 69.5
					},
					neck: {
						min: 4.0,
						max: 17.5
					},
					chest: {
						min: 20.0,
						max: 80.0
					},
					waist: {
						min: 15.0,
						max: 70.0
					},
					arm: {
						min: 15.0,
						max: 50.0
					},
					leg: {
						min: 15.0,
						max: 50.0
					},
					shoe: {
						min: 1.0,
						max: 15.0,
					},
					convert: function( value ) {
						return value/2.54;
					}
				},
				cm: {
					type: 'cm',
					height: {
						min: 112.5,
						max: 172.5
					},
					neck: {
						min: 10.0,
						max: 45.5
					},
					chest: {
						min: 51.0,
						max: 203.0
					},
					waist: {
						min: 38.5,
						max: 177.5
					},
					arm: {
						min: 38.5,
						max: 127.0
					},
					leg: {
						min: 38.5,
						max: 127.0
					},
					shoe: {
						min: 1.0,
						max: 15.0,
					},
					convert: function( value ) {
						return value*2.54;
					}
				}
			}

		this.measureParam = measureParam;
	}


	awChildFigure.prototype.init = function( canvasContainer, canvasWrap, infoWrap, width, height ) {
		var _cv = $('#'+ canvasContainer);
		var _info = $('.'+infoWrap);

		var containerWidth = _cv.get(0).offsetWidth;
		var containerHeight = _cv.get(0).offsetHeight;

		var _bg_color = '#F7F8F8';
		if ( awSizing.is_page_sizing ) {
			_bg_color = '#fff';
		}

		var canvas = new fabric.Canvas(canvasWrap, {
			isDrawingMode: false,
			backgroundColor: _bg_color,
			width: containerWidth,
			height: 450,
			selection: false,
			originX:'center',
			// originY:'center',
		});

		var measureType = _info.find('#measure-type').val();

		this.canvas = canvas;
		this.infoWrap = _info;
		this.measureType = measureType;


		var options = new Object();
		var gender = _info.find('#child-gender').val();
		var height = _info.find('#real-height').val();
		var neck = _info.find('#real-neck').val();
		var chest = _info.find('#real-chest').val();
		var arm = _info.find('#real-arm').val();
		var waist = _info.find('#real-waist').val();
		var leg = _info.find('#real-leg').val();
		var shoe = _info.find('#child-shoe').val();

		
		if ( !gender ) {
			gender = 'boy';
		}

		options.gender = gender;
		options.height = height;
		options.neck = neck;
		options.chest = chest;
		options.waist = waist;
		options.arm = arm;
		options.leg = leg;
		options.shoe = shoe;



		this.defaultMeasureParam();
		// First Load Draw Figure
		this.onCanvasDisplay( options );

		// When variable change
		this.onMeasureTypeChange();
		this.onMeasureChange( options );
	}

	// First Load
	awChildFigure.prototype.onCanvasDisplay = function( options ) {
		this.prepareGuideLine( this.measureType );
		// send 
		var ms = this.convertMeasurement( options );
		options.ms = ms;
		this.loadFigure( options );
		this.drawMeasureLine( this.measureType, options );
		this.measureDisplay();
	}

	awChildFigure.prototype.prepareGuideLine = function( measureType ) {
		var	canvas = this.canvas;
		switch( measureType ) {
		case 'cm':
			var grid = 25;
			for (var j = 0; j < ( 450 / grid); j++) {
				if ( j == 8 ) {
					// canvas.add(new fabric.Line([ 25, ( j * grid ) + 49, 450, ( j * grid ) + 49], { stroke: '#000', selectable: false, namedImage:"gridLine", evented: false }));

					if ( Math.floor( (450 - 49 - ( j*grid))/2 ) % grid == 0 ) {
						canvas.add(new fabric.Text( Math.floor( (450 - 49 - ( j*grid))/2 ).toString() ,{top: ( j * grid ) + 36, left: 5, fontSize: 10, selectable: false, evented: false, namedImage:"gridText" }));
					}


					canvas.add(new fabric.Line([ 40, ( j * grid ) + 49, 450, ( j * grid ) + 49], { stroke: '#EF5F3D', selectable: false, namedImage:"gridLine", evented: false }));
				} else {
					canvas.add(new fabric.Line([ 40, ( j * grid ) + 49, 450, ( j * grid ) + 49], { stroke: '#EF5F3D', selectable: false, namedImage:"gridLine", evented: false }));

					if ( Math.floor( (450 - 49 - ( j*grid))/2 ) % grid == 0 ) {
					// math : ( canvas height - 49( padding ) - j*grid ) then /2 to convert to CM
						canvas.add(new fabric.Text( Math.floor( (450 - 49 - ( j*grid))/2 ).toString() ,{top: ( j * grid ) + 36, left: 5, fontSize: 10, selectable: false, evented: false, namedImage:"gridText" }));
					}
					// canvas.add(new fabric.Text( 'Test' ,{top: ( j * grid ) + 49, left: 0, fontSize: 13 }))
				}
			}
			
			canvas.add( new fabric.Line([ 25, 460, 25, 40], { stroke: '#D0D2D3', strokeWidth: 4, selectable: false, namedImage:"gridLine", evented: false }))
			break;
		case 'inches':
			var grid = 25;
				for (var j = 0; j < ( 450 / grid); j++) {
					if ( j == 8 ) {
						// canvas.add(new fabric.Line([ 25, ( j * grid ) + 49, 450, ( j * grid ) + 49], { stroke: '#000', selectable: false, namedImage:"gridLine", evented: false, }));
						var cm = (450 - 49 - ( j*grid))/2 ;
						if ( Math.floor( (450 - 49 - ( j*grid))/2 ) % grid == 0 ) {
							canvas.add(new fabric.Text( '39.6' ,{top: ( j * grid ) + 36, left: 5, fontSize: 10, selectable: false, evented: false, namedImage:"gridText" }));
						}
						canvas.add(new fabric.Line([ 40, ( j * grid ) + 49, 450, ( j * grid ) + 49], { stroke: '#EF5F3D', selectable: false, namedImage:"gridLine", evented: false }));
					} else {
						canvas.add(new fabric.Line([ 40, ( j * grid ) + 49, 450, ( j * grid ) + 49], { stroke: '#EF5F3D', selectable: false, namedImage:"gridLine", evented: false }));
						// canvas.add(new fabric.Line([ 0, ( j * grid ) + 49, 25, ( j * grid ) + 49], { stroke: '#ccc', selectable: false, namedImage:"gridLine", evented: false }));
						var cm = (450 - 49 - ( j*grid))/2 ;
						if ( Math.floor( (450 - 49 - ( j*grid))/2 ) % grid == 0 ) {
							canvas.add(new fabric.Text( this.cmToIN(cm).toString() ,{top: ( j * grid ) + 36, left: 5, fontSize: 10, selectable: false, evented: false, namedImage:"gridText" }));
						}

					}
				}
				canvas.add( new fabric.Line([ 25, 460, 25, 40], { stroke: '#D0D2D3', strokeWidth: 4, selectable: false, namedImage:"gridLine", evented: false }))
			break;
		  default:
		}

		canvas.forEachObject(function(object){
		if ( object.namedImage == "gridLine" ) {
				canvas.sendToBack(object);
			}
		})

	}

	awChildFigure.prototype.convertMeasurement = function( options ) {
		// options = this.options;
		var ms = new Object();

		ms.height = this.cmToPixel( options.height );
		ms.neck = this.cmToPixel( options.neck );
		ms.chest = this.cmToPixel( options.chest );
		ms.waist = this.cmToPixel( options.waist );
		ms.arm = this.cmToPixel( options.arm );
		ms.leg = this.cmToPixel( options.leg );
		ms.shoe = this.cmToPixel( options.shoe );

		// this.options.ms = ms;
		return ms;
	}

	awChildFigure.prototype.loadFigure = function( options ) {

		canvas = this.canvas;
		parts = this.prepareImage( options );

		var ms = options.ms;

		var width,centerX;
		var height = ms.height;
		var head = ms.head;
		var neck = ms.neck;
		var chest = ms.chest;
		var waist = ms.waist;
		var legH = ms.leg;
		var armH = ms.arm;
		var shoeH = 20;

		var chestW = this.sizeConverse( chest );
		var waistW = this.sizeConverse( waist );

		centerX = canvas.width/2;

		var width = Math.max( chest, waist );
		var largest;
		if ( width == chest ) {
			largest = 'chest';
		} else if ( width == waist ) {
			largest = 'waist';
		} else {
			largest = 'chest';
		}

		// Draw Foot
		var footRPart = new fabric.Image.fromURL( parts.footR , function(img) {
			switch( largest ) {
				case 'chest':
					img.set({
					top: 449 - shoeH,
					left: centerX - ( waistW/4 ) - ( waistW/60 ), // Default chest/2
					scaleY: shoeH / img.height,
					scaleX: (waistW/3.2) / img.width,
					originX: 'center',
					selectable: false,
					evented: false,
				});
				break;
				case 'waist':
				img.set({
					top: 449 - shoeH,
					left: centerX - ( waistW/4 ) - ( waistW/60 ), // Default chest/2
					scaleY: shoeH / img.height,
					scaleX: (waistW/3.2) / img.width,
					originX: 'center',
					selectable: false,
					evented: false,
				});
			
				break;
			}
			canvas.add(img);
		});

		var footLPart = new fabric.Image.fromURL( parts.footL , function(img) {
			img.set({
				top: 449 - shoeH,
				left: centerX + ( waistW/4 ) + ( waistW/60 ), // Default chest/2
				scaleY: shoeH / img.height,
				scaleX: (waistW/3.2) / img.width,
				originX: 'center',
				selectable: false,
				evented: false,
			});
			canvas.add(img);
		});

		// Draw legs
		var legRPart = new fabric.Image.fromURL( parts.legR , function(img) {
			switch( largest ) {
				case 'chest':
					img.set({
						top: 449 - shoeH - legH,
						left: centerX - ( waistW/4 ) - ( waistW/60 ), // Default chest/2
						scaleY: legH / img.height,
						scaleX: (chestW/2.2) / img.width,
						originX: 'center',
						selectable: false,
						evented: false,
					});
				break;
				case 'waist':
					img.set({
						top: 449 - shoeH - legH,
						left: centerX - ( waistW/4 ) - ( waistW/60 ), // Default chest/2
						scaleY: legH / img.height,
						scaleX: (waistW/2.2) / img.width,
						originX: 'center',
						selectable: false,
						evented: false,
					});
				break;
			}
			canvas.add(img);
			
		});

		var legLPart = new fabric.Image.fromURL( parts.legL , function(img) {
			switch( largest ) {
				case 'chest':
					img.set({
						top: 449 - shoeH - legH ,
						left: centerX + ( waistW/4 ) + ( waistW/60 ), // Default chest/2
						scaleY: legH / img.height,
						scaleX: (chestW/2.2) / img.width,
						originX: 'center',
						selectable: false,
						evented: false,
					});
				break;
				case 'waist':
					img.set({
						top: 449 - shoeH - legH ,
						left: centerX + ( waistW/4 ) + ( waistW/60 ), // Default chest/2
						scaleY: legH / img.height,
						scaleX: (waistW/2.2) / img.width,
						originX: 'center',
						selectable: false,
						evented: false,
					});
				break;
			}
			canvas.add(img);
		});

		// cal culate upper part : hips-waist = 20%, waist-chest = 50%, neck = 5%, head = 25%
		var upperPart = height - ( shoeH + legH );

		var hipToWaist = upperPart*18/100;
		var waistToLowerChest = upperPart*26/100;
		var ToUpperChest = upperPart*26/100;
		var neckHeight = upperPart*5/100;
		var headHeight = upperPart*25/100;
		switch( largest ) {
			case 'chest':
				wScaleX = chestW;
				lcScaleX = chestW;
				cScaleX = chestW;
			break;
			case 'waist':
				wScaleX = waistW;
				lcScaleX = waistW;
				cScaleX = waistW;
			break;
		}

		// draw waist
		var waistPart = new fabric.Image.fromURL( parts.waist , function(img) {
			
			img.set({
				scaleY: hipToWaist / img.height,
				scaleX: wScaleX / img.width,
				selectable: false,
				evented: false,
			});

			var waistParttern = new fabric.StaticCanvas(null, {enableRetinaScaling: false});
			waistParttern.add(img);
			waistParttern.renderAll();
			var wPattern = new fabric.Pattern({
			  source: function() {
				waistParttern.setDimensions({
				  // width: img.getScaledWidth()+0,
				  // height: img.getScaledHeight()+0,
				});
				waistParttern.renderAll();
				return waistParttern.getElement();
			  },
			  repeat: 'no-repeat'
			});

			switch( largest ) {
				case 'chest':
					if ( chest == waist ) {
						waistPart = new fabric.Polygon([
							{x: -(waistW/2), y: (hipToWaist/2)},
							{x: (waistW/2), y: (hipToWaist/2)},
							{x: (waistW/2), y: -(hipToWaist/2)},
							{x: -(waistW/2), y: -(hipToWaist/2)} ],
							{
							top: 449 - shoeH - legH - hipToWaist,
							originX: 'center',
							left: centerX,
							fill: wPattern,
							objectCaching: false,
							namedImage: 'waist',
							selectable:false,
							evented:false,
							}
						);
					} else {
						waistPart = new fabric.Polygon([
							{x: -(chestW/2.2), y: (hipToWaist/2)},
							{x: (chestW/2.2), y: (hipToWaist/2)},
							{x: (chestW/2), y: -(hipToWaist/2)},
							{x: -(chestW/2), y: -(hipToWaist/2)} ],
							{
							top: 449 - shoeH - legH - hipToWaist,
							originX: 'center',
							left: centerX,
							fill: wPattern,
							objectCaching: false,
							namedImage: 'waist',
							selectable:false,
							evented:false,
							}
						);
					}
				break;
				case 'waist':
					waistPart = new fabric.Polygon([
						{x: -(waistW/2), y: (hipToWaist/2)},
						{x: (waistW/2), y: (hipToWaist/2)},
						{x: (waistW/2), y: -(hipToWaist/2)},
						{x: -(waistW/2), y: -(hipToWaist/2)} ],
						{
						top: 449 - shoeH - legH - hipToWaist,
						originX: 'center',
						left: centerX,
						fill: wPattern,
						objectCaching: false,
						namedImage: 'waist',
						selectable:false,
						evented:false,
						}
					);
				break;
			}

			canvas.add(waistPart);
			// canvas.sendToBack(waistPart);
		});


		// draw Waist blackline
		var waisttLine = new fabric.Line([ centerX - wScaleX/2 + 2, 449 - shoeH - legH - hipToWaist  , centerX + wScaleX/2 - 2 , 449 - shoeH - legH - hipToWaist ], { stroke: '#000', selectable: true, evented: true })
		canvas.add(waisttLine);
		// canvas.sendToBack(waisttLine);

		// draw waist to chest in side a polygon

		var lowerChestPart = new fabric.Image.fromURL( parts.lowerChest , function(img) {
			img.set({
				scaleY: waistToLowerChest / img.height,
				scaleX: lcScaleX / img.width,
				selectable: false,
				evented: false,
				left: 0,
				// top: -(waistToLowerChest/2)
			});
			img.setCoords();
			var lowerChestParttern = new fabric.StaticCanvas(null, {enableRetinaScaling: false});
			lowerChestParttern.add(img);
			lowerChestParttern.renderAll();
			var cPattern = new fabric.Pattern({
				source: function() {
				// lowerChestParttern.setDimensions({
				//   width: img.height,
				//   height: img.width,
				// });
				lowerChestParttern.renderAll();
				return lowerChestParttern.getElement();
				},
				repeat: 'no-repeat',
				originX: 'center',
			});

			switch( largest ) {
				case 'chest':
					lowerChestPart = new fabric.Polygon([
						{x: -(chestW/2), y: (waistToLowerChest/2)},
						{x: (chestW/2), y: (waistToLowerChest/2)},
						{x: (chestW/2), y: -(waistToLowerChest/2)},
						{x: -(chestW/2), y: -(waistToLowerChest/2)} ],
						{
						top: 449 - shoeH - legH - hipToWaist - waistToLowerChest,
						originX: 'center',
						left: centerX,
						fill: cPattern,
						objectCaching: false,
						namedImage: 'chest',
						selectable: false,
						evented: false,
						}
					);
				break;
				case 'waist':
					lowerChestPart = new fabric.Polygon([
						{x: -(waistW/2), y: (waistToLowerChest/2)},
						{x: (waistW/2), y: (waistToLowerChest/2)},
						{x: (waistW/2), y: -(waistToLowerChest/2)},
						{x: -(waistW/2), y: -(waistToLowerChest/2)} ],
						{
						top: 449 - shoeH - legH - hipToWaist - waistToLowerChest,
						originX: 'center',
						left: centerX,
						fill: cPattern,
						objectCaching: false,
						namedImage: 'chest',
						selectable: false,
						evented: false,
						}
					);
				break;
			}

			canvas.add(lowerChestPart);
			// canvas.sendToBack(lowerChestPart);
		});

		// draw Chest blackline
		var middleChesttLine = new fabric.Line([ centerX - cScaleX/2 + 2, 449 - shoeH - legH - hipToWaist - waistToLowerChest  , centerX + cScaleX/2 - 2 , 449 - shoeH - legH - hipToWaist - waistToLowerChest ], { stroke: '#000', selectable: true, evented: true })
		canvas.add(middleChesttLine);
		// canvas.sendToBack(middleChesttLine);

		// draw upperChest Part
		var upperChestPart = new fabric.Image.fromURL( parts.upperChest , function(img) {

			img.set({
				scaleY: ToUpperChest / img.height,
				scaleX: cScaleX / img.width,
				selectable: false,
				evented: false,
			});

			var upperChestParttern = new fabric.StaticCanvas(null, {enableRetinaScaling: false});
			upperChestParttern.add(img);
			upperChestParttern.renderAll();
			var cPattern = new fabric.Pattern({
			  source: function() {
				upperChestParttern.setDimensions({
				  // width: img.getScaledWidth() + 2,
				  // height: img.getScaledHeight() + 4,
				});
				upperChestParttern.renderAll();
				return upperChestParttern.getElement();
			  },
			  repeat: 'no-repeat'
			});

			switch( largest ) {
				case 'chest':
					upperChestPart = new fabric.Polygon([
						{x: -(chestW/2), y: (ToUpperChest/2)},
						{x: (chestW/2), y: (ToUpperChest/2)},
						{x: (chestW/2), y: -(ToUpperChest/2)},
						{x: -(chestW/2), y: -(ToUpperChest/2)} ],
						{
						top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest,
						originX: 'center',
						left: centerX,
						fill: cPattern,
						objectCaching: false,
						namedImage: 'chest',
						selectable: false,
						evented: false,
						}
					);
				break;
				case 'waist':
					upperChestPart = new fabric.Polygon([
						{x: -(waistW/2), y: (ToUpperChest/2)},
						{x: (waistW/2), y: (ToUpperChest/2)},
						{x: (chestW/2), y: -(ToUpperChest/2)},
						{x: -(chestW/2), y: -(ToUpperChest/2)} ],
						{
						top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest,
						originX: 'center',
						left: centerX,
						fill: cPattern,
						objectCaching: false,
						namedImage: 'chest',
						selectable: false,
						evented: false,
						}
					);
				break;
			}

			canvas.add(upperChestPart);
			// canvas.sendToBack(upperChestPart);
		});



		// // draw arms
		var armRPart = new fabric.Image.fromURL( parts.armR , function(img) {

			img.set({
				top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest + Math.ceil(height/armH),
				left: centerX - chestW + ( chestW*3/14 ),
				scaleY: armH / img.height,
				scaleX: (chestW/1.5) / img.width,
				originX: 'center',
				selectable: false,
				evented: false,
			});
			canvas.add(img);
			// canvas.sendToBack(img);
		});

		var armLPart = new fabric.Image.fromURL( parts.armL , function(img) {
			img.set({
				top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest + Math.ceil(height/armH),
				left: centerX + (chestW) - ( chestW*3/14 ),
				scaleY: armH / img.height,
				scaleX: (chestW/1.5) / img.width,
				originX: 'center',
				selectable: false,
				evented: false,
			});
			canvas.add(img);
			// canvas.sendToBack(img);
		});

		// draw Chest blackline
		var necktLine = new fabric.Line([ centerX - chestW/4, 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest  , centerX + chestW/4 , 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest ], { stroke: '#000', selectable: true, evented: true })
		canvas.add(necktLine);
		// canvas.sendToBack(necktLine);

		// draw neck
		
		var neckPart = new fabric.Image.fromURL( parts.neck , function(img) {
			img.set({
				top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest - neckHeight,
				left: centerX,
				scaleY: neckHeight / img.height,
				scaleX: (chestW/2)  / img.width,
				originX: 'center',
				selectable: false,
				evented: false,
			});
			canvas.add(img);
			// canvas.sendToBack(img);
		});


		// draw head

		var headPart = new fabric.Image.fromURL( parts.head , function(img) {
			img.set({
				top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest - neckHeight - headHeight,
				left: centerX,
				scaleY: headHeight / img.height,
				scaleX: (chestW*0.65) / img.width, // based on neck
				originX: 'center',
				selectable: false,
				evented: false,
			});
			canvas.add(img);
			// canvas.sendToBack(img);
		});


		canvas.renderAll();
	}

	awChildFigure.prototype.drawMeasureLine = function( measureType, options ) {
		var ms = options.ms;
		var centerX = canvas.width/2;
		var height = ms.height;
		var head = ms.head;
		var neck = ms.neck;
		var chest = ms.chest;
		var waist = ms.waist;
		var legH = ms.leg;
		var armH = ms.arm;
		var shoeH = 20;

		var chestW = this.sizeConverse( chest );
		var waistW = this.sizeConverse( waist );

		var upperPart = height - ( shoeH + legH );

		var hipToWaist = upperPart*18/100;
		var waistToLowerChest = upperPart*26/100;
		var ToUpperChest = upperPart*26/100;
		var neckHeight = upperPart*5/100;
		var headHeight = upperPart*25/100;

		switch( measureType ) {
			case 'cm':
				var heightText = 'Height: ' + options.height + ' cm';
				var neckText = 'Neck: ' + options.neck + ' cm';
				var chestText = 'Chest: ' + options.chest + ' cm';
				var waistText = 'Waist: ' + options.waist + ' cm';
				var legText = 'Leg height: ' + options.leg + ' cm';
				var armText = 'Arm length: ' + options.arm + ' cm';
				var shoeText = 'Shoe size: ' + options.shoe + ' UK';
			break;

			case 'inches':
				var heightText = 'Height: ' + this.cmToIN( options.height ) + '"';
				var neckText = 'Neck: ' + this.cmToIN( options.neck ) + '"';
				var chestText = 'Chest: ' + this.cmToIN( options.chest ) + '"';
				var waistText = 'Waist: ' + this.cmToIN( options.waist ) + '"';
				var legText = 'Leg height: ' + this.cmToIN( options.leg ) + '"';
				var armText = 'Arm length: ' + this.cmToIN( options.arm )+ '"';
				var shoeText = 'Shoe Size: ' + options.shoe + ' UK';
			break;
		}
		// draw height line
		var heightLineObject = new fabric.Line([ 110, 449 - ms.height , centerX , 449 - ms.height], { stroke: '#000', strokeDashArray: [5, 5], selectable: false, evented: false })

		var heightTextObject = new fabric.Text( heightText, { left: 50, top:  449 - ms.height - 5 , fill: '#fff', fontSize: 12, selectable: false, evented: false });

		fabric.Image.fromURL( awSizing.site_sts_uri +'/sizing/imgs/box-gray.png' , function(img) {
			img.set({
				width: 100,
				height: 25,
				left: 38,
				top: 449 - ms.height - 11,
			});
		   var heighImgGroup = new fabric.Group([img, heightTextObject]);
		   canvas.setBackgroundImage(heighImgGroup);

	   		var heightGroup = new fabric.Group([ heightLineObject, heighImgGroup ], {
				selectable: false,
				namedImage:"measureObject",
				evented: false,
				lockUniScaling: true,
				lockScalingX: true,
				lockScalingy: true,
				hasRotatingPoint: false,
			}
		);
		canvas.add(heightGroup);


		});



		// draw neck line elips inside neck
		var neckMeasureLine = new fabric.Line([ centerX, 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest - neckHeight , centerX + chestW , 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest - neckHeight], { stroke: '#000', strokeDashArray: [5, 5], selectable: false, evented: false })

		var neckTextObject = new fabric.Text( neckText, { left: centerX + chestW - 5, top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest - neckHeight - 5, fontSize: 12, fill: '#fff', selectable: false, evented: false });

		fabric.Image.fromURL( awSizing.site_sts_uri +'/sizing/imgs/box-gray.png' , function(img) {
			img.set({
				width: 100,
				height: 25,
				left: centerX + chestW - 20,
				top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest - neckHeight - 11,
			});
			var neckImgGroup = new fabric.Group([img, neckTextObject]);
			canvas.setBackgroundImage(neckImgGroup);


			var neckGroup = new fabric.Group([ neckMeasureLine, neckImgGroup ], {
					selectable: false,
					namedImage:"measureObject",
					evented: false,
					lockUniScaling: true,
					lockScalingX: true,
					lockScalingy: true,
					hasRotatingPoint: false,
				}
			);
			canvas.add(neckGroup);
		});
		// draw chest line

		var chestLineObject = new fabric.Line([ centerX, 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest, 40 , 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest ], { stroke: '#000', strokeDashArray: [5, 5], selectable: false, evented: false })


		var chestTextObject = new fabric.Text( chestText, { left: 58, top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest - 5, fontSize: 12, fill: '#fff', selectable: false, evented: false });


		fabric.Image.fromURL( awSizing.site_sts_uri +'/sizing/imgs/box-gray.png' , function(img) {
			img.set({
				width: 100,
				height: 25,
				left: 40,
				top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest - 11,
			});
			var chestImgGroup = new fabric.Group([img, chestTextObject]);
			canvas.setBackgroundImage(chestImgGroup);


			var chestGroup = new fabric.Group([ chestLineObject, chestImgGroup], {
				selectable: false,
				namedImage:"measureObject",
				evented: false,
				lockUniScaling: true,
				lockScalingX: true,
				lockScalingy: true,
				hasRotatingPoint: false,
			}
		);

			canvas.add(chestGroup);
		});

		// draw arm line

		var armLineObject = new fabric.Line([ centerX + chestW/2, 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest - 3, centerX + chestW + 0.25*chestW, 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest + armH ], { stroke: '#000', strokeDashArray: [5, 5], selectable: false, evented: false })


		var armTextObject = new fabric.Text( armText, { left: centerX + chestW + 15, top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest + armH/2 + 3, fontSize: 11, fill: '#fff', selectable: false, evented: false });

		fabric.Image.fromURL( awSizing.site_sts_uri +'/sizing/imgs/box-gray.png' , function(img) {
			img.set({
				width: 100,
				height: 25,
				left: centerX + chestW + 5,
				top: 449 - shoeH - legH - hipToWaist - waistToLowerChest - ToUpperChest + armH/2 - 3,
			});
			var armImgGroup = new fabric.Group([img, armTextObject]);
			canvas.setBackgroundImage(armImgGroup);


			var armGroup = new fabric.Group([ armLineObject, armImgGroup], {
					selectable: false,
					namedImage:"measureObject",
					evented: false,
					lockUniScaling: true,
					lockScalingX: true,
					lockScalingy: true,
					hasRotatingPoint: false,
				}
			);



			canvas.add(armGroup);
		});
		// // draw waist line

		var waistLineObject = new fabric.Line([ centerX, 449 - shoeH - legH - hipToWaist, 40 , 449 - shoeH - legH - hipToWaist ], { stroke: '#000', strokeDashArray: [5, 5], selectable: false, evented: false })


		var waistTextObject = new fabric.Text( waistText, { left: 58, top: 449 - shoeH - legH - hipToWaist - 5, fontSize: 12, fill: '#fff', selectable: false, evented: false });

		fabric.Image.fromURL( awSizing.site_sts_uri +'/sizing/imgs/box-gray.png' , function(img) {
			img.set({
				width: 100,
				height: 25,
				left: 40,
				top: 449 - shoeH - legH - hipToWaist - 11,
			});
			var waisttImgGroup = new fabric.Group([img, waistTextObject]);
			canvas.setBackgroundImage(waisttImgGroup);


			var waistGroup = new fabric.Group([ waistLineObject, waisttImgGroup], {
					selectable: false,
					namedImage:"measureObject",
					evented: false,
					lockUniScaling: true,
					lockScalingX: true,
					lockScalingy: true,
					hasRotatingPoint: false,
				}
			);

			canvas.add(waistGroup);
		});

		// draw leg line

		var legLineObject = new fabric.Line([ centerX + waistW/2, 449 - shoeH - legH, centerX + waistW/2 , 449 - shoeH ], { stroke: '#000', strokeDashArray: [5, 5], selectable: false, evented: false })


		var legTextObject = new fabric.Text( legText, { left: centerX + waistW/2 + 17, top: 449 - shoeH - legH/2 - 10, fontSize: 11, fill: '#fff', selectable: false, evented: false });

		fabric.Image.fromURL( awSizing.site_sts_uri +'/sizing/imgs/box-gray.png' , function(img) {
			img.set({
				width: 100,
				height: 25,
				left: centerX + waistW/2 + 8,
				top: 449 - shoeH - legH/2 - 16,
			});
			var legImgGroup = new fabric.Group([img, legTextObject]);
			canvas.setBackgroundImage(legImgGroup);
		
			var legGroup = new fabric.Group([ legLineObject, legImgGroup], {
					selectable: false,
					namedImage:"measureObject",
					evented: false,
					lockUniScaling: true,
					lockScalingX: true,
					lockScalingy: true,
					hasRotatingPoint: false,
				}
			);

			canvas.add(legGroup);
		});

		// draw foot size

		var shoeLineObject = new fabric.Line([ centerX + waistW/2, 449 - shoeH, centerX + waistW/2 , 449 - shoeH ], { stroke: '#000', strokeDashArray: [5, 5], selectable: false, evented: false })


		var shoeTextObject = new fabric.Text( shoeText, { left: centerX + waistW/2 + 12, top: 449 - shoeH + 2, fontSize: 11, fill: '#fff', selectable: false, evented: false });

		fabric.Image.fromURL( awSizing.site_sts_uri +'/sizing/imgs/box-gray.png' , function(img) {
			img.set({
				width: 100,
				height: 25,
				left: centerX + waistW/2 + 2,
				top: 449 - shoeH - 3,
			});
			var shoeImgGroup = new fabric.Group([img, shoeTextObject]);
			canvas.setBackgroundImage(shoeImgGroup);
			
			var shoeGroup = new fabric.Group([ shoeLineObject, shoeImgGroup], {
					selectable: false,
					namedImage:"measureShoeObject",
					evented: false,
					lockUniScaling: true,
					lockScalingX: true,
					lockScalingy: true,
					hasRotatingPoint: false,
				}
			);

			canvas.add(shoeGroup);
		});

	}

	awChildFigure.prototype.measureDisplay = function() {
		this.switchSlider( this.measureType, false );
		this.measurementDisplay( this.measureType );
	}

	awChildFigure.prototype.prepareImage = function( options ) {
		var path = awSizing.site_sts_uri +'/sizing/imgs/';
		switch( options.gender ) {
			case 'boy':
				path = path + '/boy/';
			break;
			case 'girl':
				path = path + '/girl/';
			break;
			  default:
		}

		imgs = new Object();

		imgs.head = path + 'head.png';
		imgs.neck = path + 'neck.png';
		imgs.upperChest = path + 'upper-chest.png';
		imgs.lowerChest = path + 'lower-chest.png';
		imgs.waist = path + 'waist.png';
		imgs.armL = path + 'arm-l.png';
		imgs.armR = path + 'arm-r.png';
		imgs.legL = path + 'leg-l.png';
		imgs.legR = path + 'leg-r.png';
		imgs.footL = path + 'foot-l.png';
		imgs.footR = path + 'foot-r.png';

		return imgs;

	}

	// draw rect cover img
	awChildFigure.prototype.imgRect = function( width, height ){
		var rect = new fabric.Rect({
			width: width,
			height: height,
			fill: 'rgba(0,0,0,0)',
			stroke: '#ccc',
			strokeWidth: 1,
			originX: 'center',
			selectable: false,
			evented: false,
			top: 450 - height,
			left: 450/2,
		});
		return rect;
	};

	awChildFigure.prototype.drawOImagebject = function( canvas, obj, img, width, height, type ) {
		var object = new fabric.Group([ obj, img ], {
		  left: 50,
		  top: 50,
		  namedImage: type,
		});
		canvas.add(object);
	}

	// Rerender when variable change
	awChildFigure.prototype.onMeasureTypeChange = function() {

		var self = this;
		infoWrap = this.infoWrap;
		var mSwitch = infoWrap.find('.switch-measure');
		mSwitch.on( 'change', function(e){

			_info = self.infoWrap;
			var options = new Object();
			var gender = _info.find('#child-gender').val();
			var height = _info.find('#real-height').val();
			var neck = _info.find('#real-neck').val();
			var chest = _info.find('#real-chest').val();
			var arm = _info.find('#real-arm').val();
			var waist = _info.find('#real-waist').val();
			var leg = _info.find('#real-leg').val();
			var shoe = _info.find('#child-shoe').val();

			if ( !gender ) {
				gender = 'boy';
			}

			options.gender = gender;
			options.height = height;
			options.neck = neck;
			options.chest = chest;
			options.waist = waist;
			options.arm = arm;
			options.leg = leg;
			options.shoe = shoe;

			var ms = self.convertMeasurement( options );
			options.ms = ms;

			var t = $(this);
			measureType = t.val()
			this.measureType = measureType;
			$('#measure-type.measure-type').val( measureType );

			self.switchSlider( measureType, true );
			self.measurementDisplay( measureType, options );
			self.reRenderFigure( measureType, options );
		} )

		
	}

	awChildFigure.prototype.switchSlider = function( measureType, onclick ) {
		var measureParam = this.measureParam;
		infoWrap = this.infoWrap;
		switch( measureType ) {
			case 'inches':
				var value = measureParam.inches;
			break;
			case 'cm':
				var value = measureParam.cm;
			break;
		}

		// infoWrap.find('span.measurement').html( '('+value.type+')' );

		if ( onclick ) {
			_curHeight = infoWrap.find('#child-height').val();
			_curNeck = infoWrap.find('#child-neck').val();
			_curChest = infoWrap.find('#child-chest').val();
			_curWaist = infoWrap.find('#child-waist').val();
			_curArm = infoWrap.find('#child-arm').val();
			_curLeg = infoWrap.find('#child-leg').val();

			infoWrap.find('#child-height').attr({ "max": value.height.max, "min": value.height.min }).val( value.convert( _curHeight ) );
			infoWrap.find('#child-neck').attr({ "max": value.neck.max, "min": value.neck.min }).val( value.convert( _curNeck ) );
			infoWrap.find('#child-chest').attr({ "max": value.chest.max, "min": value.chest.min }).val( value.convert( _curChest ) );
			infoWrap.find('#child-waist').attr({ "max": value.waist.max, "min": value.waist.min }).val( value.convert( _curWaist ) );
			infoWrap.find('#child-arm').attr({ "max": value.arm.max, "min": value.arm.min }).val( value.convert( _curArm ) );
			infoWrap.find('#child-leg').attr({ "max": value.leg.max, "min": value.leg.min }).val( value.convert( _curLeg ) );
		} else {

			_curHeight = infoWrap.find('#real-height').val();
			_curNeck = infoWrap.find('#real-neck').val();
			_curChest = infoWrap.find('#real-chest').val();
			_curWaist = infoWrap.find('#real-waist').val();
			_curArm = infoWrap.find('#real-arm').val();
			_curLeg = infoWrap.find('#real-leg').val();

			switch( measureType ) {
				case 'inches':
					infoWrap.find('#child-height').attr({ "max": value.height.max, "min": value.height.min }).val( value.convert( _curHeight ) );
					infoWrap.find('#child-neck').attr({ "max": value.neck.max, "min": value.neck.min }).val( value.convert( _curNeck ) );
					infoWrap.find('#child-chest').attr({ "max": value.chest.max, "min": value.chest.min }).val( value.convert( _curChest ) );
					infoWrap.find('#child-waist').attr({ "max": value.waist.max, "min": value.waist.min }).val( value.convert( _curWaist ) );
					infoWrap.find('#child-arm').attr({ "max": value.arm.max, "min": value.arm.min }).val( value.convert( _curArm ) );
					infoWrap.find('#child-leg').attr({ "max": value.leg.max, "min": value.leg.min }).val( value.convert( _curLeg ) );
				break;
				case 'cm':
					infoWrap.find('#child-height').attr({ "max": value.height.max, "min": value.height.min }).val( _curHeight );
					infoWrap.find('#child-neck').attr({ "max": value.neck.max, "min": value.neck.min }).val( _curNeck );
					infoWrap.find('#child-chest').attr({ "max": value.chest.max, "min": value.chest.min }).val( _curChest );
					infoWrap.find('#child-waist').attr({ "max": value.waist.max, "min": value.waist.min }).val( _curWaist );
					infoWrap.find('#child-arm').attr({ "max": value.arm.max, "min": value.arm.min }).val( _curArm );
					infoWrap.find('#child-leg').attr({ "max": value.leg.max, "min": value.leg.min }).val( _curLeg );
				break;
			}
			
		}
	}

	awChildFigure.prototype.measurementDisplay = function() {
		var measureType = this.measureType;
		var contents = infoWrap.find('.aw-measure');
		contents.each(function(){
			var t = $(this);
			var value = t.val();
			var min = t.attr('min');
			var max = t.attr('max');
			output = t.parent().find('.aw-measure-display');
			output.val(value);
			var percentage = (value-min)/(max-min)*100;
			var offset = 30;
			var offsetPixels = offset - (offset*2)/100*percentage;
			output.css('left', `calc(${percentage}% + ${offsetPixels}px)`);

		});
	}

	awChildFigure.prototype.reRenderFigure = function( measureType, options ) {
		canvas.forEachObject(function(object){
			if ( object.namedImage == "measureObject" || object.namedImage == "gridLine" ||  object.namedImage == "gridText" || object.namedImage == "measureShoeObject" ) {
				this.canvas.remove(object);
			}
		   
		})
		this.prepareGuideLine( measureType, options )
		this.drawMeasureLine( measureType, options );
	}

	awChildFigure.prototype.onMeasureChange = function() {
		var self = this;
		//Put value on top of slider
		var infoWrap = this.infoWrap;
		// Change Measure
		infoWrap.on( 'input', '.aw-measure', function(e){
			var t = $(this);
			var min = t.attr('min');
			var max = t.attr('max');
			var value = t.val();
			var output = t.parent().find('.aw-measure-display');
			output.val(value);
			var percentage = (value-min)/(max-min)*100;
			var offset = 30;
			var offsetPixels = offset - (offset*2)/100*percentage;
			output.css('left', `calc(${percentage}% + ${offsetPixels}px)`);


			var measureType = infoWrap.find('#measure-type').val();
			var realMeasure = t.parent().find('.real-measure');
			switch ( measureType ) {
				case 'cm':
					realMeasure.val( value );
				break;
				case 'inches':
					realMeasure.val( self.inToCM( value ) );
				break;
			}

			self.rerender( measureType );
		} )

		// Change Gender
		infoWrap.on( 'change', '#child-gender', function(e){
			// var t = $(this);
			var measureType = infoWrap.find('#measure-type').val();
			self.rerender( measureType );
		})


		// Change Shoe Size
		infoWrap.on('change', '#child-shoe', function(e){
			var t = $(this);
			var shoeText = t.val();
			canvas.forEachObject(function(object){
			if ( object.namedImage == "measureShoeObject" ) {
					object._objects[1].set({
						'text': 'Shoe Size: ' + shoeText + ' UK',
					});
				}
			})

			canvas.renderAll();
			
		})


		// reset
		infoWrap.on( 'click', '#clear-measure', function(e){
			e.preventDefault();
			self.switchSlider( 'cm' );

			canvas.forEachObject(function(object){
				if ( object.namedImage == "measureObject" || object.namedImage == "gridLine" ||  object.namedImage == "gridText" || object.namedImage == "measureShoeObject" ) {
					this.canvas.remove(object);
				}
			   
			})
			self.prepareGuideLine( 'cm' );

			self.setDefaultOption();
			self.measurementDisplay( 'cm' );
			self.rerender( 'cm' );
		})
	}

	awChildFigure.prototype.setDefaultOption = function() {

		$("#child-gender").val('');

		$('.inch-button').removeClass('active');
		$('.cm-button').addClass('active');

		$('#measure-type').val( 'cm' );
		
		$('#child-height').val( '115.5' ).change();
		$('#real-height').val( '115.5' ).change();

		$('#child-neck').val( '11.5' ).change();
		$('#real-neck').val( '11.5' ).change();

		$('#child-chest').val( '53.5' ).change();
		$('#real-chest').val( '53.5' ).change();

		$('#child-waist').val( '56' ).change();
		$('#real-waist').val( '56' ).change();

		$('#child-arm').val( '42' ).change();
		$('#real-arm').val( '42' ).change();

		$('#child-leg').val( '42' ).change();
		$('#real-leg').val( '42' ).change();

		$('#child-shoe').val( '3.5' ).change();
		$('#real-shoe').val( '3.5' ).change();
		// $('#child-height').trigger( 'change' );
		
	}

	awChildFigure.prototype.rerender = function( measureType ) {

		var options = new Object();
		var gender = $('#child-gender').val();
		var height = $('#real-height').val();
		var neck = $('#real-neck').val();
		var chest = $('#real-chest').val();
		var arm = $('#real-arm').val();
		var waist = $('#real-waist').val();
		var leg = $('#real-leg').val();
		var shoe = $('#child-shoe').val();

		if ( !gender ) {
			gender = 'boy';
		}

		options.gender = gender;
		options.height = height;
		options.neck = neck;
		options.chest = chest;
		options.waist = waist;
		options.arm = arm;
		options.leg = leg;
		options.shoe = shoe;

		var ms = this.convertMeasurement( options );
		options.ms = ms;

		this.removeFigure();
		this.loadFigure( options );
		this.drawMeasureLine( measureType, options );

	}

	awChildFigure.prototype.removeFigure = function() {
		canvas.forEachObject(function(object){
			if ( object.namedImage != "gridLine" &&  object.namedImage != "gridText" ) {
				this.canvas.remove(object);
			}
		   
		})
	}

	awChildFigure.prototype.cmToPixel = function( cm ) {
		return cm*2;
	}

	awChildFigure.prototype.inchesToPixel = function( inches ) {
		return inches*2.54*2;
	}

	awChildFigure.prototype.pxToCM = function( pixel ) {
		return pixel/2;
	}

	awChildFigure.prototype.cmToIN = function( cm ) {
		var inches = cm/2.54;
		return inches.toFixed(1);
	}

	awChildFigure.prototype.inToCM = function( inche ) {
		return inche*2.54;
	}
	awChildFigure.prototype.sizeConverse = function( cm ) {
		return Math.floor( cm/3.14*1.5 );
	}

	awChildFigure = new awChildFigure();

	awChildFigure.init( 'child-figure-container', 'child-figure', 'child-info-form' );

})(jQuery);

