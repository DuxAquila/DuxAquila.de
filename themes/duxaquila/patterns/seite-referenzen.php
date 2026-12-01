<?php
/**
 * Title: Seite: Referenzen
 * Slug: duxaquila/seite-referenzen
 * Categories: duxaquila
 * Block Types: core/post-content
 * Post Types: page
 * Description: Vier Referenzen: TattooMate, FutureMate, Funtasie, Bewerberbrücke. Seitenvorlage „Seite ohne Titel“ wählen.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"dux-abschnitt dux-seitenkopf","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull dux-abschnitt dux-seitenkopf"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">// referenzen</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"dux-seitentitel"} -->
<h1 class="wp-block-heading dux-seitentitel">Gebaut. Betrieben. Im Einsatz.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"dux-lead"} -->
<p class="dux-lead">Zwei eigene Produkte, zwei Kundenprojekte. Die eigenen zeigen, dass ich Software nicht nur abliefere, sondern selbst dauerhaft betreibe – mit allem, was dazugehört.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<nav class="dux-sprung" aria-label="Referenzen"><a href="#tattoomate">tattoomate</a><a href="#futuremate">futuremate</a><a href="#funtasie">funtasie</a><a href="#bewerberbruecke">bewerberbrücke</a></nav>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"tattoomate","align":"full","className":"dux-abschnitt","layout":{"type":"constrained"}} -->
<section id="tattoomate" class="wp-block-group alignfull dux-abschnitt"><!-- wp:columns {"align":"wide","className":"dux-referenz dux-fall"} -->
<div class="wp-block-columns alignwide dux-referenz dux-fall"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">// eigenes produkt · saas oder self-hosted</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">TattooMate</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Software für Tattoo- und Piercingstudios. Entstanden, um einem Studio die Papierformulare abzunehmen – heute in mehreren Studios im Einsatz. Wahlweise als SaaS oder selbst gehostet, die Daten bleiben beim Studio.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"dux-liste"} -->
<ul class="wp-block-list dux-liste"><!-- wp:list-item -->
<li>Digitale Einverständniserklärungen mit Unterschrift</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Eigener Ablauf für Kunden unter 18</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Kundenverwaltung und PDF-Dokumentation</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Newsletter mit Opt-in und SMTP-Versand</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Lizenzsystem mit versionierten Updates</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"dux-mehr"} -->
<p class="dux-mehr"><a href="https://tattoomate.de/" rel="noopener">tattoomate.de →</a> · <a href="/software/#praxis">mehr auf der Software-Seite →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:html -->
<table class="dux-vergleich">
<caption class="screen-reader-text">Technik hinter TattooMate</caption>
<thead><tr><th scope="col"><span class="screen-reader-text">Merkmal</span></th><th scope="col">eingesetzt</th></tr></thead>
<tbody>
<tr><th scope="row">Oberfläche</th><td>Next.js, TypeScript</td></tr>
<tr><th scope="row">Datenbank</th><td>MySQL mit Prisma</td></tr>
<tr><th scope="row">Anmeldung</th><td>Benutzerkonten mit Rollen</td></tr>
<tr><th scope="row">Betrieb</th><td>SaaS oder Self-Hosted</td></tr>
<tr><th scope="row">Instanzen</th><td>je Studio eine eigene</td></tr>
<tr><th scope="row">Updates</th><td>über einen eigenen Lizenzserver</td></tr>
</tbody>
</table>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"futuremate","align":"full","className":"dux-abschnitt is-style-flaeche","layout":{"type":"constrained"}} -->
<section id="futuremate" class="wp-block-group alignfull dux-abschnitt is-style-flaeche"><!-- wp:columns {"align":"wide","className":"dux-referenz dux-fall"} -->
<div class="wp-block-columns alignwide dux-referenz dux-fall"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">// eigenes produkt · website mit front- und backend</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">FutureMate</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Die Dachmarke für meine Studio-Software: TattooMate, BeautyMate und ToothMate. Dahinter steckt eine einzige Next.js-Anwendung, die alle Marken-Websites samt gemeinsamem Verwaltungs-Backend ausliefert.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"dux-liste"} -->
<ul class="wp-block-list dux-liste"><!-- wp:list-item -->
<li>Eine Codebasis, drei Domains – jede Marke mit eigenem Auftritt</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Zweisprachig, mit eigener Sitemap, robots.txt und llms.txt pro Marke</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Backend mit Rollen und Rechten: News, Anfragen, Support-Tickets, Lizenzen</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Kostenrechner, Demo-Anfragen und Rechtstexte direkt aus dem System</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Login mit Ratenbegrenzung, kritische Aktionen mit Bestätigung und Protokoll</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"dux-mehr"} -->
<p class="dux-mehr"><a href="https://future-mate.de/" rel="noopener">future-mate.de →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:html -->
<table class="dux-vergleich">
<caption class="screen-reader-text">FutureMate: Technik und Umfang</caption>
<thead><tr><th scope="col"><span class="screen-reader-text">Merkmal</span></th><th scope="col">umgesetzt mit</th></tr></thead>
<tbody>
<tr><th scope="row">Technik</th><td>Next.js, TypeScript</td></tr>
<tr><th scope="row">Datenbank</th><td>MySQL mit Prisma, Lizenzen getrennt</td></tr>
<tr><th scope="row">Marken</th><td>drei Domains, eine Codebasis</td></tr>
<tr><th scope="row">Sprachen</th><td>Deutsch, Englisch</td></tr>
<tr><th scope="row">Backend</th><td>Rollen, Rechte, Protokoll</td></tr>
<tr><th scope="row">Betrieb</th><td>eigene Server, eigener Mailserver</td></tr>
</tbody>
</table>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"funtasie","align":"full","className":"dux-abschnitt","layout":{"type":"constrained"}} -->
<section id="funtasie" class="wp-block-group alignfull dux-abschnitt"><!-- wp:columns {"align":"wide","className":"dux-referenz dux-fall"} -->
<div class="wp-block-columns alignwide dux-referenz dux-fall"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">// kunde · website + it-betreuung</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Funtasie Tattoo &amp; Piercing</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tattoo- und Piercingstudio in Hamburg-Lurup mit eigenem Großhandel. Die alte Website hing an einem Page Builder ohne gültige Lizenz – und damit auf PHP 7.4 fest.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"dux-liste"} -->
<ul class="wp-block-list dux-liste"><!-- wp:list-item -->
<li>Neubau als WordPress-Block-Theme, ohne Page Builder</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Großhandel (Funtasie Collection) prominent statt versteckt</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Künstler, Team und Neuigkeiten pflegt das Studio selbst</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Keine Einbindung von Meta-Diensten, keine externen Schriften</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Im Studio betreut: Windows Server, Arbeitsplätze, Fernwartung</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"dux-mehr"} -->
<p class="dux-mehr"><a href="https://funtasie-tattoo.de/" rel="noopener">funtasie-tattoo.de →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:html -->
<table class="dux-vergleich">
<caption class="screen-reader-text">Funtasie vorher und nachher</caption>
<thead><tr><th scope="col"><span class="screen-reader-text">Merkmal</span></th><th scope="col">vorher</th><th scope="col">nachher</th></tr></thead>
<tbody>
<tr><th scope="row">Plugins</th><td>19</td><td>2</td></tr>
<tr><th scope="row">PHP</th><td>7.4</td><td>8.x</td></tr>
<tr><th scope="row">Builder</th><td>WPBakery</td><td>keiner</td></tr>
<tr><th scope="row">Lizenz</th><td>abgelaufen</td><td>nicht nötig</td></tr>
<tr><th scope="row">IT im Studio</th><td>–</td><td>betreut</td></tr>
</tbody>
</table>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"bewerberbruecke","align":"full","className":"dux-abschnitt is-style-flaeche","layout":{"type":"constrained"}} -->
<section id="bewerberbruecke" class="wp-block-group alignfull dux-abschnitt is-style-flaeche"><!-- wp:columns {"align":"wide","className":"dux-referenz dux-fall"} -->
<div class="wp-block-columns alignwide dux-referenz dux-fall"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">// kunde · next.js-website</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Bewerberbrücke</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Social-Recruiting-Agentur aus Linden in Hessen, spezialisiert auf Pflegeeinrichtungen und soziale Träger. Die Website wurde neu in Next.js gebaut und von Squarespace auf einen eigenen Server umgezogen.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"dux-liste"} -->
<ul class="wp-block-list dux-liste"><!-- wp:list-item -->
<li>Zweisprachige Website auf Deutsch und Englisch</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Kontaktformular mit Versand über SMTP</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Eigener Verwaltungsbereich, für Suchmaschinen gesperrt</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Umzug inklusive DNS, SSL und Server-Konfiguration</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"dux-mehr"} -->
<p class="dux-mehr"><a href="https://bewerberbruecke.com/" rel="noopener">bewerberbruecke.com →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:html -->
<table class="dux-vergleich">
<caption class="screen-reader-text">Bewerberbrücke: eingesetzte Technik</caption>
<thead><tr><th scope="col"><span class="screen-reader-text">Merkmal</span></th><th scope="col">umgesetzt mit</th></tr></thead>
<tbody>
<tr><th scope="row">Technik</th><td>Next.js, TypeScript</td></tr>
<tr><th scope="row">Sprachen</th><td>Deutsch, Englisch</td></tr>
<tr><th scope="row">Formular</th><td>SMTP-Versand</td></tr>
<tr><th scope="row">Verwaltung</th><td>eigener Admin-Bereich</td></tr>
<tr><th scope="row">Hosting</th><td>eigener Server statt Squarespace</td></tr>
</tbody>
</table>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<?php include get_theme_file_path('inc/sections/kontakt.php'); ?>
