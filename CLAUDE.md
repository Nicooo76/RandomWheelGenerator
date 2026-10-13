<!-- PROJECT-WRITE-BOUNDARY:2026-10-13 -->
## Verbindlicher Standort und Schreibgrenze

- Projektordner dieses Arbeitsstands: `/Users/nicooo/Developer/Tools/RandomWheelGenerator`. Projektgruppe: `/Users/nicooo/Developer/Tools/RandomWheelGenerator`.
- Dateien ausschließlich innerhalb dieses Projektordners anlegen, ändern, verschieben oder löschen. Geschwisterprojekte, andere Arbeitsstände, externe Unterlagen und frühere Standorte sind dadurch nicht freigegeben.
- Vor Schreibzugriffen den tatsächlichen Zielpfad einschließlich Symlinks auflösen; auch Build-, Test-, Export-, Backup- und Skriptziele prüfen. Verknüpfungen dürfen die Schreibgrenze nicht umgehen. Neue Arbeit am kanonischen Pfad beginnen.
- Bei Gruppenordnern zuerst den konkret beauftragten Unterprojektordner wählen; dessen Grenze gilt. Ein Auftrag für ein Unterprojekt erlaubt keine Änderungen an anderen Unterprojekten.
- Ausnahmen außerhalb dieser Grenze nur bei einer ausdrücklichen, passenden Beauftragung durch Sven. Bereits ausdrücklich beauftragte Auslieferungen bleiben auf die dafür benannten Ziele begrenzt. Ist eine zusätzliche Ausnahme nötig, vor dem betreffenden Schreibzugriff nachfragen; keine stillschweigende Ausweitung.
- Bestehende ausdrückliche Beauftragung: wichtige Ergebnisse in der passenden Tolaria-Projektnotiz speichern und zurücklesen. Diese eng begrenzte Dokumentation ist erlaubt; keine Secrets, Mailinhalte oder Kundendaten aufnehmen.
- Normale Git-Verwaltung dieses Arbeitsstands darf dessen zugehörige Git-Metadaten aktualisieren; bei verknüpften Worktrees ist das keine Freigabe zum Bearbeiten anderer Checkouts. Fremde Änderungen erhalten; nicht zurücksetzen, bereinigen oder mitstagen.
- Andere Projekte, insbesondere Campingportal, und gemeinsam genutzte Datenbankdienste nicht verändern. Keine Dienstneustarts, Migrationen oder Deployments allein aufgrund des Umzugs oder dieser Regeln. Datenbanktests nur isoliert und ohne Zugriff auf fremde Datenbestände.
- Bestehende Fach-, Sicherheits- und Versionsregeln gelten weiter. Diese Standortregel begründet keine Produktänderung und keinen Release.
- Diese Regeln sind Anweisungen für KIs, keine technisch erzwungene Dateisystem-Sandbox. Bereits laufende KI-Sitzungen müssen die Datei vor weiteren Änderungen erneut lesen.
<!-- END PROJECT-WRITE-BOUNDARY -->

# CLAUDE.md - AI Assistant Guide for RandomWheelGenerator

## Project Overview

**RandomWheelGenerator** (Glücksrad Deluxe) is a web application for spinning a customizable random wheel. It's built with PHP/HTML/CSS/JavaScript and requires no external dependencies or build process.

- **Author:** Sven Gauditz (gauditz.com)
- **License:** MIT (2026)
- **Language:** German UI ("Glücksrad" = "Wheel of Fortune")

## Quick Commands

```bash
# Run local development server
php -S localhost:8000

# Access at http://localhost:8000/index.php
```

No build tools, npm, or dependencies required.

## Repository Structure

```
RandomWheelGenerator/
├── index.php          # HTML template with PHP headers (~530 lines)
├── css/
│   └── style.css      # All styles (~700 lines)
├── js/
│   ├── faq.js         # FAQ accordion functionality (~40 lines)
│   └── app.js         # Main application logic (~900 lines)
├── LICENSE            # MIT License
├── README.md          # Project description
└── CLAUDE.md          # This file
```

