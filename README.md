# Dux Aquila – Theme & Core

WordPress-Block-Theme und mu-plugin für [duxaquila.de](https://duxaquila.de/) – IT & Webentwicklung aus Henstedt-Ulzburg.

Ohne Page Builder, ohne externe Schriften, ohne Tracking, ohne Cookie-Banner. Ziel: **null Plugins**.

| Teil | Pfad | Version |
| --- | --- | --- |
| Block-Theme | `themes/duxaquila/` | 1.6.1 |
| mu-plugin | `plugins/mu-plugins/duxaquila-core.php` | 1.5.2 |

## Voraussetzungen

- WordPress 6.6 oder neuer (getestet mit 7.1)
- PHP 8.1 oder neuer (nutzt `match`, `never` und Union-Typen – unter PHP 7.4 bricht die Seite schon beim Einlesen ab)
- PHP-Erweiterung `sodium` (Standard seit PHP 7.2) für das verschlüsselte SMTP-Passwort

## Installation

1. **Backup** von Dateien und Datenbank ziehen.
2. `plugins/mu-plugins/duxaquila-core.php` direkt nach `wp-content/mu-plugins/` kopieren.
   Wichtig: **nicht** in einen Unterordner – WordPress lädt mu-plugins nur auf oberster Ebene.
   Kontrolle: Plugins → Reiter „Unverzichtbar“.
3. Ordner `themes/duxaquila/` als ZIP (am einfachsten über `bin/release.sh`) über Design → Themes → Hochladen installieren und aktivieren.
4. **Einstellungen → Firmendaten** ausfüllen.
5. **Einstellungen → E-Mail-Versand** einrichten und Test-Mail senden.
6. Startseite anlegen: Seiten → Erstellen → Muster **„Startseite (komplett)“** → unter Einstellungen → Lesen als Homepage setzen.
7. Seite „Impressum“ mit dem Muster **„Impressum“** anlegen, Seite „Datenschutzerklärung“ befüllen.
8. Design → Editor → Informationen: **Website-Untertitel** setzen (wird Teil des Seitentitels), optional Website-Icon (PNG 512 × 512).

Updates: Theme-ZIP erneut hochladen → „Ersetzen“; `duxaquila-core.php` per FTP überschreiben.

## Einstellungen im Backend

| Was | Wo |
| --- | --- |
| Name, Anschrift, Kontakt, USt-ID, Servicegebiet, SEO-Beschreibung | Einstellungen → Firmendaten |
| 301-Weiterleitungen (`/alt/ -> /neu/`) | Einstellungen → Firmendaten |
| Favicon (SVG) | Einstellungen → Firmendaten |
| SMTP-Server, Passwort, Absender, Test-Mail | Einstellungen → E-Mail-Versand |
| Logo im Header | Design → Editor → Informationen → Website-Logo |
| Website-Icon (PNG, Handy & Link-Vorschau) | Design → Editor → Informationen → Website-Icon |
| SEO-Titel und Meta-Beschreibung je Seite | Seiten-Editor → Meta-Boxen → „SEO“ |

Ohne eigenes Logo bzw. Favicon zeigt das Theme den Knoten aus `assets/img/`.

## mu-plugin `duxaquila-core`

Ersetzt Yoast SEO, Complianz, reCAPTCHA, Akismet, WP Mail SMTP und Enhanced Media Library.

- **Firmendaten** als zentrale Quelle für Impressum, Footer, Kontaktformular und JSON-LD.
  Wechsel der Rechtsform (z. B. zur Future Mate UG) = Formularänderung, kein Umbau.
- **SEO:** Titel und Meta-Beschreibung je Seite, Open Graph, JSON-LD `ProfessionalService` mit Servicegebiet, Kern-Sitemap ohne Benutzer-Sitemap und ohne weitergeleitete Adressen.
- **Kontaktformular** `[dux_kontakt]` ohne Drittanbieter:
  - Honeypot, signierte Zeitsperre (3 s bis 24 h), Einmal-Token, Ratenlimit 5/h je IP (nur als Hash)
  - lehnt Code ab: HTML-/Script-/PHP-Tags, Event-Handler, `javascript:`, Template- und Shell-Konstrukte, `eval(` & Co., mehr als zwei Links
  - serverseitige Längengrenze (5000 Zeichen), Versand als `text/plain`, nichts in der Datenbank
- **SMTP** über die Admin-Seite; Passwort mit libsodium verschlüsselt (Schlüssel aus den Salts der `wp-config.php`), nicht autoloaded. Konstanten `DUX_SMTP_HOST`, `DUX_SMTP_PORT`, `DUX_SMTP_USER`, `DUX_SMTP_PASS`, `DUX_SMTP_FROM` in der `wp-config.php` haben Vorrang.
- **Härtung:** XML-RPC aus (403), keine Benutzer-Aufzählung (`?author=`, REST `/users`), Sicherheits-Header, Datei-Editor aus, Generator-Tag und Emoji-Skripte entfernt, Kommentare komplett deaktiviert.
- **SVG-Upload** nur für Admins, mit Prüfung auf Skripte und externe Verweise; Breite/Höhe werden aus der `viewBox` gelesen.

### Shortcodes

| Shortcode | Ausgabe |
| --- | --- |
| `[dux_firma feld="telefon"]` | ein Feld der Firmendaten |
| `[dux_firma feld="email" link="1"]` | E-Mail als geschützter `mailto:`-Link (`telefon` analog als `tel:`) |
| `[dux_impressum]` | komplettes Impressum aus den Firmendaten |
| `[dux_kontakt]` | Kontaktformular |
| `[dux_jahr]` | aktuelles Jahr |

## Repo-Struktur

```
bin/release.sh               Release-Pakete bauen
duxaquila-logos/             Logo-Entwürfe (Algiz-Adler, Binderune, Knoten)
plugins/mu-plugins/          duxaquila-core.php
themes/duxaquila/            Block-Theme
```

## Theme `duxaquila`

```
themes/duxaquila/
├── assets/
│   ├── css/theme.css        Styles (Farben/Schriften als CSS-Variablen aus theme.json)
│   ├── js/theme.js          Selbsttest, Betreuungs-Check, Runen – ohne Bibliotheken
│   ├── fonts/               IBM Plex Sans/Condensed/Mono, Noto Sans Runic (OFL, lokal)
│   └── img/                 Logo-Varianten, Knoten-Mark, Favicon
├── inc/sections/            Block-Markup der Startseiten-Abschnitte
├── parts/                   header.html, footer.html
├── patterns/                Muster: Startseite komplett + Abschnitte, Leistungsseiten, Impressum
├── templates/               front-page, page, page-ohne-titel, single, index, 404
├── functions.php
├── theme.json
└── style.css
```

**Startseiten-Abschnitte** (einzeln als Muster unter „Dux Aquila“ verfügbar):
Hero mit Status-Terminal · Selbsttest-Leiste · Leistungen · Referenz · Über mich · Betreuungs-Check · Kontakt

**Referenzen** (Muster „Seite: Referenzen“): Seite mit der Adresse `/referenzen/` anlegen, Vorlage „Seite ohne Titel“. Jede Referenz hat einen Anker (`#tattoomate`, `#futuremate`, `#funtasie`, `#bewerberbruecke`).

**Über mich** (Muster „Seite: Über mich“): Seite mit der Adresse `/ueber-mich/` anlegen, Vorlage „Seite ohne Titel“. Das Foto oben rechts ist ein Platzhalter: Gruppe „[foto andy]“ markieren, löschen und an der Stelle einen Bild-Block einfügen. Der Menüpunkt „/über-mich“ führt auf diese Seite.

**Betreuung** (Muster „Seite: Betreuung“): Seite mit der Adresse `/betreuung/` anlegen, Vorlage „Seite ohne Titel“. Enthält Abrechnung, Leistungen, Ablauf, Fernwartung, Grenzen, Kündigung und den Betreuungs-Check (`#check`). Der Menüpunkt „/betreuung“ führt auf diese Seite.

**Leistungsseiten** (Muster „Seite: Websites“, „Seite: Software“, „Seite: IT-Betreuung“): Seite mit der Adresse `/websites/`, `/software/` bzw. `/it-betreuung/` anlegen, Vorlage **„Seite ohne Titel“** wählen, Muster einfügen. Aufbau: Seitenkopf mit H1 · vier Leistungskarten · Vergleich bzw. Praxisbeispiel · Ablauf in vier Schritten · FAQ (aufklappbar) · Kontaktformular.

**Gimmicks**
- *Selbsttest:* misst Ladezeit und Cookies live im Browser des Besuchers – nichts wird übertragen.
- *Betreuungs-Check:* drei Ja/Nein-Fragen, Ergebnistexte stehen als `data-ergebnis`-Blöcke im HTML und sind dort editierbar.
- *Runen im Footer:* ᛞᚢᚲᛋ ᚨᚲᚹᛁᛚᚨ (D-U-K-S A-K-W-I-L-A, älteres Futhark) – Klick übersetzt.

**Gestaltung:** Schiefer `#111417`, Knochen `#E8E4DC`, Bronze `#C9925B`; IBM Plex Sans Condensed für Überschriften, Plex Mono für Labels und Navigation. Header klebt beim Scrollen; der Blur liegt auf `::before`, weil `backdrop-filter` am Header das mobile Vollbildmenü einsperren würde.

## Release bauen

```bash
bin/release.sh
```

Erwartet das Theme unter `themes/duxaquila/` und das mu-plugin unter `plugins/mu-plugins/` (anpassbar oben im Skript unter KONFIGURATION). Prüft PHP-Syntax und `theme.json`, gleicht die Versionen in den Headern mit `DUX_THEME_VERSION` / `DUX_CORE_VERSION` ab und legt `dist/duxaquila-theme-<version>.zip` und `dist/duxaquila-core-<version>.zip` an. Für eine neue Version beide Stellen hochzählen – bei Abweichung bricht das Skript ab.

## Lokal testen

WordPress + SQLite-Plugin, PHP-Server:

```bash
cd /pfad/zu/wordpress
PHP_CLI_SERVER_WORKERS=4 php -S localhost:8080
```

Theme und mu-plugin per Symlink nach `wp-content/themes/duxaquila` bzw. `wp-content/mu-plugins/` einbinden. Hinweis: Der PHP-Server liefert `/wp-sitemap.xml` nicht über WordPress aus (statische Dateiendung) – auf Apache/nginx funktioniert sie.

## Changelog

### Theme
- **1.6.1** – Barrierefreiheit: Links im Fließtext dezent unterstrichen (nicht nur über die Farbe erkennbar), Kontrast von „(optional)“ im Kontaktformular erhöht. Lighthouse-Barrierefreiheit auf allen Seiten 100.
- **1.6.0** – Betreuungs-Seite als Muster (individuelle Abrechnung, Leistungen, Ablauf, Fernwartung mit Anruf vor Zugriff, Grenzen, Kündigung und Herausgabe, Betreuungs-Check); Menüpunkt „/betreuung“ führt auf `/betreuung/`; IT-Betreuung verlinkt auf die neue Seite; neue Listenform `.dux-punkte` für Fließtext.
- **1.5.0** – Über-mich-Seite als Muster (Namensgeschichte, Werdegang als Zeitstrahl, Haltung, nebenberuflich mit Absicht); Menüpunkt „/über-mich“ führt auf `/ueber-mich/`; Link „mehr über mich“ auf der Startseite.
- **1.4.1** – Referenzen neu sortiert (TattooMate, FutureMate vor den Kundenprojekten), FutureMate ausführlich beschrieben, TattooMate mit SaaS/Self-Hosted und U18-Ablauf, Links auf tattoomate.de korrigiert.
- **1.4.0** – Referenzen-Seite als Muster (TattooMate, FutureMate, Funtasie, Bewerberbrücke) mit Sprungnavigation; Menüpunkt „/referenzen“ führt auf die neue Seite; Link „alle referenzen im detail“ auf der Startseite.
- **1.3.1** – Leistungsseiten und Impressum erscheinen als Startvorlage im Dialog „Vorlage auswählen“.
- **1.3.0** – Leistungsseiten als Muster (Websites, Software, IT-Betreuung) mit Ablauf-Schritten und FAQ; „mehr →“-Links in den Leistungskarten der Startseite.
- **1.2.0** – Header läuft beim Scrollen mit; Sprunglinks berücksichtigen die Header-Höhe; mobiles Menü dunkel statt weiß.
- **1.1.0** – Logo über „Website-Logo“ austauschbar (Fallback: Knoten), Favicon aus den Firmendaten.
- **1.0.1** – Knoten als Logo und Favicon.
- **1.0.0** – Erste Version.

### mu-plugin
- **1.5.2** – CSP mit `default-src 'none'`: nur ausdrücklich erlaubte Quellen werden geladen.
- **1.5.1** – `X-Content-Type-Options` wird nicht mehr gesendet, weil Lima ihn auf Serverebene setzt (doppelt = ungültig). Bei einem anderen Hoster prüfen und ggf. wieder aktivieren.
- **1.5.0** – Content Security Policy mit Nonce für das Frontend (keine Inline-Skripte ohne Nonce, keine fremden Quellen, `frame-ancestors`, `form-action`, `base-uri`, `object-src 'none'`); Referrer-Policy `same-origin`. Angemeldete Nutzer bekommen eine lockere Policy für die Admin-Leiste.
- **1.4.1** – Kategorien und Schlagwörter aus der Sitemap entfernt (nur noch Seiten und Beiträge).
- **1.4.0** – Adressen aus der Weiterleitungsliste fliegen automatisch aus der Sitemap.
- **1.3.0** – SMTP-Einstellungen im Backend, verschlüsseltes Passwort, Test-Mail mit Fehlermeldung.
- **1.2.0** – Kontaktformular gehärtet: Code- und Link-Filter, Einmal-Token, serverseitige Längengrenze, `text/plain`.
- **1.1.0** – Favicon-Auswahl (SVG), SVG-Metadaten.
- **1.0.0** – Erste Version.

## Lizenz

GPL-2.0-or-later. Schriften: SIL Open Font License 1.1 (siehe `themes/duxaquila/assets/fonts/LIZENZ.txt`).

Autor: [DuxAquila](https://duxaquila.de/)
