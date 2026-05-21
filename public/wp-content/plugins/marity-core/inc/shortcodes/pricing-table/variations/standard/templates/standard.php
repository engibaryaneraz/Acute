<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_style( $holder_styles ); ?>>
    <?php if ( ! empty( $show_morph_shape ) && 'yes' === $show_morph_shape ) : ?>
        <div id="<?php echo 'qodef-svg-morph-' . mt_rand(10, 10000) ?>" <?php qode_framework_class_attribute( $this_shortcode->get_morph_holder_classes( $morph_shape ) ); ?> <?php qode_framework_inline_style( $this_shortcode->get_morph_holder_styles( $morph_color ) ); ?>>
            <?php echo qode_framework_wp_kses_html( 'svg', $this_shortcode->generate_morph_shape( $morph_shape ) ); ?>
        </div>
    <?php endif; ?>
    <div class="qodef-m-inner">
		<?php marity_core_template_part( 'shortcodes/pricing-table', 'templates/parts/title', '', $params ); ?>
		<?php marity_core_template_part( 'shortcodes/pricing-table', 'templates/parts/price', '', $params ); ?>
		<?php marity_core_template_part( 'shortcodes/pricing-table', 'templates/parts/content', '', $params ); ?>
		<?php marity_core_template_part( 'shortcodes/pricing-table', 'templates/parts/button', '', $params ); ?>
	</div>
</div>
