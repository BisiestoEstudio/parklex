<?php
defined( 'ABSPATH' ) || exit;

class Bis_Core_Taxonomy_Manager {

	public static function register() {
		self::register_technical_card_taxonomies();
		self::register_proyecto_taxonomies();
		self::register_products_taxonomies();
		self::register_project_internal_taxonomies();
		self::register_map_pin_taxonomies();
	}

	private static function register_technical_card_taxonomies() {
		register_taxonomy(
			'category_technical_card',
			'technical-card',
			array(
				'label'              => __( 'Technical Card Category', 'parklex-core' ),
				'hierarchical'       => true,
				'show_ui'            => true,
				'show_admin_column'  => true,
				'show_in_nav_menus'  => true,
				'show_in_rest'       => true,
				'publicly_queryable' => false,
				'rewrite'            => false,
			)
		);

		register_taxonomy(
			'classification_technical_card',
			'technical-card',
			array(
				'label'              => __( 'Technical Card Classification', 'parklex-core' ),
				'hierarchical'       => true,
				'show_ui'            => true,
				'show_admin_column'  => true,
				'show_in_nav_menus'  => true,
				'show_in_rest'       => true,
				'publicly_queryable' => false,
				'rewrite'            => false,
			)
		);

	}

	private static function register_proyecto_taxonomies() {
		register_taxonomy(
			'project_author',
			'proyecto',
			array(
				'label'             => __( 'Project Author', 'parklex-core' ),
				'hierarchical'      => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_nav_menus' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => 'project-author',
					'with_front' => false,
				),
			)
		);

		register_taxonomy(
			'type_work',
			'proyecto',
			array(
				'label'             => __( 'Project Type', 'parklex-core' ),
				'hierarchical'      => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_nav_menus' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => 'type-work',
					'with_front' => false,
				),
			)
		);

		register_taxonomy(
			'app',
			'proyecto',
			array(
				'label'             => __( 'Architectural Solution', 'parklex-core' ),
				'hierarchical'      => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_nav_menus' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => 'app',
					'with_front' => false,
				),
			)
		);

		// Tag-like, no archive page: terms only carry a "link" ACF field.
		register_taxonomy(
			'product_tag',
			'proyecto',
			array(
				'label'             => __( 'Product Tag', 'parklex-core' ),
				'hierarchical'      => false,
				'public'            => false,
				'publicly_queryable' => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_nav_menus' => false,
				'show_in_rest'      => true,
				'rewrite'           => false,
			)
		);
	}

	private static function register_products_taxonomies() {
		register_taxonomy(
			'products_type',
			'products',
			array(
				'label'             => __( 'Product Type', 'parklex-core' ),
				'hierarchical'      => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_nav_menus' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => 'products',
					'with_front' => false,
				),
			)
		);

		register_taxonomy(
			'wood_species',
			'products',
			array(
				'label'             => __( 'Wood Species', 'parklex-core' ),
				'hierarchical'      => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_nav_menus' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => 'wood-species',
					'with_front' => false,
				),
			)
		);
	}

	/**
	 * Internal-facing taxonomies for "project_internal" — kept non-public/non-REST
	 * to match the source theme, which never exposed these outside wp-admin.
	 */
	private static function register_project_internal_taxonomies() {
		$taxonomies = array(
			'product_internal'        => __( 'Finish', 'parklex-core' ),
			'product_name_internal'   => __( 'Product Name', 'parklex-core' ),
			'product_type_internal'   => __( 'Product Type', 'parklex-core' ),
			'work_type_internal'      => __( 'Type of Work', 'parklex-core' ),
			'building_type_internal'  => __( 'Building Type', 'parklex-core' ),
			'application_internal'    => __( 'Application', 'parklex-core' ),
			'country_internal'        => __( 'Country', 'parklex-core' ),
			'installation_internal'   => __( 'Installation System', 'parklex-core' ),
			'surface_internal'        => __( 'Interior Surface', 'parklex-core' ),
			'sustainability_internal' => __( 'Sustainability', 'parklex-core' ),
			'status_internal'         => __( 'Status', 'parklex-core' ),
		);

		foreach ( $taxonomies as $taxonomy => $label ) {
			register_taxonomy(
				$taxonomy,
				'project_internal',
				array(
					'label'             => $label,
					'hierarchical'      => true,
					'show_ui'           => true,
					'show_admin_column' => true,
					'show_in_nav_menus' => true,
					'show_in_rest'      => false,
					'public'            => false,
				)
			);
		}
	}

	/**
	 * Non-hierarchical (tag-like): pins are filtered by these, not browsed as a tree.
	 * Kept non-public/no rewrite to match the "map-pin" CPT, which has no archive or single.
	 */
	private static function register_map_pin_taxonomies() {
		$taxonomies = array(
			'year_map_pin'         => __( 'Year', 'parklex-core' ),
			'product_type_map_pin' => __( 'Product Type', 'parklex-core' ),
			'product_map_pin'      => __( 'Finish', 'parklex-core' ),
			'country_map_pin'      => __( 'Country', 'parklex-core' ),
		);

		foreach ( $taxonomies as $taxonomy => $label ) {
			register_taxonomy(
				$taxonomy,
				'map-pin',
				array(
					'label'             => $label,
					'hierarchical'      => false,
					'public'            => false,
					'show_ui'           => true,
					'show_admin_column' => true,
					'show_in_nav_menus' => false,
					'show_in_rest'      => true,
					'rewrite'           => false,
				)
			);
		}
	}

}
