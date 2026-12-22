# Weltclub Dresden / Afropa e.V. – statische Website (Hugo)

```sh
npm ci
npm run dev            # Vorschau auf http://localhost:1313
npm run build          # Ergebnis in public/
npm run preview-build  # Testserver: für Suchmaschinen gesperrt (noindex)
```

Neuer Termin: Datei in `content/veranstaltungen/` anlegen (`title`, `description`, `date`, `allday`).

## Warum Hugo

| | Hugo | Jekyll | Eleventy | Astro |
|---|---|---|---|---|
| Installation | ein Programm | Ruby + Gems | Node + Pakete | Node + viele Pakete |
| Bildverarbeitung | eingebaut | Plugin | Plugin | eingebaut |
| Mehrsprachigkeit | eingebaut | Plugin | Plugin/Eigenbau | Routing eingebaut |
| Wartung für einen Verein | gering | mittel | mittel | höher |

Die Ladezeit hängt vor allem am ausgelieferten HTML, weniger am Generator: kein JavaScript, keine Webfonts, keine Drittanbieter, CSS inline.

## Suchmaschinen

Eindeutige Titel und Beschreibungen, Canonical, Sitemap, RSS, schema.org (NGO, Café, Event, Breadcrumbs), 301-Weiterleitungen der alten Adressen. PageRank entsteht durch Links von außen: Domain afropa.org behalten; Einträge bei Stadt Dresden, Kulturkalender, neustadt-ticker und Partnern auf die neuen Adressen prüfen; Google-Unternehmensprofil pflegen; Search Console einrichten.

## Vor dem Livegang (kein Rechtsrat)

- [ ] Alle gestrichelten Kästen auf den Seiten klären (`grep -rn "todo" content`)
- [ ] Datenschutzerklärung prüfen lassen; Hosting-Anbieter und AV-Vertrag eintragen
- [ ] Datenschutzbeauftragte*n benennen/eintragen (§ 38 BDSG; die Abschaffung der 20-Personen-Regel ist in Arbeit, aber noch nicht in Kraft)
- [ ] Verzeichnis der Verarbeitungstätigkeiten; Beratung verarbeitet besonders sensible Daten (Art. 9 DSGVO)
- [ ] Impressum mit Registerauszug abgleichen
- [ ] Förderhinweise und Logos nach den Bescheiden ergänzen
- [ ] Zustimmung der genannten Personen zu Namen und Mobilnummern bestätigen
- [ ] Bildrechte und Einwilligungen klären
- [ ] BFSG: nach erster Einschätzung für eine reine Infoseite nicht einschlägig; neu prüfen bei Ticketverkauf oder Buchung. Die Kleinstunternehmen-Ausnahme greift bei rund 40 Mitarbeitenden nicht.
- [ ] Positionspapier „Migration ist Teil der Lösung“ und weitere Downloads übernehmen

## Inhalte und Bilder übernehmen

`python3 scripts/import_wordpress.py` legt Originaltexte und Bilder als Entwürfe in `import/` ab (vor Abschalten der alten Seite ausführen).

## Veröffentlichen

`public/` auf einen Apache-Webspace laden; `.htaccess` liegt bei (HTTPS, Weiterleitungen, Sicherheits-Header, Caching). `.github/workflows/deploy.yml` (nur manuell gestartet) baut und lädt per rsync hoch (Secrets `SSH_KEY`, `SSH_KNOWN_HOSTS`, `SSH_TARGET`). GitHub Pages ignoriert `.htaccess`.

## Vorschau auf GitHub Pages

`.github/workflows/pages.yml` veröffentlicht bei jedem Push und täglich einen als Entwurf gekennzeichneten Stand mit `noindex`. Einmalig: Settings > Pages > Source: **GitHub Actions**. Die Sicherheits-Header und Weiterleitungen aus `.htaccess` wirken dort nicht.

## WordPress-Variante

Siehe [wordpress/README.md](wordpress/README.md).

## Logo und Fotos

Logo als `assets/images/logo.png` ablegen. Bild zu einem Termin: Datei nach `assets/images/`, im Termin `image: datei.jpg` und `imageAlt: "Beschreibung"`. In WordPress: Logo im Customizer, Fotos als Beitragsbild des Termins.
