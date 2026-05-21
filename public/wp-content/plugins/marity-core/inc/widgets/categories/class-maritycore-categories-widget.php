<?php

if ( ! function_exists( 'marity_core_add_categories_widget' ) ) {
	/**
	 * Function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function marity_core_add_categories_widget( $widgets ) {
		$widgets[] = 'MarityCore_Categories_Widget';

		return $widgets;
	}

	add_filter( 'marity_core_filter_register_widgets', 'marity_core_add_categories_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class MarityCore_Categories_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$this->set_base( 'marity_core_categories_widget' );
			$this->set_name( esc_html__( 'Marity Categories', 'marity-core' ) );
			$this->set_description( esc_html__( 'Add categories element into widget areas', 'marity-core' ) );
			$this->set_widget_option(
				array(
					'field_type'    => 'text',
					'name'          => 'title',
					'title'         => esc_html__( 'Title', 'marity-core' ),
					'default_value' => esc_html__( 'Categories', 'marity-core' ),
				)
			);
			$this->set_widget_option(
				array(
					'field_type' => 'select',
					'name'       => 'title_tag',
					'title'      => esc_html__( 'Title Tag', 'marity-core' ),
					'options'    => marity_core_get_select_type_options_pool( 'title_tag' ),
				)
			);
			$this->set_widget_option(
				array(
					'field_type' => 'text',
					'name'       => 'margin_bottom',
					'title'      => esc_html__( 'Bottom Margin', 'marity-core' ),
				)
			);
		}

		public function render( $atts ) {
            $categories = get_categories();
            $category_color = '';
            $category_link = '';
            $title        = $atts['title'];
            $title_tag    = ! empty( $atts['title_tag'] ) ? $atts['title_tag'] : 'h5';
            $title_styles = $this->get_categories_styles( $atts );

            if ( ! empty( $title ) ) : ?>
                <?php echo '<' . marity_core_escape_title_tag( $title_tag ); ?> class="qodef-widget-title" <?php qode_framework_inline_style( $title_styles ); ?>>
                <?php echo esc_html( $title ); ?>
                <?php echo '</' . marity_core_escape_title_tag( $title_tag ); ?>>
            <?php endif; ?>

            <?php
            foreach ( $categories as $category ) {
                $category_color = qode_framework_get_option_value( 'category', 'taxonomy', 'qodef_post_category_color', '', $category->term_id );
                $link = get_term_link( $category->term_id, 'category' );
                if ('' === $category_color) {
                    $category_color = '#0e202a';
                }
                ?>
                <a class="qodef-e-category-item" href="<?php echo esc_url($link) ?>" style="background:<?php echo esc_attr($category_color) ?>"><?php echo esc_html($category->name)?></a>
                <?php
            }
            ?>
			<?php
		}

		public function get_categories_styles( $atts ) {
			$styles = array();

			$margin_bottom = $atts['margin_bottom'];
			if ( ! empty( $margin_bottom ) ) {
				if ( qode_framework_string_ends_with_space_units( $margin_bottom ) ) {
					$styles[] = 'margin-bottom: ' . $margin_bottom;
				} else {
					$styles[] = 'margin-bottom: ' . intval( $margin_bottom ) . 'px';
				}
			}

			return implode( ';', $styles );
		}
	}
}
