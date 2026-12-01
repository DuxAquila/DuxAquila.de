<?php
/**
 * Plugin Name: Dux Aquila Core
 * Description: Firmendaten, Impressum, SEO & JSON-LD, Kontaktformular, SMTP, Weiterleitungen und Härtung für duxaquila.de. Ersetzt Yoast, Complianz, reCAPTCHA, Akismet und WP Mail SMTP.
 * Version: 1.5.2
 * Requires PHP: 8.1
 * Author: DuxAquila
 * Author URI: https://duxaquila.de/
 * License: GPL-2.0-or-later
 * Text Domain: duxaquila-core
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

const DUX_CORE_VERSION = '1.5.2';
const DUX_OPT_SMTP     = 'dux_smtp';
const DUX_OPT_FAVICON  = 'dux_favicon_svg';
const DUX_OPT_FIRMA    = 'dux_firma';
const DUX_OPT_REDIR    = 'dux_redirects';

/* ==========================================================================
 * 1. Firmendaten
 * ======================================================================= */

/** Alle Felder der Einstellungsseite: Schlüssel => [Label, Typ, Hinweis]. */
function dux_firma_felder(): array {
	return [
		'name'          => ['Marke / Anzeigename', 'text', 'Erscheint im Footer, in Titeln und strukturierten Daten.'],
		'unternehmen'   => ['Unternehmen (rechtlich)', 'text', 'Solange keine Firma dahintersteht: dein vollständiger Name. Später z. B. „Future Mate UG (haftungsbeschränkt)“.'],
		'zusatz'        => ['Zusatz unter dem Unternehmen', 'text', 'Optional, z. B. „Dux Aquila ist ein Angebot der …“.'],
		'inhaber'       => ['Inhaber / Vertreten durch', 'text', 'Bei einer UG: Geschäftsführer.'],
		'strasse'       => ['Straße und Hausnummer', 'text', ''],
		'plz'           => ['PLZ', 'text', ''],
		'ort'           => ['Ort', 'text', ''],
		'telefon'       => ['Telefon', 'text', 'Leer lassen, wenn keine Nummer angezeigt werden soll.'],
		'email'         => ['E-Mail', 'email', 'Empfänger für das Kontaktformular.'],
		'register'      => ['Registereintrag', 'text', 'z. B. „Amtsgericht Kiel, HRB 12345“. Leer = wird nicht angezeigt.'],
		'ustid'         => ['USt-IdNr.', 'text', 'Leer = wird nicht angezeigt.'],
		'kleinunternehmer' => ['Kleinunternehmer nach § 19 UStG', 'checkbox', 'Nur ein Hinweis für dich; wird nicht automatisch ausgegeben.'],
		'verantwortlich'=> ['Inhaltlich verantwortlich (§ 18 Abs. 2 MStV)', 'text', 'Name und Anschrift, falls abweichend. Leer = Inhaber + Anschrift.'],
		'gebiet'        => ['Servicegebiet', 'text', 'Kommagetrennt, z. B. „Henstedt-Ulzburg, Norderstedt, Kaltenkirchen, Quickborn, Hamburg“.'],
		'beschreibung'  => ['Standard-Beschreibung (SEO)', 'textarea', 'Für Seiten ohne eigene Meta-Beschreibung. 120–160 Zeichen.'],
		'sameas'        => ['Profile (sameAs)', 'textarea', 'Eine URL pro Zeile, z. B. GitHub, LinkedIn.'],
	];
}

function dux_firma(?string $feld = null): mixed {
	$defaults = [
		'name'   => 'Dux Aquila',
		'email'  => get_option('admin_email'),
		'gebiet' => 'Henstedt-Ulzburg, Norderstedt, Kaltenkirchen, Quickborn, Hamburg',
		'beschreibung' => 'Websites, Software und IT-Betreuung für kleine Unternehmen in Hamburg & Umland Nord – ein Ansprechpartner statt drei Dienstleister.',
	];
	$leer  = array_fill_keys(array_keys(dux_firma_felder()), '');
	$daten = array_merge($leer, $defaults, array_filter((array) get_option(DUX_OPT_FIRMA, []), fn($v) => $v !== ''));
	return $feld === null ? $daten : ($daten[$feld] ?? '');
}

add_action('admin_menu', function (): void {
	add_options_page('Firmendaten', 'Firmendaten', 'manage_options', 'dux-firma', 'dux_firma_seite');
});

add_action('admin_init', function (): void {
	register_setting('dux_firma', DUX_OPT_FIRMA, [
		'type'              => 'array',
		'sanitize_callback' => function ($input): array {
			$out = [];
			foreach (dux_firma_felder() as $key => [$label, $typ]) {
				$wert = $input[$key] ?? '';
				$out[$key] = match ($typ) {
					'email'    => sanitize_email((string) $wert),
					'textarea' => sanitize_textarea_field((string) $wert),
					'checkbox' => !empty($wert) ? '1' : '',
					default    => sanitize_text_field((string) $wert),
				};
			}
			return $out;
		},
	]);
	register_setting('dux_firma', DUX_OPT_FAVICON, [
		'type'              => 'integer',
		'sanitize_callback' => function ($v): int {
			$id = absint($v);
			return ($id && get_post_mime_type($id) === 'image/svg+xml') ? $id : 0;
		},
	]);
	register_setting('dux_firma', DUX_OPT_REDIR, [
		'type'              => 'string',
		'sanitize_callback' => fn($v): string => sanitize_textarea_field((string) $v),
	]);
});

