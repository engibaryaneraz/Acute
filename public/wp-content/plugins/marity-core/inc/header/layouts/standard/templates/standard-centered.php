<div class="qodef-header-wrapper">
	<div class="qodef-header-logo">
		<?php
		// Include logo
		marity_core_get_header_logo_image();
		?>
	</div>
	<?php
	// Include main navigation
	marity_core_template_part( 'header', 'templates/parts/navigation' );

	// Include widget area one
	marity_core_get_header_widget_area();
	?>
</div>
