# Glücksrad Deluxe – Random Wheel Generator

Ein flexibles **Online-Glücksrad** mit Gewichtung, fairem Modus und vielen Optionen. Läuft vollständig im Browser – ohne Anmeldung, ohne Server-Datenbank, datenschutzfreundlich.

**Autor:** Sven Gauditz · [gauditz.com](https://gauditz.com)  
**Lizenz:** MIT (2026)

---

## Features

- **Einträge & Gewichtung** – Eine Zeile pro Segment, optional `Name | Gewicht` (z. B. `Pizza | 3`)
- **Fairer Modus** – Alle Einträge gleich wahrscheinlich, unabhängig von der Gewichtung
- **No-Repeat** – Verhindert (wenn möglich) dass zweimal hintereinander dasselbe Ergebnis kommt
- **N Gewinner** – Mehrere Gewinner auf einmal ziehen, ohne Duplikate
- **Gewinner entfernen** – Modus: Gewinner nach dem Zug vom Rad entfernen
- **Auto-Spin** – Rad dreht automatisch in konfigurierbarem Intervall
- **Sound & Haptik** – Klick-/Gewinner-Sound (Web Audio), Vibration auf Mobilgeräten
- **Export / Import** – Konfiguration als JSON exportieren oder aus Datei/Text importieren
- **Share-Link** – Link mit eingebetteter Konfiguration teilen
- **Verlauf** – Letzte Ergebnisse anzeigen, optional lokal speichern (localStorage)
- **Dark/Light** – Theme umschaltbar
- **Vollbild** – Vollbildmodus für Präsentationen
- **Tastatur** – Space/Enter drehen, N = N Gewinner, R = Reset, T = Theme, F = Fullscreen

---

## Schnellstart

**Voraussetzung:** PHP 7.1+ (oder ein anderer Webserver, der die Dateien ausliefert)

```bash
# Im Projektordner einen lokalen Server starten
php -S localhost:8000
```

Im Browser öffnen: **http://localhost:8000/index.php**

Ohne PHP kannst du die App auch über einen anderen lokalen Server (z. B. Python `http.server`, Node, oder direkt die `index.php` in einem Server-Root) ausliefern – die eigentliche Logik läuft im Browser (HTML/CSS/JS).

---

## Projektstruktur

```
RandomWheelGenerator/
├── index.php      # HTML-Gerüst, PHP-Header, SEO-Schema (FAQ JSON-LD)
├── css/
│   └── style.css  # Layout, Theming, responsive
├── js/
│   ├── app.js     # Rad-Logik, Canvas, Audio, State, Events
│   └── faq.js     # FAQ-Accordion
├── LICENSE
├── README.md
└── CLAUDE.md      # Hinweise für KI-Assistenten
```

Es werden **keine** externen Abhängigkeiten (npm, CDN) benötigt.

---

## Technik

| Bereich        | Technologie        |
|----------------|--------------------|
| Frontend       | HTML5, CSS3, Vanilla JavaScript |
| Darstellung    | Canvas 2D (Rad), CSS-Variablen (Themes) |
| Sound          | Web Audio API (synthetisierte Töne) |
| Speicherung    | localStorage (optional) |
| Haptik         | Vibration API (wenn unterstützt) |

---

## Tastaturkürzel

| Taste        | Aktion        |
|-------------|----------------|
| **Space** / **Enter** | Rad drehen |
| **N**       | N Gewinner ziehen |
| **R**       | Reset           |
| **T**       | Theme wechseln  |
| **F**       | Vollbild        |
| **Esc**     | Vollbild beenden |

---

## Datenschutz

- Keine Server-Speicherung, keine Accounts, kein Tracking.
- Optional: Einträge, Einstellungen und Verlauf werden **nur lokal** im Browser (localStorage) gespeichert.
- Share-Links enthalten die Konfiguration im URL-Parameter (Base64); keine Übertragung an Dritte außer beim Teilen des Links.

---

## Lizenz

MIT License. Siehe [LICENSE](LICENSE).
