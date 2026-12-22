# WordPress-Variante

- `weltclub-theme/` – Theme ohne JavaScript, Webfonts, Page-Builder und externe Dienste
- `weltclub-kern/` – Plugin: Termine (eigener Inhaltstyp), Meta-Beschreibung, schema.org, Weiterleitungen, Datenschutz-Härtung, Ersteinrichtung

## Installation (neue, leere Installation, empfohlen)

1. ZIPs bauen: im Projektordner `npm run build && python3 wordpress/build.py`
2. In WordPress: Plugins > Installieren > `wordpress/dist/weltclub-kern.zip` hochladen und aktivieren
3. Design > Themes > `weltclub-theme.zip` hochladen und aktivieren
4. Werkzeuge > **Weltclub einrichten** > Jetzt einrichten
5. Beispielseite und „Hallo Welt“-Beitrag löschen
6. Einstellungen > Allgemein: Sprache der Website auf Deutsch stellen

## Auf der bestehenden Website

**Nur an einer Kopie testen (Staging), vorher Sicherung.** Die Einrichtung überschreibt nichts: Seiten mit gleicher Adresse (z. B. `beratung`) bleiben mit ihrem alten Inhalt stehen und enthalten dann Divi-Shortcodes. Sie müssen von Hand ersetzt werden. Neue Installation und anschließender Medienimport ist meist sauberer.

## Betrieb

- Termine: Menü „Termine“, Datum rechts in der Seitenleiste, Kurztext im Feld „Textauszug“
- Seiten-Cache beim Hoster oder per Plugin aktivieren; die Messwerte hängen stark vom Server ab
- WordPress, PHP und Plugins aktuell halten, Zwei-Faktor-Anmeldung einrichten
- In der Datenschutzerklärung ergänzen: Login-Cookies für Redaktionskonten, ggf. Sicherungs- oder Cache-Dienste
- Kontrolle: Einstellungen > Lesen, „Suchmaschinen davon abhalten“ muss beim Livegang aus sein

`weltclub-kern/inhalte.json` und `weltclub-theme/style.css` werden von `build.py` erzeugt. Getestet mit einer WordPress-6.7-Vorabversion, PHP 8.3 und SQLite; vor dem Einsatz auf der aktuellen Version mit MySQL prüfen.
