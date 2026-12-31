<?php
/**
 * iKAN Newsletter Block — render.php
 *
 * Thin dynamic block wrapper around the single source-of-truth partial
 * template-parts/newsletter.php (used by homepage.php, services.php & patterns).
 *
 * @package iKAN_Health
 */

get_template_part(
	'template-parts/newsletter',
	null,
	[
		'eyebrow'    => $attributes['eyebrow'] ?? 'STAY IN TOUCH',
		'heading'    => $attributes['heading'] ?? 'Stay Informed About Mental Health',
		'subheading' => $attributes['subheading'] ?? 'Get weekly mental health tips and insights',
		'fine'       => $attributes['fine'] ?? 'We store and process your personal data based on our privacy policy. You can unsubscribe at any time.',
		'input_id'   => $attributes['inputId'] ?? 'newsletter-email',
	]
);