function dux_firma_seite(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	$daten = dux_firma();
	echo '<div class="wrap"><h1>Firmendaten</h1>';
	echo '<p>Diese Angaben nutzen Impressum, Footer, Kontaktformular und die strukturierten Daten für Google. Ändert sich die Rechtsform (z. B. Wechsel zur Future Mate UG), reicht es, sie hier anzupassen.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields('dux_firma');
	echo '<table class="form-table" role="presentation">';
	foreach (dux_firma_felder() as $key => [$label, $typ, $hinweis]) {
		$id   = 'dux-' . $key;
		$name = DUX_OPT_FIRMA . '[' . $key . ']';
		$wert = (string) ($daten[$key] ?? '');
		echo '<tr><th scope="row"><label for="' . esc_attr($id) . '">' . esc_html($label) . '</label></th><td>';
		if ($typ === 'textarea') {
			echo '<textarea id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" rows="3" class="large-text">' . esc_textarea($wert) . '</textarea>';
		} elseif ($typ === 'checkbox') {
			echo '<input type="checkbox" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="1" ' . checked($wert, '1', false) . '>';
		} else {
			echo '<input type="' . esc_attr($typ) . '" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($wert) . '" class="regular-text">';
		}
		if ($hinweis !== '') {
			echo '<p class="description">' . esc_html($hinweis) . '</p>';
		}
		echo '</td></tr>';
	}
	$fav_id  = (int) get_option(DUX_OPT_FAVICON, 0);
	$fav_url = $fav_id ? (string) wp_get_attachment_url($fav_id) : '';
	echo '<tr><th scope="row">Logo</th><td><p>Das Logo im Header änderst du unter <a href="' . esc_url(admin_url('site-editor.php')) . '">Design → Editor</a> → Informationen → <em>Website-Logo</em> (SVG, PNG oder JPG). Ohne eigenes Logo zeigt das Theme den Knoten.</p></td></tr>';
	echo '<tr><th scope="row">Favicon (SVG)</th><td>';
	echo '<input type="hidden" id="dux-favicon" name="' . DUX_OPT_FAVICON . '" value="' . esc_attr((string) $fav_id) . '">';
	echo '<div id="dux-favicon-vorschau" style="width:64px;height:64px;border:1px solid #c3c4c7;border-radius:4px;display:flex;align-items:center;justify-content:center;background:#f6f7f7;margin-bottom:8px">' . ($fav_url ? '<img src="' . esc_url($fav_url) . '" alt="" style="max-width:56px;max-height:56px">' : '<span style="color:#787c82;font-size:11px">Theme</span>') . '</div>';
	echo '<button type="button" class="button" id="dux-favicon-waehlen">SVG auswählen</button> ';
	echo '<button type="button" class="button-link button-link-delete" id="dux-favicon-weg"' . ($fav_id ? '' : ' hidden') . '>Entfernen</button>';
	echo '<p class="description">Wird im Browser-Tab angezeigt. Leer = Knoten aus dem Theme. Für Handy-Startbildschirm und Link-Vorschauen zusätzlich unter Design → Editor → Informationen ein <em>Website-Icon</em> (PNG, 512 × 512) setzen – WordPress akzeptiert dort kein SVG.</p>';
	echo '</td></tr>';
	echo '<tr><th scope="row"><label for="dux-redirects">Weiterleitungen (301)</label></th><td>';
	echo '<textarea id="dux-redirects" name="' . DUX_OPT_REDIR . '" rows="5" class="large-text code">' . esc_textarea(dux_redirects_roh()) . '</textarea>';
	echo '<p class="description">Eine Regel pro Zeile: <code>/alter-pfad/ -&gt; /neues-ziel/</code>. Ziel darf auch eine volle URL oder ein Anker sein (<code>/#ueber</code>).</p>';
	echo '</td></tr></table>';
	submit_button();
	echo '</form>';
	echo '<h2>Shortcodes</h2><p><code>[dux_firma feld="telefon"]</code> · <code>[dux_firma feld="email" link="1"]</code> · <code>[dux_impressum]</code> · <code>[dux_kontakt]</code> · <code>[dux_jahr]</code></p>';
	echo '<h2>E-Mail-Versand</h2><p>Der Mailserver wird unter <a href="' . esc_url(admin_url('options-general.php?page=dux-smtp')) . '">Einstellungen → E-Mail-Versand</a> eingestellt.</p>';
	echo '</div>';
}

/* ---- Shortcodes für Firmendaten ---------------------------------------- */

