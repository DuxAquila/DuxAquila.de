<?php
/**
 * Title: Startseite (komplett)
 * Slug: duxaquila/startseite
 * Categories: duxaquila
 * Block Types: core/post-content
 * Post Types: page
 * Description: Die komplette Startseite: Hero, Selbsttest, Leistungen, Referenz, Über mich, Betreuungs-Check, Kontakt.
 */
foreach (['hero', 'selbsttest', 'leistungen', 'referenz', 'ueber-mich', 'check', 'kontakt'] as $abschnitt) {
	include get_theme_file_path("inc/sections/{$abschnitt}.php");
	echo "\n\n";
}
