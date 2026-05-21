<?php if ( ! empty( $button_params ) && ! empty( $button_params['text'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
	<div class="qodef-m-button">
		<?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
	</div>
<?php } ?>
