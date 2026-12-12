# SPD Ortsverein – WordPress-Theme

Block-Theme (Full Site Editing) für SPD-Ortsvereine. Ortsneutral – per Website-Identität und Mustern an den eigenen Ortsverein anpassbar.
Für **WordPress 7**. Design in SPD-Rot, mit eigenem Bereich „Aktuelles" für längere Beiträge.

---

## Repo-Struktur

```
.
├─ spd-ortsverein/            ← das eigentliche Theme (nur dieser Ordner wird ausgeliefert)
│  ├─ style.css             ← Theme-Kopf + komplettes CSS
│  ├─ theme.json            ← Design-Tokens (Farben, Schriften, Layout)
│  ├─ functions.php
│  ├─ parts/                ← Kopf- und Fußbereich
│  ├─ templates/            ← Seiten-/Beitragsvorlagen
│  ├─ patterns/             ← Block-Patterns (Hero, Kontakt, Grillplatz …)
│  └─ blocks/               ← eigene Blöcke (z. B. hero-card, buildless)
├─ .github/workflows/       ← Action, die die Installations-ZIP baut
├─ LICENSE                  ← GPL-2.0
└─ README.md
```

> **Wichtig:** Im Repo liegt nur der **Code** (das Theme). Inhalte – also Seiten,
> Beiträge, Bilder – gehören **nicht** ins Git, sondern werden in WordPress gepflegt.

---

## Installation in WordPress

Schnellster Weg: die fertige ZIP aus dem neuesten [Release](../../releases) laden und in
WordPress unter **Design → Themes → Neu hinzufügen → Theme hochladen** installieren.

Die Schrift **Open Sans** ist lokal im Theme gebündelt (`assets/fonts/`, WOFF2, selbst
gehostet – DSGVO-konform) und zentral in der `theme.json` definiert. Eine Schriftinstallation
ist nicht nötig. Zum Ändern der Schrift genügt die `theme.json` (Font-Familie `open-sans`)
oder der Site-Editor unter *Stile → Typografie*.

### Ersteinrichtung

- **Logo:** unter *Design → Editor → Stile → Website-Identität* hochladen (der Header
  nutzt den Site-Logo-Block).
- **Menü:** unter *Design → Editor → Navigation* zusammenstellen (der Header nutzt einen
  leeren Navigations-Block – keine Links in der Vorlage).
- **Seiten anlegen:** `ueber-uns`, `aktivitaeten`, `grillplatz`, `kontakt`, `impressum`.
- **Startseite:** eine leere Seite „Startseite" anlegen, ihr im Seiten-Sidebar die
  Vorlage **„Seite (volle Breite)"** zuweisen und das Pattern **„Startseite (komplett)"**
  einfügen (Block-Inserter → Muster → SPD Ortsverein). Danach unter
  *Einstellungen → Lesen* als statische Startseite festlegen. Für die Beitragsübersicht
  eine Seite „Aktuelles" anlegen und dort als Beitragsseite zuweisen.

> Hinweis: Das Theme enthält bewusst **keine** `front-page.html`, damit die statische
> Startseite als normale, im Editor pflegbare Seite funktioniert.

---

## Weiterentwicklung – der Workflow

Bei Block-Themes wird vieles im **Site-Editor** geändert (Vorlagen, Stile, Navigation).
Diese Änderungen landen aber zunächst in der **WordPress-Datenbank**, nicht in den
Theme-Dateien. Damit Git die Quelle der Wahrheit bleibt, gilt:

1. Änderungen im Site-Editor vornehmen.
2. Mit dem Plugin **„Create Block Theme"** die Änderungen zurück in die Theme-Dateien
   exportieren (Befehl *„Änderungen ins Theme speichern"*).
3. Die geänderten Dateien in `spd-ortsverein/` committen und pushen.

CSS-Feinheiten lassen sich auch direkt in `spd-ortsverein/style.css` bearbeiten.

---

## Neue Version veröffentlichen

1. Versionsnummer in `spd-ortsverein/style.css` (Kopfzeile `Version:`) erhöhen.
2. Commit, dann ein Tag setzen und pushen:

   ```bash
   git tag v1.0.1
   git push origin v1.0.1
   ```

3. Die GitHub-Action baut automatisch eine installierbare ZIP und hängt sie an ein
   neues Release. Diese ZIP kann direkt in WordPress hochgeladen werden.

Die Action lässt sich auch manuell im Tab **Actions** auslösen (*workflow_dispatch*).

---

## Lizenz

GPL-2.0-or-later – siehe [LICENSE](LICENSE).