## Architecture

### File Responsibilities

| File | Purpose |
|------|---------|
| `index.php` | HTML structure, PHP security headers, SEO schema |
| `css/style.css` | All styling, theming (dark/light), responsive design |
| `js/faq.js` | FAQ accordion toggle functionality |
| `js/app.js` | Wheel logic, state management, canvas rendering, audio |

### Code Organization in js/app.js

The JavaScript follows an IIFE pattern with logical sections:

| Section | Purpose |
|---------|---------|
| **Helpers** | Utility functions (`$`, `$$`, `clamp`, `escapeHtml`) |
| **Elements** | DOM element references (prefixed: `btn*`, `sw*`, `chip*`) |
| **State** | Central state object + global flags |
| **Presets** | 5 built-in wheel configurations |
| **Parsing** | `parseItems()` - text to weighted items |
| **Canvas** | `draw()`, `resizeWheel()` - wheel rendering |
| **Animation** | `spin()`, `spinToIndex()` - spin mechanics |
| **Audio** | Web Audio API synthesis (`beep`, `tickSound`, `winSound`) |
| **Particles** | `fireConfetti()` - celebration effect |
| **Events** | All event listeners and keyboard shortcuts |
| **Init** | `load()`, `init()` - startup sequence |

### State Management

Central state object in `js/app.js`:
```javascript
{
  items: [],              // Wheel entries with weight & color
  spins: 0,               // Total spins counter
  history: [],            // Last 20 results
  lastWinner: null,       // Avoid repeat logic
  removeWinnerMode: false,// Remove winner from wheel
  noRepeat: true,         // Skip last winner
  autoEvery: 0,           // Auto-spin interval (seconds)
  drawCount: 1            // Multiple winners count
}
```

## Key Technologies

| Technology | Usage |
|------------|-------|
| **PHP 7.1+** | Headers, inline date (minimal server use) |
| **Canvas 2D** | Wheel rendering |
| **Web Audio API** | Procedural sound synthesis |
| **localStorage** | Data persistence (key: `gauditz_wheel_deluxe_singlefile_v1`) |
| **Vibration API** | Haptic feedback |
| **CSS Variables** | Dark/light theming |

## Development Conventions

### Naming Conventions

- **DOM Elements:** camelCase with prefix (`btnSpin`, `swFair`, `chipCount`)
- **Functions:** Descriptive camelCase (`pickIndex`, `spinToIndex`, `fireConfetti`)
- **Constants:** UPPER_SNAKE_CASE (`LS_KEY`, `PALETTE`, `PRESETS`)
- **State props:** lowercase (`items`, `spins`, `history`)

### Helper Pattern

jQuery-like DOM selectors in `js/app.js`:
```javascript
const $ = (sel, el=document) => el.querySelector(sel)
const $$ = (sel, el=document) => Array.from(el.querySelectorAll(sel))
```

### Animation Pattern

Uses `requestAnimationFrame` with easing:
```javascript
function spinToIndex(winIdx, durationSec, power){
  // Uses easeOutCubic for natural deceleration
  // Duration: 5.2s - 9s based on turns
  // Minimum 8 turns + 0-4 random extra
}
```

### Security

- `escapeHtml()` prevents XSS in user input
- No external requests or file uploads
- Content-Type and X-Frame-Options headers set in PHP

## Core Functions Reference

### Entry Management (js/app.js)

| Function | Purpose |
|----------|---------|
| `parseItems()` | Converts textarea to weighted items array (supports `"Pizza \| 3"` format) |
| `applyPreset(name)` | Loads predefined wheel configurations |

### Wheel Operations (js/app.js)

| Function | Purpose |
|----------|---------|
| `draw()` | Renders the wheel to canvas |
| `spin()` | Main spin trigger with no-repeat logic |
| `spinToIndex(idx, duration, power)` | Animated spin to specific index |
| `pickIndex(excludeSet)` | Weighted random selection |

