<?php

class GL_CTPS
{

	public function gl_scientific_articles_ctp()
	{

		$labels = array(
			'name' => _x('scientific_articles', 'Post Type General Name', 'text_domain'),
			'singular_name' => _x('scientific_art', 'Post Type Singular Name', 'text_domain'),
			'menu_name' => __('Scientific Articles', 'text_domain'),
			'name_admin_bar' => __('Scientific Articles', 'text_domain'),
			'archives' => __('Scientific articles archives', 'text_domain'),
			'attributes' => __('Item Attributes', 'text_domain'),
			'parent_item_colon' => __('Parent Item:', 'text_domain'),
			'all_items' => __('All scientific articles post', 'text_domain'),
			'add_new_item' => __('Add new scientific articles post', 'text_domain'),
			'add_new' => __('Add New', 'text_domain'),
			'new_item' => __('New Item', 'text_domain'),
			'edit_item' => __('Edit Item', 'text_domain'),
			'update_item' => __('Update Item', 'text_domain'),
			'view_item' => __('View Item', 'text_domain'),
			'view_items' => __('View Items', 'text_domain'),
			'search_items' => __('Search Item', 'text_domain'),
			'not_found' => __('Not found scientific articles post', 'text_domain'),
			'not_found_in_trash' => __('Not found in Trash', 'text_domain'),
			'featured_image' => __('Featured Image', 'text_domain'),
			'set_featured_image' => __('Set featured image', 'text_domain'),
			'remove_featured_image' => __('Remove featured image', 'text_domain'),
			'use_featured_image' => __('Use as featured image', 'text_domain'),
			'insert_into_item' => __('Insert into item', 'text_domain'),
			'uploaded_to_this_item' => __('Uploaded to this item', 'text_domain'),
			'items_list' => __('Items list', 'text_domain'),
			'items_list_navigation' => __('Items list navigation', 'text_domain'),
			'filter_items_list' => __('Filter items list', 'text_domain'),
		);
		$args = array(
			'label' => __('scientific_art', 'text_domain'),
			'description' => __('Para agregar artículos científicos que se mostraran como contenido exclusivo', 'text_domain'),
			'labels' => $labels,
			'supports' => array('title', 'editor', 'thumbnail', 'revisions', 'page-attributes'),
			'taxonomies' => array('category', 'post_tag'),
			'hierarchical' => false,
			'public' => true,
			'show_ui' => true,
			'show_in_menu' => true,
			'menu_position' => 10,
			'menu_icon' => 'dashicons-media-document',
			'show_in_admin_bar' => true,
			'show_in_nav_menus' => true,
			'can_export' => true,
			'has_archive' => true,
			'exclude_from_search' => false,
			'publicly_queryable' => true,
			'capability_type' => 'post',
			'map_meta_cap' => true,
		);
		register_post_type('scientific_art_post', $args);

	}
}
