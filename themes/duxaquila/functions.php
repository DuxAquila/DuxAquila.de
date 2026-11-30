<?php
/**
 * Dux Aquila – Theme-Funktionen.
 * Alles Fachliche (SEO, Formular, Firmendaten) liegt im mu-plugin „Dux Aquila Core“.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

const DUX_THEME_VERSION = '1.0.0';

add_action('after_setup_theme', function (): void {
	add_theme_support('editor-styles');
	add_editor_style('assets/css/theme.css');
	remove_theme_support('core-block-patterns');
});

add_action('wp_enqueue_scripts', function (): void {
	$uri = get_theme_file_uri('assets/');
	wp_enqueue_style('duxaquila', $uri . 'css/theme.css', [], DUX_THEME_VERSION);
	wp_enqueue_script('duxaquila', $uri . 'js/theme.js', [], DUX_THEME_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
});

/* Die zwei wichtigsten Schriften vorladen, damit der Hero nicht springt. */
add_action('wp_head', function (): void {
	foreach (['plex-condensed-700', 'plex-sans-400'] as $font) {
		printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url(get_theme_file_uri("assets/fonts/{$font}.woff2")));
	}
}, 2);

add_action('init', function (): void {
	register_block_pattern_category('duxaquila', ['label' => 'Dux Aquila']);

	register_block_style('core/group', ['name' => 'flaeche', 'label' => 'Fläche mit Linien']);
	register_block_style('core/button', ['name' => 'rahmen', 'label' => 'Rahmen']);
	register_block_style('core/paragraph', ['name' => 'label', 'label' => 'Label (Mono)']);
	register_block_style('core/paragraph', ['name' => 'rune', 'label' => 'Rune']);
});

/* Favicon aus dem Theme, solange kein Website-Icon gesetzt ist. */
add_action('wp_head', function (): void {
	if (!has_site_icon()) {
		printf('<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url(get_theme_file_uri('assets/img/icon.svg')));
	}
});
