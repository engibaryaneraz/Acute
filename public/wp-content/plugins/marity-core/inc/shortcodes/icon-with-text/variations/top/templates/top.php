<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<div class="qodef-m-icon-wrapper" <?php qode_framework_inline_style( $image_styles ); ?>>
		<?php marity_core_template_part( 'shortcodes/icon-with-text', 'templates/parts/' . $icon_type, '', $params ); ?>
	</div>
	<div class="qodef-m-content">
		<?php marity_core_template_part( 'shortcodes/icon-with-text', 'templates/parts/title', '', $params ); ?>
		<?php marity_core_template_part( 'shortcodes/icon-with-text', 'templates/parts/text', '', $params ); ?>
	</div>
    <?php marity_core_template_part( 'shortcodes/icon-with-text', 'templates/parts/button', '', $params ); ?>
    <?php marity_core_template_part( 'shortcodes/icon-with-text', 'templates/parts/link', '', $params ); ?>
</div>