add_action('admin_enqueue_scripts', function (string $hook): void {
	if ($hook !== 'settings_page_dux-firma') {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script('media-editor', <<<'JS'
document.addEventListener('DOMContentLoaded', () => {
	const feld = document.getElementById('dux-favicon');
	const vorschau = document.getElementById('dux-favicon-vorschau');
	const weg = document.getElementById('dux-favicon-weg');
	let rahmen;
	document.getElementById('dux-favicon-waehlen')?.addEventListener('click', () => {
		rahmen ??= wp.media({ title: 'Favicon (SVG) wählen', button: { text: 'Als Favicon verwenden' }, library: { type: 'image/svg+xml' }, multiple: false });
		rahmen.off('select').on('select', () => {
			const a = rahmen.state().get('selection').first().toJSON();
			if (a.mime !== 'image/svg+xml') { alert('Bitte eine SVG-Datei wählen.'); return; }
			feld.value = a.id;
			vorschau.innerHTML = '<img src="' + a.url + '" alt="" style="max-width:56px;max-height:56px">';
			weg.hidden = false;
		});
		rahmen.open();
	});
	weg?.addEventListener('click', () => {
		feld.value = '';
		vorschau.innerHTML = '<span style="color:#787c82;font-size:11px">Theme</span>';
		weg.hidden = true;
	});
});
JS);
});

/** URL des SVG-Favicons aus den Firmendaten (leer = keins gesetzt). Wird vom Theme genutzt. */
function dux_favicon_svg_url(): string {
	$id = (int) get_option(DUX_OPT_FAVICON, 0);
	return $id ? (string) wp_get_attachment_url($id) : '';
}

add_shortcode('dux_firma', function ($atts): string {
	$a    = shortcode_atts(['feld' => 'name', 'link' => '0'], $atts);
	$wert = (string) dux_firma($a['feld']);
	if ($wert === '') {
		return '';
	}
	if ($a['link'] === '1' && $a['feld'] === 'email') {
		return '<a href="mailto:' . esc_attr(antispambot($wert)) . '">' . esc_html(antispambot($wert)) . '</a>';
	}
	if ($a['link'] === '1' && $a['feld'] === 'telefon') {
		return '<a href="tel:' . esc_attr(preg_replace('/[^0-9+]/', '', $wert)) . '">' . esc_html($wert) . '</a>';
	}
	return esc_html($wert);
});

add_shortcode('dux_jahr', fn(): string => esc_html(wp_date('Y')));

add_shortcode('dux_impressum', function (): string {
	$f   = dux_firma();
	$zei = static fn(string ...$teile): string => implode('<br>', array_map('esc_html', array_filter($teile, fn($t) => trim($t) !== '')));
	$ort = trim(($f['plz'] ?? '') . ' ' . ($f['ort'] ?? ''));
	$h   = '<div class="dux-impressum">';
	$h  .= '<h2>Angaben gemäß § 5 DDG</h2><p>' . $zei($f['unternehmen'] ?: $f['inhaber'], $f['zusatz'] ?? '', $f['strasse'] ?? '', $ort) . '</p>';
	if (!empty($f['inhaber']) && !empty($f['unternehmen']) && $f['inhaber'] !== $f['unternehmen']) {
		$h .= '<p><strong>Vertreten durch:</strong> ' . esc_html($f['inhaber']) . '</p>';
	}
	$kontakt = [];
	if (!empty($f['telefon'])) {
		$kontakt[] = 'Telefon: ' . do_shortcode('[dux_firma feld="telefon" link="1"]');
	}
	if (!empty($f['email'])) {
		$kontakt[] = 'E-Mail: ' . do_shortcode('[dux_firma feld="email" link="1"]');
	}
	$h .= '<h2>Kontakt</h2><p>' . implode('<br>', $kontakt) . '</p>';
	if (!empty($f['register'])) {
		$h .= '<h2>Registereintrag</h2><p>' . esc_html($f['register']) . '</p>';
	}
	if (!empty($f['ustid'])) {
		$h .= '<h2>Umsatzsteuer-ID</h2><p>Umsatzsteuer-Identifikationsnummer gemäß § 27a UStG: ' . esc_html($f['ustid']) . '</p>';
	}
	$verantwortlich = $f['verantwortlich'] ?: $zei($f['inhaber'] ?: $f['unternehmen'], $f['strasse'] ?? '', $ort);
	$h .= '<h2>Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV</h2><p>' . ($f['verantwortlich'] ? esc_html($verantwortlich) : $verantwortlich) . '</p>';
	$h .= '<h2>Verbraucherstreitbeilegung</h2><p>Ich bin nicht bereit und nicht verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.</p>';
	return $h . '</div>';
});

/* ==========================================================================
 * 2. SEO: Titel, Beschreibung, Open Graph, JSON-LD
 * ======================================================================= */

add_action('init', function (): void {
	foreach (['page', 'post'] as $typ) {
		foreach (['dux_seo_titel', 'dux_seo_beschreibung'] as $key) {
			register_post_meta($typ, $key, [
				'type'          => 'string',
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => fn() => current_user_can('edit_posts'),
				'sanitize_callback' => 'sanitize_text_field',
			]);
		}
	}
});

add_action('add_meta_boxes', function (): void {
	add_meta_box('dux-seo', 'SEO', function (WP_Post $post): void {
		wp_nonce_field('dux_seo', 'dux_seo_nonce');
		$titel = (string) get_post_meta($post->ID, 'dux_seo_titel', true);
		$besch = (string) get_post_meta($post->ID, 'dux_seo_beschreibung', true);
		echo '<p><label for="dux-seo-titel"><strong>Titel</strong> (leer = Seitentitel)</label><input id="dux-seo-titel" name="dux_seo_titel" class="widefat" maxlength="70" value="' . esc_attr($titel) . '"></p>';
		echo '<p><label for="dux-seo-beschreibung"><strong>Meta-Beschreibung</strong> (120–160 Zeichen)</label><textarea id="dux-seo-beschreibung" name="dux_seo_beschreibung" class="widefat" rows="3" maxlength="200">' . esc_textarea($besch) . '</textarea></p>';
	}, ['page', 'post'], 'side');
});

add_action('save_post', function (int $post_id): void {
	if (!isset($_POST['dux_seo_nonce']) || !wp_verify_nonce(sanitize_key($_POST['dux_seo_nonce']), 'dux_seo')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || !current_user_can('edit_post', $post_id)) {
		return;
	}
	foreach (['dux_seo_titel', 'dux_seo_beschreibung'] as $key) {
		$wert = sanitize_text_field(wp_unslash($_POST[$key] ?? ''));
		$wert === '' ? delete_post_meta($post_id, $key) : update_post_meta($post_id, $key, $wert);
	}
});

function dux_seo_beschreibung(): string {
	if (is_singular()) {
		$eigen = (string) get_post_meta((int) get_queried_object_id(), 'dux_seo_beschreibung', true);
		if ($eigen !== '') {
			return $eigen;
		}
		if (!is_front_page()) {
			$excerpt = wp_strip_all_tags(get_the_excerpt(get_queried_object_id()));
			if ($excerpt !== '') {
				return wp_html_excerpt($excerpt, 158, '…');
			}
		}
	}
	return (string) dux_firma('beschreibung');
}

add_filter('pre_get_document_title', function (string $titel): string {
	if (is_singular()) {
		$eigen = (string) get_post_meta((int) get_queried_object_id(), 'dux_seo_titel', true);
		if ($eigen !== '') {
			return $eigen;
		}
	}
	return $titel;
});

add_filter('document_title_separator', fn(): string => '·');

add_action('wp_head', function (): void {
	$besch = dux_seo_beschreibung();
	$url   = is_singular() ? (string) get_permalink() : home_url(add_query_arg([]));
	$titel = wp_get_document_title();
	$tags  = [
		['name', 'description', $besch],
		['property', 'og:type', is_singular('post') ? 'article' : 'website'],
		['property', 'og:locale', 'de_DE'],
		['property', 'og:site_name', (string) dux_firma('name')],
		['property', 'og:title', $titel],
		['property', 'og:description', $besch],
		['property', 'og:url', $url],
		['name', 'twitter:card', 'summary_large_image'],
	];
	if (is_singular() && has_post_thumbnail()) {
		$tags[] = ['property', 'og:image', (string) get_the_post_thumbnail_url(null, 'large')];
	} elseif ($icon = get_site_icon_url(512)) {
		$tags[] = ['property', 'og:image', $icon];
	}
	foreach ($tags as [$attr, $key, $wert]) {
		if ($wert !== '') {
			printf("<meta %s=\"%s\" content=\"%s\">\n", $attr, esc_attr($key), esc_attr($wert));
		}
	}
	if (is_front_page()) {
		echo '<script type="application/ld+json">' . wp_json_encode(dux_json_ld(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
	}
}, 1);

function dux_json_ld(): array {
	$f    = dux_firma();
	$data = [
		'@context'    => 'https://schema.org',
		'@type'       => 'ProfessionalService',
		'@id'         => home_url('/#organisation'),
		'name'        => $f['name'],
		'url'         => home_url('/'),
		'description' => $f['beschreibung'] ?: get_bloginfo('description'),
		'areaServed'  => array_values(array_filter(array_map(
			fn($o) => ['@type' => 'City', 'name' => trim($o)],
			explode(',', (string) $f['gebiet'])
		), fn($o) => $o['name'] !== '')),
		'knowsAbout'  => ['Webentwicklung', 'Softwareentwicklung', 'IT-Betreuung', 'Windows', 'Linux', 'Open Source'],
	];
	if (!empty($f['email'])) {
		$data['email'] = $f['email'];
	}
	if (!empty($f['telefon'])) {
		$data['telephone'] = $f['telefon'];
	}
	if (!empty($f['ort'])) {
		$data['address'] = array_filter([
			'@type'           => 'PostalAddress',
			'streetAddress'   => $f['strasse'] ?? '',
			'postalCode'      => $f['plz'] ?? '',
			'addressLocality' => $f['ort'],
			'addressCountry'  => 'DE',
		]);
	}
	if (!empty($f['inhaber'])) {
		$data['founder'] = ['@type' => 'Person', 'name' => $f['inhaber']];
	}
	if ($logo = get_site_icon_url(512)) {
		$data['logo'] = $logo;
	}
	$same = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($f['sameas'] ?? '')))));
	if ($same) {
		$data['sameAs'] = array_map('esc_url_raw', $same);
	}
	return $data;
}

