<?php
/**
 * ACF field group for the product_tag taxonomy terms.
 */
defined( 'ABSPATH' ) || exit;

$taxonomy  = 'product_tag';
$group_key = 'bisiesto_tax_product_tag';

acf_add_local_field_group( array(
	'key'                   => $group_key,
	'title'                 => __( 'Product Tag Fields', 'parklex-core' ),
	'fields'                => array(
		array(
			'key'           => "{$group_key}_link",
			'label'         => __( 'Link', 'parklex-core' ),
			'name'          => 'link',
			'type'          => 'link',
			'required'      => 0,
			'return_format' => 'array',
		),
		array(
			'key'           => "{$group_key}_order",
			'label'         => __( 'Order', 'parklex-core' ),
			'name'          => 'order',
			'type'          => 'number',
			'instructions'  => __( 'Menor primero. Se usa para ordenar los tags.', 'parklex-core' ),
			'required'      => 0,
			'default_value' => 0,
			'min'           => 0,
			'step'          => 1,
		),
	),
	'show_in_rest'          => true,
	'location'              => array(
		array(
			array(
				'param'    => 'taxonomy',
				'operator' => '==',
				'value'    => $taxonomy,
			),
		),
	),
	'menu_order'            => 0,
	'position'              => 'normal',
	'style'                 => 'default',
	'label_placement'       => 'top',
	'instruction_placement' => 'label',
	'active'                => true,
) );
