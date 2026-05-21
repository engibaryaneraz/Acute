<?php
// Load title image template
marity_core_get_page_title_image();
?>
<div class="qodef-m-content <?php echo esc_attr( marity_core_get_page_title_content_classes() ); ?>">
	<?php
	// Load breadcrumbs template
	marity_core_breadcrumbs();
	?>
</div>
