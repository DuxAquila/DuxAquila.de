<?php
/**
 * Dux Aquila – Theme-Funktionen.
 * Alles Fachliche (SEO, Formular, Firmendaten) liegt im mu-plugin „Dux Aquila Core“.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

const DUX_THEME_VERSION = '1.6.1';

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

/*
 * Logo: Ist unter Design → Editor → Informationen kein Website-Logo gesetzt,
 * zeigt der Block „Website-Logo“ den Knoten aus dem Theme.
 */
add_filter('render_block_core/site-logo', function (string $html, array $block): string {
	if (trim($html) !== '') {
		return $html;
	}
	$svg = (string) file_get_contents(get_theme_file_path('assets/img/logo-mark.svg'));
	$cls = trim('wp-block-site-logo ' . ($block['attrs']['className'] ?? ''));
	return sprintf(
		'<div class="%s"><a href="%s" class="custom-logo-link" rel="home" aria-label="%s">%s</a></div>',
		esc_attr($cls),
		esc_url(home_url('/')),
		esc_attr(get_bloginfo('name') . ' – zur Startseite'),
		$svg
	);
}, 10, 2);

/*
 * Favicon:
 * 1. SVG-Favicon aus Einstellungen → Firmendaten (mu-plugin), falls gesetzt.
 * 2. Sonst: ist kein Website-Icon (PNG) gesetzt, das Knoten-SVG aus dem Theme.
 * Ein gesetztes Website-Icon (PNG) bleibt für Handy-Startbildschirm und Link-Vorschauen aktiv.
 */
add_action('wp_head', function (): void {
	$svg = function_exists('dux_favicon_svg_url') ? dux_favicon_svg_url() : '';
	if ($svg === '' && !has_site_icon()) {
		$svg = get_theme_file_uri('assets/img/icon.svg');
	}
	if ($svg !== '') {
		printf('<link rel="icon" href="%s" type="image/svg+xml" sizes="any">' . "\n", esc_url($svg));
	}
}, 100);