### Audio/Haptics (js/app.js)

| Function | Purpose |
|----------|---------|
| `ensureAudio()` | Lazy init Web Audio context |
| `beep(freq, dur, type, gain)` | Synthesize tones |
| `tickSound()` | 880Hz tick during spin |
| `winSound()` | 3-note ascending chord |
| `vibe(ms)` | Vibration API wrapper |

### Data Operations (js/app.js)

| Function | Purpose |
|----------|---------|
| `load()` | Restore from localStorage |
| `save()` | Persist state |
| `exportConfig()` | Export as JSON |
| `importConfig(json)` | Import configuration |
| `shareLink()` | Generate Base64 URL |
| `tryLoadFromURL()` | Load from share link |

## CSS Structure (css/style.css)

### Variables

CSS variables for dark/light modes:
```css
--bg1, --bg2, --bg3    /* Backgrounds */
--card, --stroke       /* Card styling */
--text, --muted        /* Text colors */
--accent, --accent2    /* Cyan/Green accents */
--warn, --danger       /* Yellow/Red alerts */
```

### Responsive Breakpoints

- `max-width: 980px` - Single column layout
- `max-width: 520px` - Mobile optimizations

## UI Features

### Keyboard Shortcuts

| Key | Action |
|-----|--------|
| `Space` / `Enter` | Spin |
| `N` | Draw N winners dialog |
| `R` | Reset |
| `T` | Toggle theme |
| `F` | Fullscreen |
| `Esc` | Exit fullscreen |

## Common Modification Tasks

### Adding a New Preset

Edit the `PRESETS` object in `js/app.js`:
```javascript
const PRESETS = {
  // ... existing presets
  newpreset: "Item1\nItem2 | 2\nItem3"  // weight syntax: "name | weight"
};
```

Then add button in HTML preset section in `index.php`.

### Changing Color Palette

Edit the `PALETTE` array in `js/app.js`:
```javascript
const PALETTE = [
  "#79e2ff", "#6ef3b1", // ... 16 colors total
];
```

### Modifying Spin Physics

Adjust in `spinToIndex()` in `js/app.js`:
- `minTurns` - Minimum wheel rotations (default: 8)
- `extraTurns` - Random extra rotations (0-4)
- `T` - Spin duration (5.2s - 9s)

### Adding New Settings

1. Add UI toggle in HTML settings section (`index.php`)
2. Add state property in state object (`js/app.js`)
3. Add localStorage load/save in `load()`/`save()` (`js/app.js`)
4. Bind event listener in events section (`js/app.js`)

### Styling Changes

All styles are in `css/style.css`:
- Theme colors: Edit `:root` and `html[data-theme="light"]` variables
- Component styles: Find by class name (`.card`, `.btn`, `.wheel`, etc.)
- Responsive: Edit `@media` queries at end of file

## Testing Notes

- Test in multiple browsers (Chrome, Firefox, Safari)
- Test responsive layouts at breakpoints
- Test with/without localStorage access
- Test audio with suspended AudioContext
- Test haptics on mobile devices
- Test share links encode/decode correctly

## Deployment

Requirements:
- PHP 7.1+ web server
- No database needed
- No build step required

Upload all files maintaining the directory structure:
```
/index.php
/css/style.css
/js/faq.js
/js/app.js
```

## Important Notes for AI Assistants

1. **File Structure:** CSS in `css/`, JS in `js/`, HTML template in `index.php`
2. **No Dependencies:** Never add npm packages or CDN links
3. **German UI:** User-facing text is in German
4. **Browser APIs:** Use feature detection for optional APIs (vibration, clipboard)
5. **Escape User Input:** Always use `escapeHtml()` for user-provided content
6. **State Management:** Modify the central state object, then call `save()` and `updateUI()`
7. **Canvas Redraws:** After state changes affecting wheel, call `draw()`
8. **Preserve Structure:** Keep CSS in css/, JS in js/, maintain separation of concerns
