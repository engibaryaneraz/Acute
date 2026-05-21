<?php do_action( 'marity_action_before_page_header' ); ?>

<header id="qodef-page-header" role="banner">
	<div id="qodef-page-header-inner" class="<?php echo implode( ' ', apply_filters( 'marity_filter_header_inner_class', array(), 'default' ) ); ?>">

		<div class="qodef-page-header-logo-wrapper">
		<?php
		// Include logo
		marity_core_get_header_logo_image();

        // Include widget area one
        marity_core_get_header_widget_area();
		?>
		</div>

		<?php
		// Include divided left navigation
		marity_core_template_part( 'header', 'layouts/vertical-over-content/templates/navigation' );
		?>
	</div>
</header>
