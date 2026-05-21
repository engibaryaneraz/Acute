<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<?php marity_core_template_part( 'shortcodes/banner', 'templates/parts/image', '', $params ); ?>
	<div class="qodef-m-content">
		<div class="qodef-m-content-inner">
			<?php marity_core_template_part( 'shortcodes/banner', 'templates/parts/subtitle', '', $params ); ?>
			<?php marity_core_template_part( 'shortcodes/banner', 'templates/parts/title', '', $params ); ?>
			<?php marity_core_template_part( 'shortcodes/banner', 'templates/parts/text', '', $params ); ?>
            <?php marity_core_template_part( 'shortcodes/banner', 'templates/parts/button', '', $params ); ?>
            <?php marity_core_template_part( 'shortcodes/banner', 'templates/parts/link', '', $params ); ?>
		</div>
	</div>
</div>
