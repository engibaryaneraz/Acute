<?php
$post_id       = get_the_ID();
$is_enabled    = marity_core_get_post_value_through_levels( 'qodef_blog_single_enable_related_posts' );
$related_posts = marity_core_get_custom_post_type_related_posts( $post_id, marity_core_get_blog_single_post_taxonomies( $post_id ) );

if ( 'yes' === $is_enabled && ! empty( $related_posts ) && class_exists( 'MarityCore_Blog_List_Shortcode' ) ) { ?>
	<div id="qodef-related-posts">
        <h2 class="qodef-related-posts-title">
            <?php esc_html_e ('Related articles', 'marity-core')?>
        </h2>
		<?php
		$params = apply_filters(
			'marity_core_filter_blog_single_related_posts_params',
			array(
				'columns'           => '3',
				'space'             => 'tiny',
				'posts_per_page'    => 3,
				'additional_params' => 'id',
				'post_ids'          => $related_posts['items'],
				'title_tag'         => 'h5',
				'excerpt_length'    => '100',
			)
		);

		echo MarityCore_Blog_List_Shortcode::call_shortcode( $params );
		?>
	</div>
<?php } ?>
