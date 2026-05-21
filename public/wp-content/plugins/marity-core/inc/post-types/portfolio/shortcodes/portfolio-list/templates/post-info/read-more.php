<?php if ( ! post_password_required() && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
	<div class="qodef-e-read-more">
		<?php
        if ( ! empty( $layout ) && 'info-right' === $layout ) {
            $button_layout = 'textual';
        } else {
            $button_layout = 'filled';
        }

		$button_params = array(
            'button_layout' => $button_layout,
			'button_link'          => get_the_permalink(),
			'button_text'          => esc_html__( 'Read More', 'marity-core' ),
		);

		echo MarityCore_Button_Shortcode::call_shortcode( $button_params );
		?>
	</div>
<?php } ?>