/* Kern-Sitemap ohne Benutzer-Sitemap (verrät sonst Login-Namen). */
// Keine Benutzer, Kategorien und Schlagwörter in der Sitemap: auf einer Portfolio-Seite nur dünne Archivseiten.
add_filter('wp_sitemaps_add_provider', fn($provider, string $name) => in_array($name, ['users', 'taxonomies'], true) ? false : $provider, 10, 2);
add_filter('wp_sitemaps_taxonomies', fn(array $tax): array => array_diff_key($tax, ['post_format' => 1]));

/* ==========================================================================
 * 3. Härtung & Aufräumen
 * ======================================================================= */

if (!defined('DISALLOW_FILE_EDIT')) {
	define('DISALLOW_FILE_EDIT', true);
}

add_filter('xmlrpc_enabled', '__return_false');
add_action('plugins_loaded', function (): void {
	if (defined('XMLRPC_REQUEST') && XMLRPC_REQUEST) {
		status_header(403);
		exit('XML-RPC ist deaktiviert.');
	}
}, 0);
add_filter('xmlrpc_methods', fn(): array => []);
/**
 * Nonce für die Content Security Policy, einmal pro Anfrage.
 * Ohne Seiten-Cache (Lima) ist das unkritisch; mit einem Cache müsste die CSP mit ihm abgestimmt werden.
 */
function dux_csp_nonce(): string {
	static $nonce = null;
	return $nonce ??= base64_encode(random_bytes(18));
}

// Inline-Skripte von WordPress (Importmap, Speculation Rules) bekommen die Nonce.
add_filter('wp_inline_script_attributes', function (array $attr): array {
	$attr['nonce'] = dux_csp_nonce();
	return $attr;
});
add_filter('wp_script_attributes', function (array $attr): array {
	$attr['nonce'] = dux_csp_nonce();
	return $attr;
});

/**
 * Content Security Policy für das Frontend (wp_headers greift nicht im Admin).
 * Angemeldete Nutzer bekommen eine lockere Policy, damit Admin-Leiste und Vorschau funktionieren.
 */
function dux_csp(): string {
	$angemeldet = is_user_logged_in();
	$basis = [
		"default-src 'none'", // alles verboten, was unten nicht ausdrücklich erlaubt ist
		// Admin-Leiste: Gravatar-Bild und Dashicons (als data:-Schrift) nur für Angemeldete.
		$angemeldet ? "img-src 'self' data: https://secure.gravatar.com" : "img-src 'self' data:",
		$angemeldet ? "font-src 'self' data:" : "font-src 'self'",
		"style-src 'self' 'unsafe-inline'",
		"connect-src 'self'",
		"manifest-src 'self'",
		"object-src 'none'",
		"base-uri 'self'",
		"form-action 'self'",
		"frame-ancestors 'self'",
		'upgrade-insecure-requests',
	];
	$script = $angemeldet
		? "script-src 'self' 'unsafe-inline'"
		: "script-src 'self' 'nonce-" . dux_csp_nonce() . "'";
	return implode('; ', array_merge([$script], $basis));
}

add_filter('wp_headers', function (array $h): array {
	unset($h['X-Pingback']);
	// X-Content-Type-Options setzt Lima auf Serverebene für alle Dateien; doppelt gesendet ist der Header ungültig.
	$h['Referrer-Policy']         = 'same-origin';
	$h['X-Frame-Options']         = 'SAMEORIGIN';
	$h['Permissions-Policy']      = 'camera=(), microphone=(), geolocation=(), interest-cohort=()';
	$h['Content-Security-Policy'] = dux_csp();
	return $h;
});

remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');
add_filter('emoji_svg_url', '__return_false');
add_filter('the_generator', fn(): string => '');

/* Benutzer-Aufzählung verhindern: ?author=1 und /wp/v2/users für Gäste. */
add_action('template_redirect', function (): void {
	if (is_author() || isset($_GET['author'])) {
		wp_safe_redirect(home_url('/'), 301);
		exit;
	}
}, 0);
add_filter('rest_endpoints', function (array $e): array {
	if (!is_user_logged_in()) {
		unset($e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)']);
	}
	return $e;
});

/* Generische Login-Fehlermeldung. */
add_filter('login_errors', fn(): string => 'Anmeldung fehlgeschlagen.');

/* ---- Kommentare komplett aus ------------------------------------------- */

add_action('init', function (): void {
	foreach (get_post_types() as $typ) {
		if (post_type_supports($typ, 'comments')) {
			remove_post_type_support($typ, 'comments');
			remove_post_type_support($typ, 'trackbacks');
		}
	}
}, 100);
add_filter('comments_open', '__return_false', 20);
add_filter('pings_open', '__return_false', 20);
add_filter('comments_array', fn(): array => [], 10);
add_filter('feed_links_show_comments_feed', '__return_false');
add_action('admin_menu', function (): void {
	remove_menu_page('edit-comments.php');
	remove_submenu_page('options-general.php', 'options-discussion.php');
});
add_action('admin_bar_menu', fn(WP_Admin_Bar $bar) => $bar->remove_node('comments'), 100);
add_action('admin_init', function (): void {
	global $pagenow;
	if (in_array($pagenow, ['edit-comments.php', 'options-discussion.php'], true)) {
		wp_safe_redirect(admin_url());
		exit;
	}
	remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
});

/* ---- SVG-Upload nur für Admins, mit Prüfung ---------------------------- */

add_filter('upload_mimes', function (array $mimes): array {
	if (current_user_can('manage_options')) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
});

add_filter('wp_check_filetype_and_ext', function (array $data, string $file, string $filename) {
	if (str_ends_with(strtolower($filename), '.svg') && current_user_can('manage_options')) {
		$data['ext']  = 'svg';
		$data['type'] = 'image/svg+xml';
		$data['proper_filename'] = false;
	}
	return $data;
}, 10, 3);

