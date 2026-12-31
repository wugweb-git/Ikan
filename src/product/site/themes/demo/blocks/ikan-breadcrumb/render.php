<?php
/**
 * iKAN Breadcrumb Block — render.php
 *
 * Thin dynamic block wrapper around template-parts/breadcrumb.php.
 *
 * @package iKAN_Health
 */

get_template_part(
	'template-parts/breadcrumb',
	null,
	[
		'parent_label' => $attributes['parentLabel'] ?? '',
		'parent_url'   => $attributes['parentUrl'] ?? '',
		'current'      => ! empty( $attributes['current'] ) ? $attributes['current'] : get_the_title(),
	]
);
