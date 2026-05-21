(function ($) {
	'use strict';

	$( window ).on(
		'elementor/frontend/init',
		function () {
			// shortcodes
			qodefElementorShortcodes.init();

			// section extension
			qodefElementorSection.init();
			elementorSection.init();

			// column extension
			qodefElementorColumn.init();
			elementorColumn.init();

			// container extension
			qodefElementorContainer.init();
			qodefElementorContainerCallback.init();
		}
	);

	// shortcodes
	var qodefElementorShortcodes = {
		init           : function () {
			var isEditMode = Boolean( elementorFrontend.isEditMode() );

			if (isEditMode) {
				for (var key in qodefCore.shortcodes) {
					for (var keyChild in qodefCore.shortcodes[key]) {
						qodefElementorShortcodes.reInitShortcode( key, keyChild );
					}
				}
			}
		},
		reInitShortcode: function (key, keyChild) {
			elementorFrontend.hooks.addAction(
				'frontend/element_ready/' + key + '.default',
				function (e) {

					// check if object doesn't exist and print the module where is the error
					if (typeof qodefCore.shortcodes[key][keyChild] === 'undefined') {
						console.log( keyChild );
					} else if (typeof qodefCore.shortcodes[key][keyChild].initSlider === 'function' && e.find( '.qodef-instagram-swiper-container' ).length) {
						qodefCore.shortcodes[key][keyChild].initSlider( e.find( '.qodef-instagram-swiper-container' ), false );
					} else if (typeof qodefCore.shortcodes[key][keyChild].initSlider === 'function' ) {
						if ( e.find( '.qodef-swiper-container' ).length ) {
							qodefCore.shortcodes[key][keyChild].initSlider( e.find( '.qodef-swiper-container' ) );
						}
					} else if (typeof qodefCore.shortcodes[key][keyChild].initPopup === 'function' && e.find( '.qodef-magnific-popup' ).length) {
						qodefCore.shortcodes[key][keyChild].initPopup( e.find( '.qodef-magnific-popup' ) );
					} else if (typeof qodefCore.shortcodes[key][keyChild].initItem === 'function' && e.find( '.qodef-shortcode' ).length) {
						qodefCore.shortcodes[key][keyChild].initItem( e.find( '.qodef-shortcode' ) );
					} else {
						qodefCore.shortcodes[key][keyChild].init();
					}
				}
			);
		}
	};

	// section extension
	var qodefElementorSection = {
		init: function () {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/section', elementorSection.init );
		}
	};

	var elementorSection = {
		init          : function ($scope) {
			var $target     = $scope,
				isEditMode  = Boolean( elementorFrontend.isEditMode() ),
				settings    = [],
				sectionData = {};

			if (isEditMode && typeof $scope !== 'undefined') {

				// generate options when in admin
				var editorElements = window.elementor.elements,
					sectionId      = $target.data( 'id' ),
					isInnerSection = $target.hasClass( 'elementor-inner-section' );

				$.each(
					editorElements.models,
					function (index, object) {

						if ( sectionId == object.id ) {
							sectionData = object.attributes.settings.attributes;
						} else if ( isInnerSection && typeof object.attributes.elements.models !== 'undefined' && object.attributes.elements.models.length ) {

							$.each(
								object.attributes.elements.models,
								function ( index, innerObject ) {

									if ( typeof innerObject.attributes.elements.models[0] !== 'undefined' && typeof innerObject.attributes.elements.models[0].attributes.settings.attributes !== 'undefined' && sectionId == innerObject.attributes.elements.models[0].attributes.id ) {
										sectionData = innerObject.attributes.elements.models[0].attributes.settings.attributes;
									}
								}
							);
						}
					}
				);

				// parallax options
				if (typeof sectionData.qodef_parallax_type !== 'undefined') {
					settings['enable_parallax'] = sectionData.qodef_parallax_type;
				}

				if (typeof sectionData.qodef_parallax_image !== 'undefined' && sectionData.qodef_parallax_image['url']) {
					settings['parallax_image_url'] = sectionData.qodef_parallax_image['url'];
				}

				// blop options
				if (typeof sectionData.qodef_blop_type !== 'undefined') {
					settings['enable_blop'] = sectionData.qodef_blop_type;
				}

				if (typeof sectionData.qodef_blop_shape !== 'undefined') {
					settings['blop_shape'] = sectionData.qodef_blop_shape;
				}

				if (typeof sectionData.qodef_blop_shape_color !== 'undefined') {
					settings['blop_shape_color'] = sectionData.qodef_blop_shape_color;
				}

				if (typeof sectionData.qodef_blop_vertical_anchor !== 'undefined') {
					settings['blop_vertical_anchor'] = sectionData.qodef_blop_vertical_anchor;
				}

				if (typeof sectionData.qodef_blop_vertical_position !== 'undefined') {
					settings['blop_vertical_position'] = sectionData.qodef_blop_vertical_position;
				}

				if (typeof sectionData.qodef_blop_horizontal_anchor !== 'undefined') {
					settings['blop_horizontal_anchor'] = sectionData.qodef_blop_horizontal_anchor;
				}

				if (typeof sectionData.qodef_blop_horizontal_position !== 'undefined') {
					settings['blop_horizontal_position'] = sectionData.qodef_blop_horizontal_position;
				}

				// blop two options
				if (typeof sectionData.qodef_blop_two_type !== 'undefined') {
					settings['enable_blop_two'] = sectionData.qodef_blop_two_type;
				}

				if (typeof sectionData.qodef_blop_two_shape !== 'undefined') {
					settings['blop_two_shape'] = sectionData.qodef_blop_two_shape;
				}

				if (typeof sectionData.qodef_blop_two_shape_color !== 'undefined') {
					settings['blop_two_shape_color'] = sectionData.qodef_blop_two_shape_color;
				}

				if (typeof sectionData.qodef_blop_two_vertical_anchor !== 'undefined') {
					settings['blop_two_vertical_anchor'] = sectionData.qodef_blop_two_vertical_anchor;
				}

				if (typeof sectionData.qodef_blop_two_vertical_position !== 'undefined') {
					settings['blop_two_vertical_position'] = sectionData.qodef_blop_two_vertical_position;
				}

				if (typeof sectionData.qodef_blop_two_horizontal_anchor !== 'undefined') {
					settings['blop_two_horizontal_anchor'] = sectionData.qodef_blop_two_horizontal_anchor;
				}

				if (typeof sectionData.qodef_blop_two_horizontal_position !== 'undefined') {
					settings['blop_two_horizontal_position'] = sectionData.qodef_blop_two_horizontal_position;
				}

				// offset options
				if (typeof sectionData.qodef_offset_type !== 'undefined') {
					settings['enable_offset'] = sectionData.qodef_offset_type;
				}

				if (typeof sectionData.qodef_offset_image !== 'undefined' && sectionData.qodef_offset_image['url']) {
					settings['offset_image_url'] = sectionData.qodef_offset_image['url'];
				}

				if (typeof sectionData.qodef_offset_parallax !== 'undefined') {
					settings['offset_parallax'] = sectionData.qodef_offset_parallax;
				}

				if (typeof sectionData.qodef_offset_vertical_anchor !== 'undefined') {
					settings['offset_vertical_anchor'] = sectionData.qodef_offset_vertical_anchor;
				}

				if (typeof sectionData.qodef_offset_vertical_position !== 'undefined') {
					settings['offset_vertical_position'] = sectionData.qodef_offset_vertical_position;
				}

				if (typeof sectionData.qodef_offset_horizontal_anchor !== 'undefined') {
					settings['offset_horizontal_anchor'] = sectionData.qodef_offset_horizontal_anchor;
				}

				if (typeof sectionData.qodef_offset_horizontal_position !== 'undefined') {
					settings['offset_horizontal_position'] = sectionData.qodef_offset_horizontal_position;
				}

				// particles options
				if (typeof sectionData.qodef_particles_type !== 'undefined') {
					settings['enable_particles'] = sectionData.qodef_particles_type;
				}

				if (typeof sectionData.qodef_particles_color !== 'undefined') {
					settings['particles_color'] = sectionData.qodef_particles_color;
				}

				// generate output backend
				if (typeof $target !== 'undefined') {
					elementorSection.generateOutput( $target, settings );
				}
			} else {

				// generate options when in frontend using global js variable
				var sectionHandlerData = qodefElementorGlobal.vars.elementorSectionHandler;

				$.each(
					sectionHandlerData,
					function (index, properties) {

						properties.forEach(
							function (property) {

								if (typeof property['parallax_type'] !== 'undefined' && property['parallax_type'] === 'parallax') {

									$target                        = $( '[data-id="' + index + '"]' );
									settings['parallax_type']      = property['parallax_type'];
									settings['parallax_image_url'] = property['parallax_image']['url'];

									if (typeof settings['parallax_image_url'] !== 'undefined') {
										settings['enable_parallax'] = 'parallax';
									}
								}

								if (typeof property['blop_type'] !== 'undefined' && property['blop_type'] === 'blop') {

									$target                              = $( '[data-id="' + index + '"]' );
									settings['blop_type']                = property['blop_type'];
									settings['blop_shape']           	 = property['blop_shape'];
									settings['blop_shape_color']         = property['blop_shape_color'];
									settings['blop_vertical_anchor']     = property['blop_vertical_anchor'];
									settings['blop_vertical_position']   = property['blop_vertical_position'];
									settings['blop_horizontal_anchor']   = property['blop_horizontal_anchor'];
									settings['blop_horizontal_position'] = property['blop_horizontal_position'];

									if (typeof settings['blop_shape'] !== 'undefined') {
										settings['enable_blop'] = 'blop';
									}
								}

								if (typeof property['blop_two_type'] !== 'undefined' && property['blop_two_type'] === 'blop') {

									$target                              = $( '[data-id="' + index + '"]' );
									settings['blop_two_type']                = property['blop_two_type'];
									settings['blop_two_shape']           	 = property['blop_two_shape'];
									settings['blop_two_shape_color']         = property['blop_two_shape_color'];
									settings['blop_two_vertical_anchor']     = property['blop_two_vertical_anchor'];
									settings['blop_two_vertical_position']   = property['blop_two_vertical_position'];
									settings['blop_two_horizontal_anchor']   = property['blop_two_horizontal_anchor'];
									settings['blop_two_horizontal_position'] = property['blop_two_horizontal_position'];

									if (typeof settings['blop_two_shape'] !== 'undefined') {
										settings['enable_blop_two'] = 'blop';
									}
								}

								if (typeof property['offset_type'] !== 'undefined' && property['offset_type'] === 'offset') {

									$target                                = $( '[data-id="' + index + '"]' );
									settings['offset_type']                = property['offset_type'];
									settings['offset_image_url']           = property['offset_image']['url'];
									settings['offset_parallax']            = property['offset_parallax'];
									settings['offset_vertical_anchor']     = property['offset_vertical_anchor'];
									settings['offset_vertical_position']   = property['offset_vertical_position'];
									settings['offset_horizontal_anchor']   = property['offset_horizontal_anchor'];
									settings['offset_horizontal_position'] = property['offset_horizontal_position'];

									if (typeof settings['offset_image_url'] !== 'undefined') {
										settings['enable_offset'] = 'offset';
									}
								}

								if (typeof property['particles_type'] !== 'undefined' && property['particles_type'] === 'particles') {

									$target                     = $( '[data-id="' + index + '"]' );
									settings['particles_type']  = property['particles_type'];
									settings['particles_color'] = property['particles_color'];

									if (typeof settings['particles_type'] !== 'undefined') {
										settings['enable_particles'] = 'particles';
									}
								}
							}
						);

						// generate output frontend
						if (typeof $target !== 'undefined' && ! $target.hasClass( 'qodef-parallax--init' ) ) {
							elementorSection.generateOutput( $target, settings );

							settings = [];
						}
					}
				);
			}
		},
		generateOutput: function ($target, settings) {

			if (typeof settings['enable_parallax'] !== 'undefined' && settings['enable_parallax'] === 'parallax' && typeof settings['parallax_image_url'] !== 'undefined') {

				$( '.qodef-parallax-row-holder', $target ).remove();
				$target.removeClass( 'qodef-parallax qodef--parallax-row' );
				$target.addClass( 'qodef-parallax qodef--parallax-row' );

				$( '<div class="qodef-parallax-row-holder"><div class="qodef-parallax-img-holder"><div class="qodef-parallax-img-wrapper"><img class="qodef-parallax-img" src="' + settings['parallax_image_url'] + '" alt="Parallax Image"></div></div></div>' ).prependTo( $target );
				settings['parallax_speed'] && $target.find( '.qodef-parallax-row-holder' ).attr( 'data-speed', settings['parallax_speed'] );

				// wait for image src to be loaded
				var newImg    = new Image;
				newImg.onload = function () {
					$target.find( 'img.qodef-parallax-img' ).attr( 'src', this.src );
					qodefCore.qodefParallaxBackground.ready($target);
				};

				newImg.src = settings['parallax_image_url'];
			}

			if (typeof settings['enable_blop'] !== 'undefined' && settings['enable_blop'] === 'blop' && typeof settings['blop_shape'] !== 'undefined') {

				$( '.qodef-e-blob-element', $target ).remove();
				$target.removeClass( 'qodef-blob-shape' );

				var shape = '';
				if ( settings['blop_shape'] === 'shape-1' ) {
					shape = '<svg xmlns="http://www.w3.org/2000/svg" class="qodef-blop-shape-1" width="1139" height="889" viewBox="0 0 1139 889"><g transform="translate(352 -696)" opacity=".69" fill="currentColor"><path d="M96.5 918c164.857 0 298.5 115.734 298.5 258.5S261.357 1435 96.5 1435-202 1319.266-202 1176.5-68.357 918 96.5 918Z" opacity=".85"/><path d="M318.5 947c175.9 0 318.5 66.933 318.5 149.5S494.4 1246 318.5 1246 0 1179.067 0 1096.5 142.6 947 318.5 947Z" opacity=".85"/><ellipse cx="78" cy="112" rx="78" ry="112" transform="translate(369 1134)" opacity=".85"/><path d="M233 846c75.111 0 136 66.933 136 149.5S308.111 1145 233 1145 97 1078.067 97 995.5 157.889 846 233 846Z" opacity=".85"/></g></svg>';
				} else if ( settings['blop_shape'] === 'shape-2' ) {
					shape = '<svg xmlns="http://www.w3.org/2000/svg" class="qodef-blop-shape-2" width="1113" height="888" viewBox="0 0 1113 888"><g opacity=".76" fill="currentColor"><path d="M415 341c146.355 0 265 66.933 265 149.5S561.355 640 415 640s-265-66.933-265-149.5S268.645 341 415 341Z" opacity=".85"/><path d="M465.5 150c62.132 0 112.5 66.933 112.5 149.5S527.632 449 465.5 449 353 382.067 353 299.5 403.368 150 465.5 150Z" opacity=".85"/><path data-name="Path 746" d="M628.5 243C813.239 243 963 353.81 963 490.5S813.239 738 628.5 738 294 627.19 294 490.5 443.761 243 628.5 243Z" opacity=".88"/></g></svg>';
				} else if ( settings['blop_shape'] === 'shape-3' ) {
					shape = '<svg xmlns="http://www.w3.org/2000/svg" class="qodef-blop-shape-3" width="1234.65" height="1100.38" viewBox="0 0 1234.65 1100.38"><g opacity=".78" fill="currentColor"><path d="M488.5 273.38c186.948 0 338.5 151.552 338.5 338.5s-151.552 338.5-338.5 338.5S150 798.828 150 611.88s151.552-338.5 338.5-338.5Z" opacity=".78"/><path d="M889.9326939 371.56623847c30.72876843 45.55727269 6.64357335 115.53753906-53.79326569 156.30270173s-134.34388504 36.88149747-165.07265347-8.67577521-6.64357336-115.53753907 53.79326568-156.30270173 134.34388504-36.88149748 165.07265348 8.6757752Z" opacity=".85"/></g></svg>';
				}

				var $layout = null;

				$target.addClass( 'qodef-blob-shape' );

				$layout = $( '<div class="qodef-e-blob-element" style="position: absolute; z-index: 0; '+ 'color:' + settings['blop_shape_color'] + ';' + settings['blop_vertical_anchor'] + ':' + settings['blop_vertical_position'] + ';' + settings['blop_horizontal_anchor'] + ':' + settings['blop_horizontal_position'] + '">' + shape + '</div>' ).prependTo( $target );

				if ( document.body.classList.contains('elementor-editor-active') ) {
					qodefCore.qodefBlobItem.init();
				}

			}

			if (typeof settings['enable_blop_two'] !== 'undefined' && settings['enable_blop_two'] === 'blop' && typeof settings['blop_two_shape'] !== 'undefined') {

				$( '.qodef-e-blob-two-element', $target ).remove();
				$target.removeClass( 'qodef-blob-two-shape' );

				var shape = '';
				if ( settings['blop_two_shape'] === 'shape-1' ) {
					shape = '<svg xmlns="http://www.w3.org/2000/svg" class="qodef-blop-shape-1" width="1139" height="889" viewBox="0 0 1139 889"><g transform="translate(352 -696)" opacity=".69" fill="currentColor"><path d="M96.5 918c164.857 0 298.5 115.734 298.5 258.5S261.357 1435 96.5 1435-202 1319.266-202 1176.5-68.357 918 96.5 918Z" opacity=".85"/><path d="M318.5 947c175.9 0 318.5 66.933 318.5 149.5S494.4 1246 318.5 1246 0 1179.067 0 1096.5 142.6 947 318.5 947Z" opacity=".85"/><ellipse cx="78" cy="112" rx="78" ry="112" transform="translate(369 1134)" opacity=".85"/><path d="M233 846c75.111 0 136 66.933 136 149.5S308.111 1145 233 1145 97 1078.067 97 995.5 157.889 846 233 846Z" opacity=".85"/></g></svg>';
				} else if ( settings['blop_two_shape'] === 'shape-2' ) {
					shape = '<svg xmlns="http://www.w3.org/2000/svg" class="qodef-blop-shape-2" width="1113" height="888" viewBox="0 0 1113 888"><g opacity=".76" fill="currentColor"><path d="M415 341c146.355 0 265 66.933 265 149.5S561.355 640 415 640s-265-66.933-265-149.5S268.645 341 415 341Z" opacity=".85"/><path d="M465.5 150c62.132 0 112.5 66.933 112.5 149.5S527.632 449 465.5 449 353 382.067 353 299.5 403.368 150 465.5 150Z" opacity=".85"/><path data-name="Path 746" d="M628.5 243C813.239 243 963 353.81 963 490.5S813.239 738 628.5 738 294 627.19 294 490.5 443.761 243 628.5 243Z" opacity=".88"/></g></svg>';
				} else if ( settings['blop_two_shape'] === 'shape-3' ) {
					shape = '<svg xmlns="http://www.w3.org/2000/svg" class="qodef-blop-shape-3" width="1234.65" height="1100.38" viewBox="0 0 1234.65 1100.38"><g opacity=".78" fill="currentColor"><path d="M488.5 273.38c186.948 0 338.5 151.552 338.5 338.5s-151.552 338.5-338.5 338.5S150 798.828 150 611.88s151.552-338.5 338.5-338.5Z" opacity=".78"/><path d="M889.9326939 371.56623847c30.72876843 45.55727269 6.64357335 115.53753906-53.79326569 156.30270173s-134.34388504 36.88149747-165.07265347-8.67577521-6.64357336-115.53753907 53.79326568-156.30270173 134.34388504-36.88149748 165.07265348 8.6757752Z" opacity=".85"/></g></svg>';
				}

				var $layout = null;

				$target.addClass( 'qodef-blob-two-shape' );

				$layout = $( '<div class="qodef-e-blob-two-element" style="position: absolute; z-index: 0; '+ 'color:' + settings['blop_two_shape_color'] + ';' + settings['blop_two_vertical_anchor'] + ':' + settings['blop_two_vertical_position'] + ';' + settings['blop_two_horizontal_anchor'] + ':' + settings['blop_two_horizontal_position'] + '">' + shape + '</div>' ).prependTo( $target );

				if ( document.body.classList.contains('elementor-editor-active') ) {
					qodefCore.qodefBlobItem.init();
				}

			}

			if (typeof settings['enable_offset'] !== 'undefined' && settings['enable_offset'] === 'offset' && typeof settings['offset_image_url'] !== 'undefined') {

				$( '.qodef-offset-image-holder', $target ).remove();
				$target.removeClass( 'qodef-offset-image' );

				var $parallaxClass = '';
				if (typeof settings['offset_parallax'] !== 'undefined' && settings['offset_parallax'] === 'yes' ) {
					$parallaxClass = ' qodef-parallax-item';
				}

				var $layout = null;

				$target.addClass( 'qodef-offset-image' );

				$layout = $( '<div class="qodef-offset-image-holder" style="position: absolute; z-index: 5; ' + settings['offset_vertical_anchor'] + ':' + settings['offset_vertical_position'] + ';' + settings['offset_horizontal_anchor'] + ':' + settings['offset_horizontal_position'] + '"><div class="qodef-offset-image-wrapper' + $parallaxClass + '"><img src="' + settings['offset_image_url'] + '" alt="Offset Image"></div></div>' ).prependTo( $target );

			}

			if (typeof settings['enable_particles'] !== 'undefined' && settings['enable_particles'] === 'particles') {

				$( '.qodef-p-particles-container', $target ).remove();
				$target.removeClass( 'qodef-particles-background' );

				var $layout = null;

				$target.addClass( 'qodef-particles-background' );

				$layout = $( '<div class="qodef-p-particles-container" data-particles-color="' + settings['particles_color'] + '"></div>' ).prependTo( $target );

				if (document.body.classList.contains('elementor-editor-active')){
					qodefCore.qodefParticles.init();
				}
			}
		}
	};

	// column extension
	var qodefElementorColumn = {
		init: function () {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/column', elementorColumn.init );
		}
	};

	var elementorColumn = {
		init          : function ($scope) {
			var $target    = $scope,
				isEditMode = Boolean( elementorFrontend.isEditMode() ),
				settings   = [],
				columnData = {};

			if (isEditMode && typeof $scope !== 'undefined') {

				// generate options when in admin
				var editorElements = window.elementor.elements,
					columnId       = $target.data( 'id' );

				if ( ! editorElements.models) {
					return false;
				}

				$.each(
					editorElements.models,
					function (index, object) {
						$.each(
							object.attributes.elements.models,
							function (index, object) {
								if (columnId == object.id) {
									columnData = object.attributes.settings.attributes;
								}
							}
						);
					}
				);

				// background text options
				if (typeof columnData.qodef_background_text_enable !== 'undefined' && columnData.qodef_background_text_enable.length) {
					settings['background_text_enable'] = columnData.qodef_background_text_enable;
				}

				if (typeof columnData.qodef_background_text !== 'undefined' && columnData.qodef_background_text.length) {
					settings['background_text'] = columnData.qodef_background_text;
				}

				if (typeof columnData.qodef_background_text_color !== 'undefined' && columnData.qodef_background_text_color.length) {
					settings['background_text_color'] = columnData.qodef_background_text_color;
				}

				if (typeof columnData.qodef_background_text_size !== 'undefined' && columnData.qodef_background_text_size.length) {
					settings['background_text_size'] = columnData.qodef_background_text_size;
				}

				if (typeof columnData.qodef_background_text_size_1440 !== 'undefined' && columnData.qodef_background_text_size_1440.length) {
					settings['background_text_size_1440'] = columnData.qodef_background_text_size_1440;
				}

				if (typeof columnData.qodef_background_text_size_1366 !== 'undefined' && columnData.qodef_background_text_size_1366.length) {
					settings['background_text_size_1366'] = columnData.qodef_background_text_size_1366;
				}

				if (typeof columnData.qodef_background_text_size_1024 !== 'undefined' && columnData.qodef_background_text_size_1024.length) {
					settings['background_text_size_1024'] = columnData.qodef_background_text_size_1024;
				}

				if (typeof columnData.qodef_background_text_vertical_offset !== 'undefined' && columnData.qodef_background_text_vertical_offset.length) {
					settings['background_text_vertical_offset'] = columnData.qodef_background_text_vertical_offset;
				}

				if (typeof columnData.qodef_background_text_vertical_offset_1440 !== 'undefined' && columnData.qodef_background_text_vertical_offset_1440.length) {
					settings['background_text_vertical_offset_1440'] = columnData.qodef_background_text_vertical_offset_1440;
				}

				if (typeof columnData.qodef_background_text_vertical_offset_1366 !== 'undefined' && columnData.qodef_background_text_vertical_offset_1366.length) {
					settings['background_text_vertical_offset_1366'] = columnData.qodef_background_text_vertical_offset_1366;
				}

				if (typeof columnData.qodef_background_text_vertical_offset_1024 !== 'undefined' && columnData.qodef_background_text_vertical_offset_1024.length) {
					settings['background_text_vertical_offset_1024'] = columnData.qodef_background_text_vertical_offset_1024;
				}

				if (typeof columnData.qodef_background_text_horizontal_align !== 'undefined' && columnData.qodef_background_text_horizontal_align.length) {
					settings['background_text_horizontal_align'] = columnData.qodef_background_text_horizontal_align;
				}

				if (typeof columnData.qodef_background_text_vertical_align !== 'undefined' && columnData.qodef_background_text_vertical_align.length) {
					settings['background_text_vertical_align'] = columnData.qodef_background_text_vertical_align;
				}
			} else {

				// generate options when in frontend using global js variable
				var columnHandlerData = qodefElementorGlobal.vars.elementorColumnHandler;

				$.each(
					columnHandlerData,
					function (index, property) {
						$target = $( '[data-id="' + index + '"]' );

						settings['background_text']                      = property[0];
						settings['background_text_color']                = property[1];
						settings['background_text_size']                 = property[2];
						settings['background_text_size_1440']            = property[3];
						settings['background_text_size_1366']            = property[4];
						settings['background_text_size_1024']            = property[5];
						settings['background_text_vertical_offset']      = property[6];
						settings['background_text_vertical_offset_1440'] = property[7];
						settings['background_text_vertical_offset_1366'] = property[8];
						settings['background_text_vertical_offset_1024'] = property[9];
						settings['background_text_horizontal_align']     = property[10];
						settings['background_text_vertical_align']       = property[11];

						if (typeof settings['background_text'] !== 'undefined') {
							settings['background_text_enable'] = 'yes';
						}

						// generate output frontend
						if (typeof $target !== 'undefined' && $target.length) {
							elementorColumn.generateOutput( $target, settings );
						}
					}
				);
			}

			// generate output
			if (typeof $target !== 'undefined') {
				elementorColumn.generateOutput( $target, settings );
			}
		},
		generateOutput: function ($target, settings) {

			if (typeof settings['background_text_enable'] !== 'undefined' && settings['background_text_enable'] == 'yes' && typeof settings['background_text'] !== 'undefined') {

				$( '.qodef-m-background-text-holder', $target ).remove();
				$target.removeClass( 'qodef-background-text' );

				var $layout = null;

				$target.addClass( 'qodef-background-text' );

				$layout = $( '<div class="qodef-m-background-text-holder"><span class="qodef-m-background-text">' + settings['background_text'] + '</span></div>' ).prependTo( $target );

				$target.find( '.qodef-m-background-text' ).css(
					{
						'color': settings['background_text_color'],
					}
				);

				$target.find( '.qodef-m-background-text-holder' ).css(
					{
						'justify-content': settings['background_text_horizontal_align'],
						'align-items'    : settings['background_text_vertical_align'],
					}
				);

				$target.find( '.qodef-m-background-text' ).attr( 'data-size-3840', settings['background_text_size'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-size-1440', settings['background_text_size_1440'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-size-1366', settings['background_text_size_1366'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-size-1024', settings['background_text_size_1024'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-vertical-offset-3840', settings['background_text_vertical_offset'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-vertical-offset-1440', settings['background_text_vertical_offset_1440'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-vertical-offset-1366', settings['background_text_vertical_offset_1366'] );
				$target.find( '.qodef-m-background-text' ).attr( 'data-vertical-offset-1024', settings['background_text_vertical_offset_1024'] );

				// call function to handle font size and top offset
				qodefBackgroundText.init();
			}
		},
	};

	// container extension
	var qodefElementorContainer = {
		init: function () {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/container', qodefElementorContainerCallback.init );
		}
	};

	var qodefElementorContainerCallback = {
		init: function ( $scope ) {
			var $target       = $scope,
				isEditMode    = Boolean( elementorFrontend.isEditMode() ),
				settings      = [],
				containerData = {};

			if ( isEditMode && typeof $scope !== 'undefined' ) {
				// generate options when in admin
				var editorElements = window.elementor.elements,
					containerId    = $target.data( 'id' ),
					isInnerSection = $target.hasClass( 'e-con--column' );

				$.each(
					editorElements.models,
					function ( index, object ) {

						if ( containerId == object.id ) {
							containerData = object.attributes.settings.attributes;
						} else if ( isInnerSection && typeof object.attributes.elements.models !== 'undefined' && object.attributes.elements.models.length ) {

							$.each(
								object.attributes.elements.models,
								function ( index, innerObject ) {

									if ( typeof innerObject.attributes.settings.attributes !== 'undefined' && containerId == innerObject.attributes.id ) {
										containerData = innerObject.attributes.settings.attributes;
									}
								}
							);
						}
					}
				);

				// parallax options
				if ( typeof containerData.qodef_parallax_type !== 'undefined' ) {
					settings['enable_parallax'] = containerData.qodef_parallax_type;
				}

				if ( typeof containerData.qodef_parallax_image !== 'undefined' && containerData.qodef_parallax_image['url'] ) {
					settings['parallax_image_url'] = containerData.qodef_parallax_image['url'];
				}

				// offset options
				if ( typeof containerData.qodef_offset_type !== 'undefined' ) {
					settings['enable_offset'] = containerData.qodef_offset_type;
				}

				if ( typeof containerData.qodef_offset_image_items !== 'undefined' ) {
					settings['offset_image_items'] = containerData.qodef_offset_image_items;
				}

				// generate output backend
				if ( typeof $target !== 'undefined' ) {
					qodefElementorContainerCallback.generateOutput( $target, settings );
				}
			} else {

				// generate options when in frontend using global js variable
				var containerHandlerData = qodefElementorContainerGlobal.vars.elementorContainerHandler;

				$.each(
					containerHandlerData,
					function ( index, properties ) {

						properties.forEach(
							function ( property ) {

								if ( typeof property['parallax_type'] !== 'undefined' && property['parallax_type'] === 'parallax' ) {
									$target                        = $( '[data-id="' + index + '"]' );
									settings['parallax_type']      = property['parallax_type'];
									settings['parallax_image_url'] = property['parallax_image']['url'];

									if ( typeof settings['parallax_image_url'] !== 'undefined' ) {
										settings['enable_parallax'] = 'parallax';
									}
								}

								if ( typeof property['offset_type'] !== 'undefined' && property['offset_type'] === 'offset' ) {
									$target                        = $( '[data-id="' + index + '"]' );
									settings['offset_type']        = property['offset_type'];
									settings['offset_image_items'] = property['offset_image_items'];

									if ( typeof settings['offset_image_items'] !== 'undefined' ) {
										settings['enable_offset'] = 'offset';
									}
								}
							}
						);

						// generate output frontend
						if ( typeof $target !== 'undefined' && ! $target.hasClass( 'qodef-parallax--init' ) ) {
							qodefElementorContainerCallback.generateOutput( $target, settings );

							settings = [];
						}
					}
				);
			}
		},
		generateOutput: function ( $target, settings ) {

			if ( typeof settings['enable_parallax'] !== 'undefined' && settings['enable_parallax'] === 'parallax' && typeof settings['parallax_image_url'] !== 'undefined' ) {
				$( '.qodef-parallax-row-holder', $target ).remove();
				$target.removeClass( 'qodef-parallax qodef--parallax-row' );
				$target.addClass( 'qodef-parallax qodef--parallax-row' );

				$( '<div class="qodef-parallax-row-holder"><div class="qodef-parallax-img-holder"><div class="qodef-parallax-img-wrapper"><img class="qodef-parallax-img" src="' + settings['parallax_image_url'] + '" alt="Parallax Image"></div></div></div>' ).prependTo( $target );
				settings['parallax_speed'] && $target.find( '.qodef-parallax-row-holder' ).attr( 'data-speed', settings['parallax_speed'] );

				// wait for image src to be loaded
				var newImg    = new Image;
				newImg.onload = function () {
					$target.find( 'img.qodef-parallax-img' ).attr( 'src', this.src );

					qodefCore.qodefParallaxBackground.ready($target);
				};

				newImg.src = settings['parallax_image_url'];
			}

			if (typeof settings['enable_offset'] !== 'undefined' && settings['enable_offset'] === 'offset' && typeof settings['offset_image_url'] !== 'undefined') {

				$( '.qodef-offset-image-holder', $target ).remove();
				$target.removeClass( 'qodef-offset-image' );

				var $parallaxClass = '';
				if (typeof settings['offset_parallax'] !== 'undefined' && settings['offset_parallax'] === 'yes' ) {
					$parallaxClass = ' qodef-parallax-item';
				}

				var $layout = null;

				$target.addClass( 'qodef-offset-image' );

				$layout = $( '<div class="qodef-offset-image-holder" style="position: absolute; z-index: 5; ' + settings['offset_vertical_anchor'] + ':' + settings['offset_vertical_position'] + ';' + settings['offset_horizontal_anchor'] + ':' + settings['offset_horizontal_position'] + '"><div class="qodef-offset-image-wrapper' + $parallaxClass + '"><img src="' + settings['offset_image_url'] + '" alt="Offset Image"></div></div>' ).prependTo( $target );

			}
		}
	};

})( jQuery );
