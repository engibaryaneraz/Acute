<?php
$title_tag_meta = marity_core_get_post_value_through_levels( 'qodef_portfolio_single_small_variations_title_tag' );
$title_tag      = ! empty( $title_tag_meta ) ? esc_attr( $title_tag_meta ) : 'h1';
?>
<<?php echo marity_core_escape_title_tag( $title_tag ); ?> itemprop="name" class="qodef-e-title entry-title qodef-portfolio-title"><?php the_title(); ?></<?php echo marity_core_escape_title_tag( $title_tag ); ?>>
