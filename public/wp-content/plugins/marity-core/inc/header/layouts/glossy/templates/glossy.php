<?php
// Include logo
marity_core_get_header_logo_image();
?>
<div class="qodef-glossy-header-wrapper">
	<?php
	// Include widget area two
	marity_core_get_header_widget_area( 'two' );

	// Include main navigation
	marity_core_template_part( 'header', 'templates/parts/navigation' );

	// Include widget area one
	marity_core_get_header_widget_area();
	?>
</div>