add_filter('wp_handle_upload_prefilter', function (array $file): array {
	if (!str_ends_with(strtolower($file['name'] ?? ''), '.svg')) {
		return $file;
	}
	if (!current_user_can('manage_options')) {
		$file['error'] = 'SVG-Uploads sind nur für Administratoren erlaubt.';
		return $file;
	}
	$inhalt = (string) file_get_contents($file['tmp_name']);
	$verboten = '/<\s*script|<\s*foreignObject|\son[a-z]+\s*=|javascript\s*:|<!ENTITY|xlink:href\s*=\s*["\']\s*(?!#)|<\s*iframe|<\s*embed|<\s*object/i';
	if (preg_match($verboten, $inhalt)) {
		$file['error'] = 'Diese SVG enthält Skripte, Event-Handler oder externe Verweise und wurde aus Sicherheitsgründen abgelehnt.';
	}
	return $file;
});

/* Breite/Höhe aus viewBox lesen, damit SVGs als Logo korrekt skaliert werden. */
add_filter('wp_generate_attachment_metadata', function (array $meta, int $id): array {
	if (get_post_mime_type($id) !== 'image/svg+xml') {
		return $meta;
	}
	$datei = get_attached_file($id);
	$svg   = $datei && is_readable($datei) ? (string) file_get_contents($datei) : '';
	$w = $h = 0;
	if (preg_match('/viewBox\s*=\s*["\']\s*[-\d.]+[\s,]+[-\d.]+[\s,]+([\d.]+)[\s,]+([\d.]+)/i', $svg, $m)) {
		[$w, $h] = [(int) round((float) $m[1]), (int) round((float) $m[2])];
	} elseif (preg_match('/<svg[^>]*\swidth="([\d.]+)[^"]*"[^>]*\sheight="([\d.]+)/i', $svg, $m)) {
		[$w, $h] = [(int) round((float) $m[1]), (int) round((float) $m[2])];
	}
	if ($w > 0 && $h > 0) {
		$meta['width']  = $w;
		$meta['height'] = $h;
		$meta['file']   = _wp_relative_upload_path($datei);
		$meta['sizes']  = [];
	}
	return $meta;
}, 10, 2);

/* ==========================================================================
 * 4. E-Mail über SMTP – einstellbar unter Einstellungen → E-Mail-Versand
 *    Das Passwort wird verschlüsselt gespeichert (libsodium, Schlüssel aus den
 *    Salts der wp-config.php). Konstanten DUX_SMTP_* in der wp-config.php haben
 *    Vorrang, falls gesetzt.
 * ======================================================================= */

function dux_smtp_schluessel(): string {
	return sodium_crypto_generichash(wp_salt('auth') . wp_salt('secure_auth'), '', SODIUM_CRYPTO_SECRETBOX_KEYBYTES);
}

function dux_smtp_verschluesseln(string $klar): string {
	$nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
	return base64_encode($nonce . sodium_crypto_secretbox($klar, $nonce, dux_smtp_schluessel()));
}

