=== SPD Ortsverein ===

Contributors: joscha82
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.2
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Bürgernahes Block-Theme (Full Site Editing) für SPD-Ortsvereine.

== Description ==

Klares, barrierearmes Design in SPD-Rot für WordPress 7. Das Theme bringt einen
eigenen Bereich für längere Beiträge ("Aktuelles") sowie wiederverwendbare Blöcke
und fertige Muster mit:

* Wiederverwendbare Blöcke: Hero-Zitatkarte und Download-Karte (mit Mediathek-Auswahl)
* Muster: Startseite, Kennzahlen-Streifen, Schwerpunkte, Aktuelles, Grillplatz,
  Kontakt, Personen-Raster (Team) und Politische Positionen
* Fixierter Kopfbereich, mobiles Overlay-Menü, getrennte Menüs für Kopf und Fuß
* Design-Tokens (Farben, Schriften, Seitenränder) zentral in der theme.json
* Vorbereitete Stile für Contact Form 7

Die Schrift (Open Sans) ist lokal im Theme gebündelt und wird selbst gehostet – kein
Abruf von externen Servern (DSGVO-konform). Definiert ist sie zentral in der theme.json
und lässt sich dort bzw. im Site-Editor an einer Stelle ändern.

== Installation ==

1. Theme als ZIP unter "Design > Themes > Neu hinzufügen > Theme hochladen" installieren und aktivieren.
3. Logo unter "Website-Identität" hinterlegen und Menüs unter "Design > Editor > Navigation" anlegen.
4. Startseite: leere Seite mit Vorlage "Seite (volle Breite)" anlegen, Muster "Startseite (komplett)"
   einfügen und unter "Einstellungen > Lesen" als statische Startseite festlegen.

== Changelog ==

= 1.1.2 =
* Updater robuster: "Erneut prüfen" holt jetzt immer frisch von GitHub (Cache-Bypass); kürzere Cache-Zeiten.

= 1.1.1 =
* Autor-Angabe auf "Joscha Arenz" gesetzt, Author URI auf das GitHub-Profil.

= 1.1.0 =
* Theme ortsneutral gemacht: alle festen "Dienheim"-Bezüge entfernt bzw. als Platzhalter oder über die Website-Identität konfigurierbar – nutzbar für beliebige SPD-Ortsvereine. Positionen-Muster mit generischen Platzhaltern.
* Theme-Selbstupdate aus öffentlichen GitHub-Releases (ohne Plugin/Token): Updates erscheinen direkt unter "Dashboard > Aktualisierungen".

= 1.0.22 =
* Hero-Zitatkarte: Schalter "Name & Initialen anzeigen" blendet jetzt die komplette Unterschrift aus (Trennstrich + Funktion inklusive).

= 1.0.20 =
* Fix: mobiles Overlay-Menü unter WordPress 7.2 – harte CSS-Overrides entfernt, Layout/Scrollen/Schließen übernimmt wieder der Core; nur noch dezentes Theming.

= 1.0.19 =
* Schriftsystem auf die WordPress-Typografie umgestellt (theme.json als zentrale Quelle). Open Sans lokal gebündelt/selbst gehostet, für die ganze Seite.

= 1.0.18 =
* Header-Button "Mitmachen" in der Mobilansicht kompakter (kleinere Schrift, kein Zeilenumbruch) – Header bleibt niedrig.

= 1.0.17 =
* Social-Media-Icons im Footer (nativer Social-Icons-Block, im Editor mit eigenen Links pflegbar).

= 1.0.16 =
* Gestaltete 404-Seite ("Diese Seite wurde vertagt.") mit großer 404 und Verweisen zur Startseite und zu den Beiträgen.

= 1.0.15 =
* Ordner und interne Bezeichner auf "spd-ortsverein" vereinheitlicht (Block-Namespaces, Muster-Slugs, Text-Domain, Kategorie).

= 1.0.14 =
* Umbenennung in "SPD Ortsverein", erweiterte Metadaten und Vorschaubild (screenshot.png).

= 1.0.13 =
* Neuer wiederverwendbarer Block "Download-Karte" (mit Datei-Auswahl aus der Mediathek).

= 1.0.12 =
* Positionen-Muster: editierbares Label statt festem "Position 0X"; universelles Einzel-Muster "Position (Abschnitt)".

= 1.0.11 =
* Neues Muster "Politische Positionen".

= 1.0.10 =
* Fix: mobiles Overlay-Menü (backdrop-filter entfernt); Mindest-Seitenrand über Root-Padding.

= 1.0.9 =
* Fixierter Kopfbereich; verbessertes mobiles Menü.

= 1.0.8 =
* Fix: Feldbreiten in Formularen (box-sizing).

= 1.0.7 =
* Stile für Contact Form 7 ergänzt.

= 1.0.6 =
* Neues Muster "Personen-Raster (Team)".

= 1.0.5 =
* Footer mit Welle und getrenntem Footer-Menü.

= 1.0.3 =
* Wiederverwendbarer Block "Hero-Zitatkarte".

= 1.0.0 =
* Erste Version.
