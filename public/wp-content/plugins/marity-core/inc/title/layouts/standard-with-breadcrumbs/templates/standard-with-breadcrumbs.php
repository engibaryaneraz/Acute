<?php
// Load title image template
marity_core_get_page_title_image();
?>
<div class="qodef-m-content <?php echo esc_attr( marity_core_get_page_title_content_classes() ); ?>">
	<<?php echo marity_core_escape_title_tag( $title_tag ); ?> class="qodef-m-title entry-title">
		<?php
		if ( qode_framework_is_installed( 'theme' ) ) {
			echo esc_html( marity_get_page_title_text() );
		} else {
			echo get_option( 'blogname' );
		}
		?>
	</<?php echo marity_core_escape_title_tag( $title_tag ); ?>>
	<?php
	// Load breadcrumbs template
	marity_core_breadcrumbs();
	?>
</div>