function dux_smtp_entschluesseln(string $gespeichert): ?string {
	$roh = base64_decode($gespeichert, true);
	if ($roh === false || strlen($roh) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) {
		return null;
	}
	$klar = sodium_crypto_secretbox_open(
		substr($roh, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
		substr($roh, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
		dux_smtp_schluessel()
	);
	return $klar === false ? null : $klar;
}

function dux_smtp_per_konstanten(): bool {
	return defined('DUX_SMTP_HOST');
}

/** Aktive SMTP-Konfiguration oder null (= PHP-mail() des Servers). */
function dux_smtp_config(): ?array {
	if (dux_smtp_per_konstanten()) {
		$port = defined('DUX_SMTP_PORT') ? (int) DUX_SMTP_PORT : 587;
		return [
			'host'  => (string) DUX_SMTP_HOST,
			'port'  => $port,
			'krypt' => $port === 465 ? 'ssl' : 'tls',
			'user'  => defined('DUX_SMTP_USER') ? (string) DUX_SMTP_USER : '',
			'pass'  => defined('DUX_SMTP_PASS') ? (string) DUX_SMTP_PASS : '',
			'from'  => defined('DUX_SMTP_FROM') ? (string) DUX_SMTP_FROM : '',
		];
	}
	$o = (array) get_option(DUX_OPT_SMTP, []);
	if (empty($o['aktiv']) || empty($o['host'])) {
		return null;
	}
	return [
		'host'  => (string) $o['host'],
		'port'  => (int) ($o['port'] ?? 587),
		'krypt' => (string) ($o['krypt'] ?? 'tls'),
		'user'  => (string) ($o['user'] ?? ''),
		'pass'  => !empty($o['pass']) ? (string) dux_smtp_entschluesseln((string) $o['pass']) : '',
		'from'  => (string) ($o['from'] ?? ''),
	];
}

add_action('phpmailer_init', function ($mailer): void {
	$c = dux_smtp_config();
	if ($c === null) {
		return;
	}
	$mailer->isSMTP();
	$mailer->Host       = $c['host'];
	$mailer->Port       = $c['port'];
	$mailer->Timeout    = 15;
	$mailer->SMTPSecure = $c['krypt'] === 'keine' ? '' : $c['krypt'];
	$mailer->SMTPAutoTLS = $c['krypt'] !== 'keine';
	$mailer->SMTPAuth   = $c['user'] !== '';
	if ($mailer->SMTPAuth) {
		$mailer->Username = $c['user'];
		$mailer->Password = $c['pass'];
	}
	if ($c['from'] !== '') {
		$mailer->setFrom($c['from'], (string) dux_firma('name'), false);
	}
});

add_filter('wp_mail_from', function (string $from): string {
	$c = dux_smtp_config();
	return ($c && $c['from'] !== '') ? $c['from'] : $from;
});
add_filter('wp_mail_from_name', fn(): string => (string) dux_firma('name'));

/* ---- Einstellungsseite ------------------------------------------------- */

add_action('admin_menu', function (): void {
	add_options_page('E-Mail-Versand', 'E-Mail-Versand', 'manage_options', 'dux-smtp', 'dux_smtp_seite');
});

add_action('admin_init', function (): void {
	register_setting('dux_smtp', DUX_OPT_SMTP, [
		'type'              => 'array',
		'sanitize_callback' => function ($in): array {
			$alt = (array) get_option(DUX_OPT_SMTP, []);
			$in  = (array) $in;
			$out = [
				'aktiv' => !empty($in['aktiv']) ? '1' : '',
				'host'  => sanitize_text_field((string) ($in['host'] ?? '')),
				'port'  => max(1, min(65535, absint($in['port'] ?? 587))),
				'krypt' => in_array($in['krypt'] ?? '', ['tls', 'ssl', 'keine'], true) ? $in['krypt'] : 'tls',
				'user'  => sanitize_text_field((string) ($in['user'] ?? '')),
				'from'  => sanitize_email((string) ($in['from'] ?? '')),
				// Zweiter Durchlauf (WordPress bereinigt beim ersten Speichern doppelt): Werte übernehmen.
				'pass'  => array_key_exists('pass_neu', $in) ? (string) ($alt['pass'] ?? '') : (string) ($in['pass'] ?? $alt['pass'] ?? ''),
			];
			if (!array_key_exists('pass_neu', $in) && !empty($in['pass_geaendert'])) {
				$out['pass_geaendert'] = (string) $in['pass_geaendert'];
			}
			$neu = (string) wp_unslash($in['pass_neu'] ?? '');
			if (!empty($in['pass_loeschen'])) {
				$out['pass'] = '';
			} elseif ($neu !== '') {
				$out['pass'] = dux_smtp_verschluesseln($neu);
				$out['pass_geaendert'] = gmdate('c');
			}
			if (!isset($out['pass_geaendert']) && isset($alt['pass_geaendert']) && $out['pass'] !== '') {
				$out['pass_geaendert'] = $alt['pass_geaendert'];
			}
			return $out;
		},
	]);
});

/* Das Passwort-Option nicht bei jedem Seitenaufruf mitladen. */
add_action('add_option_' . DUX_OPT_SMTP, fn() => wp_set_option_autoload(DUX_OPT_SMTP, false));

function dux_smtp_seite(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	$o        = wp_parse_args((array) get_option(DUX_OPT_SMTP, []), ['aktiv' => '', 'host' => '', 'port' => 587, 'krypt' => 'tls', 'user' => '', 'from' => '', 'pass' => '']);
	$gesperrt = dux_smtp_per_konstanten();
	$dis      = $gesperrt ? ' disabled' : '';
	$pass_ok  = $o['pass'] !== '' && dux_smtp_entschluesseln((string) $o['pass']) !== null;

	echo '<div class="wrap"><h1>E-Mail-Versand</h1>';
	if ($gesperrt) {
		echo '<div class="notice notice-info"><p>Die Zugangsdaten stehen als <code>DUX_SMTP_*</code> in der <code>wp-config.php</code> und haben Vorrang. Um sie hier zu verwalten, die Konstanten dort entfernen.</p></div>';
	}
	if (isset($_GET['dux_test'])) {
		$ok  = $_GET['dux_test'] === 'ok';
		$msg = $ok ? 'Test-Mail wurde an ' . esc_html((string) dux_firma('email')) . ' gesendet.' : 'Versand fehlgeschlagen: ' . esc_html((string) get_transient('dux_smtp_fehler'));
		echo '<div class="notice notice-' . ($ok ? 'success' : 'error') . '"><p>' . $msg . '</p></div>';
	}
	if ($o['pass'] !== '' && !$pass_ok) {
		echo '<div class="notice notice-warning"><p>Das gespeicherte Passwort lässt sich nicht mehr entschlüsseln (vermutlich wurden die Salts in der <code>wp-config.php</code> geändert). Bitte neu eingeben.</p></div>';
	}

	echo '<form method="post" action="options.php">';
	settings_fields('dux_smtp');
	$n = DUX_OPT_SMTP;
	echo '<table class="form-table" role="presentation">';
	echo '<tr><th scope="row">SMTP verwenden</th><td><label><input type="checkbox" name="' . $n . '[aktiv]" value="1" ' . checked($o['aktiv'], '1', false) . $dis . '> Mails über den eigenen Mailserver senden</label><p class="description">Aus = PHP-Mailfunktion des Hosters (landet oft im Spam).</p></td></tr>';
	echo '<tr><th scope="row"><label for="dux-smtp-host">Server</label></th><td><input id="dux-smtp-host" class="regular-text" name="' . $n . '[host]" value="' . esc_attr($o['host']) . '" placeholder="mail.future-mate.de"' . $dis . '></td></tr>';
	echo '<tr><th scope="row"><label for="dux-smtp-port">Port</label></th><td><input id="dux-smtp-port" type="number" class="small-text" name="' . $n . '[port]" value="' . esc_attr((string) $o['port']) . '"' . $dis . '> ';
	echo '<select name="' . $n . '[krypt]"' . $dis . '>';
	foreach (['tls' => 'STARTTLS (587)', 'ssl' => 'SSL/TLS (465)', 'keine' => 'Keine – nur für Tests'] as $k => $l) {
		echo '<option value="' . $k . '" ' . selected($o['krypt'], $k, false) . '>' . esc_html($l) . '</option>';
	}
	echo '</select></td></tr>';
	echo '<tr><th scope="row"><label for="dux-smtp-user">Benutzer</label></th><td><input id="dux-smtp-user" class="regular-text" name="' . $n . '[user]" value="' . esc_attr($o['user']) . '" autocomplete="off"' . $dis . '></td></tr>';
	echo '<tr><th scope="row"><label for="dux-smtp-pass">Passwort</label></th><td>';
	echo '<input id="dux-smtp-pass" type="password" class="regular-text" name="' . $n . '[pass_neu]" value="" autocomplete="new-password" placeholder="' . ($pass_ok ? '•••••••• gespeichert – leer lassen zum Behalten' : 'Passwort eingeben') . '"' . $dis . '>';
	if ($pass_ok) {
		$wann = !empty($o['pass_geaendert']) ? wp_date('d.m.Y H:i', strtotime((string) $o['pass_geaendert'])) : '–';
		echo '<p class="description">Zuletzt geändert: ' . esc_html($wann) . ' · <label><input type="checkbox" name="' . $n . '[pass_loeschen]" value="1"' . $dis . '> Passwort löschen</label></p>';
	}
	echo '<p class="description">Wird verschlüsselt gespeichert und nie wieder angezeigt.</p></td></tr>';
	echo '<tr><th scope="row"><label for="dux-smtp-from">Absender-Adresse</label></th><td><input id="dux-smtp-from" type="email" class="regular-text" name="' . $n . '[from]" value="' . esc_attr($o['from']) . '" placeholder="website@duxaquila.de"' . $dis . '><p class="description">Muss zum Postfach passen, sonst lehnt der Server ab. Absendername = Marke aus den Firmendaten.</p></td></tr>';
	echo '</table>';
	if (!$gesperrt) {
		submit_button('Speichern');
	}
	echo '</form>';

	echo '<h2>Test</h2><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
	wp_nonce_field('dux_smtp_test');
	echo '<input type="hidden" name="action" value="dux_smtp_test">';
	echo '<p>Sendet eine Test-Mail an <strong>' . esc_html((string) dux_firma('email')) . '</strong> (E-Mail aus den Firmendaten). Vorher speichern.</p>';
	submit_button('Test-Mail senden', 'secondary', 'submit', false);
	echo '</form></div>';
}

add_action('admin_post_dux_smtp_test', function (): void {
	if (!current_user_can('manage_options')) {
		wp_die('Keine Berechtigung.', 403);
	}
	check_admin_referer('dux_smtp_test');
	$fehler = '';
	$merker = function (WP_Error $e) use (&$fehler): void {
		$fehler = $e->get_error_message();
	};
	add_action('wp_mail_failed', $merker);
	$ok = wp_mail(
		(string) dux_firma('email'),
		'[' . dux_firma('name') . '] Test-Mail',
		"Der Mailversand von " . home_url('/') . " funktioniert.\n\nServer: " . (dux_smtp_config()['host'] ?? 'PHP mail()') . "\nZeit: " . wp_date('d.m.Y H:i:s')
	);
	remove_action('wp_mail_failed', $merker);
	if (!$ok) {
		set_transient('dux_smtp_fehler', $fehler ?: 'unbekannter Fehler', 300);
	}
	wp_safe_redirect(add_query_arg('dux_test', $ok ? 'ok' : 'fehler', admin_url('options-general.php?page=dux-smtp')));
	exit;
});

/* ==========================================================================
 * 5. Kontaktformular (Honeypot + Zeitsperre + Ratenlimit, ohne Google)
 * ======================================================================= */

function dux_kontakt_token(int $zeit): string {
	return $zeit . '.' . substr(hash_hmac('sha256', (string) $zeit, wp_salt('nonce')), 0, 20);
}

add_shortcode('dux_kontakt', function (): string {
	$status = sanitize_key($_GET['kontakt'] ?? '');
	$h = '';
	if ($status === 'ok') {
		$h .= '<p class="dux-form-status is-ok" role="status">Danke! Ihre Nachricht ist angekommen. Ich melde mich innerhalb eines Werktags.</p>';
	} elseif ($status !== '') {
		$texte = [
			'pflicht'   => 'Bitte füllen Sie Name, E-Mail und Nachricht aus und bestätigen Sie den Datenschutzhinweis.',
			'email'     => 'Die E-Mail-Adresse scheint nicht zu stimmen.',
			'schnell'   => 'Das ging etwas zu schnell. Bitte senden Sie das Formular noch einmal ab.',
			'limit'     => 'Zu viele Anfragen in kurzer Zeit. Bitte versuchen Sie es später noch einmal oder schreiben Sie direkt eine E-Mail.',
			'inhalt'    => 'Ihre Nachricht enthält Code, HTML oder zu viele Links und wurde deshalb nicht versendet. Bitte schreiben Sie sie als reinen Text.',
			'lang'      => 'Die Nachricht ist zu lang (maximal 5000 Zeichen).',
			'versand'   => 'Die Nachricht konnte nicht versendet werden. Bitte schreiben Sie direkt an ' . esc_html(antispambot((string) dux_firma('email'))) . '.',
		];
		$h .= '<p class="dux-form-status is-fehler" role="alert">' . ($texte[$status] ?? 'Da ist etwas schiefgelaufen. Bitte versuchen Sie es noch einmal.') . '</p>';
	}
	$datenschutz = get_privacy_policy_url();
	$h .= '<form class="dux-form" method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
	$h .= '<input type="hidden" name="action" value="dux_kontakt">';
	$h .= '<input type="hidden" name="dux_t" value="' . esc_attr(dux_kontakt_token(time())) . '">';
	$h .= '<input type="hidden" name="dux_zurueck" value="' . esc_url(get_permalink() ?: home_url('/')) . '">';
	$h .= '<div class="dux-form-hp" aria-hidden="true"><label for="dux-website">Website</label><input type="text" id="dux-website" name="website" tabindex="-1" autocomplete="off"></div>';
	$h .= '<div class="dux-form-reihe"><p><label for="dux-name">Name</label><input id="dux-name" name="dux_name" type="text" required autocomplete="name" maxlength="120"></p>';
	$h .= '<p><label for="dux-email">E-Mail</label><input id="dux-email" name="dux_email" type="email" required autocomplete="email" maxlength="200"></p></div>';
	$h .= '<p><label for="dux-firma">Firma <span>(optional)</span></label><input id="dux-firma" name="dux_firma" type="text" autocomplete="organization" maxlength="160"></p>';
	$h .= '<p><label for="dux-thema">Worum geht es?</label><select id="dux-thema" name="dux_thema"><option>Website</option><option>Software</option><option>IT-Betreuung</option><option>Etwas anderes</option></select></p>';
	$h .= '<p><label for="dux-nachricht">Nachricht</label><textarea id="dux-nachricht" name="dux_nachricht" rows="5" required maxlength="5000"></textarea></p>';
	$h .= '<p class="dux-form-check"><input id="dux-ds" name="dux_ds" type="checkbox" value="1" required><label for="dux-ds">Ich bin einverstanden, dass meine Angaben zur Beantwortung meiner Anfrage verarbeitet werden.' . ($datenschutz ? ' Details in der <a href="' . esc_url($datenschutz) . '">Datenschutzerklärung</a>.' : '') . '</label></p>';
	$h .= '<p><button type="submit" class="wp-element-button">Nachricht senden →</button></p>';
	return $h . '</form>';
});

/**
 * true, wenn die Eingabe nach Code oder Link-Spam aussieht.
 * Abgelehnt werden: HTML-/Script-Tags, PHP-Tags, Event-Handler, javascript:/data:/vbscript:-URLs,
 * Template-/Shell-Konstrukte und mehr als zwei Links.
 */
function dux_kontakt_verdaechtig(string $text): bool {
	$muster = [
		'/<\s*\/?\s*(script|iframe|object|embed|svg|math|style|link|meta|base|form|input|img|a|body|html)\b/i',
		'/<\?(php|=)?/i',                       // PHP-Tags
		'/\bon[a-z]{3,}\s*=/i',                  // onload=, onclick= …
		'/\b(javascript|vbscript|data)\s*:/i',   // gefährliche URL-Schemata
		'/\{\{.*\}\}|\{%.*%\}|\$\{[^}]*\}/s',      // Template-Injection
		'/`[^`]*`|\$\([^)]*\)/',                 // Shell-Ausführung
		'/\b(base64_decode|eval|exec|system|passthru|shell_exec|assert)\s*\(/i',
	];
	foreach ($muster as $re) {
		if (preg_match($re, $text)) {
			return true;
		}
	}
	return preg_match_all('#(https?://|www\.)#i', $text) > 2;
}

function dux_kontakt_handler(): void {
	$zurueck = wp_validate_redirect(esc_url_raw(wp_unslash($_POST['dux_zurueck'] ?? '')), '') ?: home_url('/');
	$fertig  = static function (string $status) use ($zurueck): never {
		wp_safe_redirect(add_query_arg('kontakt', $status, $zurueck) . '#kontakt', 303);
		exit;
	};

	// Honeypot: Bots bekommen „ok“, damit sie nichts lernen.
	if (!empty($_POST['website'])) {
		$fertig('ok');
	}

	// Zeitsperre: Token muss gültig, mindestens 3 s und höchstens 1 Tag alt sein.
	$token = sanitize_text_field(wp_unslash($_POST['dux_t'] ?? ''));
	[$zeit] = array_pad(explode('.', $token), 1, '0');
	$zeit  = (int) $zeit;
	if (!hash_equals(dux_kontakt_token($zeit), $token) || time() - $zeit < 3 || time() - $zeit > DAY_IN_SECONDS) {
		$fertig('schnell');
	}

	// Einmal-Token: Jeder Formularaufruf darf genau einmal abgeschickt werden.
	$token_key = 'dux_tk_' . substr(hash('sha256', $token), 0, 32);
	if (get_transient($token_key)) {
		$fertig('schnell');
	}
	set_transient($token_key, 1, DAY_IN_SECONDS);

	// Ratenlimit: 5 Nachrichten pro Stunde und IP (nur als Hash gespeichert).
	$ip_hash = 'dux_rl_' . substr(hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . wp_salt('auth')), 0, 24);
	$anzahl  = (int) get_transient($ip_hash);
	if ($anzahl >= 5) {
		$fertig('limit');
	}

	$name      = sanitize_text_field(wp_unslash($_POST['dux_name'] ?? ''));
	$email     = sanitize_email(wp_unslash($_POST['dux_email'] ?? ''));
	$firma     = sanitize_text_field(wp_unslash($_POST['dux_firma'] ?? ''));
	$thema     = sanitize_text_field(wp_unslash($_POST['dux_thema'] ?? ''));
	$nachricht = sanitize_textarea_field(wp_unslash($_POST['dux_nachricht'] ?? ''));

	// Code- und Spam-Prüfung auf den ROHEN Eingaben (vor dem Bereinigen).
	$roh = implode("\n", array_map(
		fn($k) => (string) wp_unslash($_POST[$k] ?? ''),
		['dux_name', 'dux_email', 'dux_firma', 'dux_thema', 'dux_nachricht']
	));
	if (dux_kontakt_verdaechtig($roh)) {
		$fertig('inhalt');
	}

	if ($name === '' || $nachricht === '' || empty($_POST['dux_ds'])) {
		$fertig('pflicht');
	}
	if (!is_email($email)) {
		$fertig('email');
	}

	// Serverseitige Längengrenzen (der Browser-Check allein lässt sich umgehen).
	$name      = mb_substr($name, 0, 120);
	$firma     = mb_substr($firma, 0, 160);
	$thema     = in_array($thema, ['Website', 'Software', 'IT-Betreuung', 'Etwas anderes'], true) ? $thema : 'Etwas anderes';
	if (mb_strlen($nachricht) > 5000) {
		$fertig('lang');
	}

	set_transient($ip_hash, $anzahl + 1, HOUR_IN_SECONDS);

	$an      = (string) dux_firma('email');
	$betreff = sprintf('[%s] Anfrage %s von %s', dux_firma('name'), $thema, $name);
	$text    = "Name: {$name}\nE-Mail: {$email}\nFirma: " . ($firma ?: '–') . "\nThema: {$thema}\n\n{$nachricht}\n\n—\nGesendet über " . home_url('/');
	$ok      = wp_mail($an, $betreff, $text, [
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . str_replace(['"', '<', '>'], '', $name) . ' <' . $email . '>',
	]);
	$fertig($ok ? 'ok' : 'versand');
}
add_action('admin_post_nopriv_dux_kontakt', 'dux_kontakt_handler');
add_action('admin_post_dux_kontakt', 'dux_kontakt_handler');

/* ==========================================================================
 * 6. Weiterleitungen (301)
 * ======================================================================= */

function dux_redirects_roh(): string {
	$roh = get_option(DUX_OPT_REDIR, null);
	return $roh === null ? "/aboutme/ -> /#ueber\n/tattoomate/ -> /#referenzen" : (string) $roh;
}

function dux_redirects(): array {
	$regeln = [];
	foreach (preg_split('/\R/', dux_redirects_roh()) as $zeile) {
		if (!str_contains($zeile, '->')) {
			continue;
		}
		[$von, $nach] = array_map('trim', explode('->', $zeile, 2));
		if ($von !== '' && $nach !== '') {
			$regeln['/' . trim($von, '/')] = $nach;
		}
	}
	return $regeln;
}

/** IDs von Seiten/Beiträgen, deren Adresse in der Weiterleitungsliste steht. */
function dux_redirect_post_ids(): array {
	static $ids = null;
	if ($ids !== null) {
		return $ids;
	}
	$ids = [];
	foreach (array_keys(dux_redirects()) as $pfad) {
		if ($pfad === '/') {
			continue;
		}
		$id = url_to_postid(home_url(trailingslashit($pfad)));
		if ($id > 0) {
			$ids[] = $id;
		}
	}
	return $ids = array_values(array_unique($ids));
}

/* Weitergeleitete Adressen gehören nicht in die Sitemap – Google soll nur echte Ziele sehen. */
add_filter('wp_sitemaps_posts_query_args', function (array $args): array {
	$ids = dux_redirect_post_ids();
	if ($ids) {
		$args['post__not_in'] = array_values(array_unique(array_merge((array) ($args['post__not_in'] ?? []), $ids)));
	}
	return $args;
});

add_action('template_redirect', function (): void {
	$pfad = '/' . trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
	$ziel = dux_redirects()[$pfad] ?? null;
	if ($ziel === null) {
		return;
	}
	$ziel = str_starts_with($ziel, 'http') ? $ziel : home_url($ziel);
	wp_redirect(esc_url_raw($ziel), 301, 'Dux Aquila');
	exit;
}, 1);
