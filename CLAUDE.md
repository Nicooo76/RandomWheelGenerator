# CLAUDE.md - AI Assistant Guide for RandomWheelGenerator

## Project Overview

**RandomWheelGenerator** (Glücksrad Deluxe) is a self-contained, single-file web application for spinning a customizable random wheel. It's built with PHP/HTML/CSS/JavaScript and requires no external dependencies or build process.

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
├── index.php      # Complete application (2,350 lines)
│   ├── HTML       # Lines 13-1161 (structure + SEO schema)
│   ├── CSS        # Lines 23-701 (styling + theming)
│   └── JavaScript # Lines 1109-2265 (all logic)
├── LICENSE        # MIT License
├── README.md      # Minimal project description
└── CLAUDE.md      # This file
```

## Architecture

### Single-File Design

The entire application lives in `index.php`. PHP is minimal (headers + date output); the app runs entirely client-side in the browser.

### Code Organization in index.php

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

Central state object (lines 1315-1329):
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

jQuery-like DOM selectors:
```javascript
const $ = (sel, el=document) => el.querySelector(sel)
const $$ = (sel, el=document) => Array.from(el.querySelectorAll(sel))
```

### Animation Pattern

Uses `requestAnimationFrame` with easing:
```javascript
function spinToIndex(targetIndex, bonusTurns) {
  // Uses easeOutCubic for natural deceleration
  // Duration: 5.2s - 9s based on turns
  // Minimum 8 turns + 0-4 random extra
}
```

### Security

- `escapeHtml()` prevents XSS in user input
- No external requests or file uploads
- Content-Type and X-Frame-Options headers set

## Core Functions Reference

### Entry Management

| Function | Purpose |
|----------|---------|
| `parseItems()` | Converts textarea to weighted items array (supports `"Pizza \| 3"` format) |
| `applyPreset(name)` | Loads predefined wheel configurations |

### Wheel Operations

| Function | Purpose |
|----------|---------|
| `draw()` | Renders the wheel to canvas |
| `spin()` | Main spin trigger with no-repeat logic |
| `spinToIndex(idx, bonusTurns)` | Animated spin to specific index |
| `pickIndex(excludeSet)` | Weighted random selection |

### Audio/Haptics

| Function | Purpose |
|----------|---------|
| `ensureAudio()` | Lazy init Web Audio context |
| `beep(freq, dur, type, gain)` | Synthesize tones |
| `tickSound()` | 880Hz tick during spin |
| `winSound()` | 3-note ascending chord |
| `vibe(ms)` | Vibration API wrapper |

### Data Operations

| Function | Purpose |
|----------|---------|
| `load()` | Restore from localStorage |
| `save()` | Persist state |
| `exportConfig()` | Export as JSON |
| `importConfig(json)` | Import configuration |
| `shareLink()` | Generate Base64 URL |
| `tryLoadFromURL()` | Load from share link |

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

### Theming

CSS variables for dark/light modes (lines 24-73):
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

## Common Modification Tasks

### Adding a New Preset

Edit the `PRESETS` object (lines 1334-1362):
```javascript
const PRESETS = {
  // ... existing presets
  newpreset: "Item1\nItem2 | 2\nItem3"  // weight syntax: "name | weight"
};
```

Then add button in HTML preset section.

### Changing Color Palette

Edit the `PALETTE` array (lines 1309-1313):
```javascript
const PALETTE = [
  "#79e2ff", "#6ef3b1", // ... 16 colors total
];
```

### Modifying Spin Physics

Adjust in `spinToIndex()` (lines 1672-1764):
- `minTurns` - Minimum wheel rotations (default: 8)
- `bonusTurns` - Random extra rotations (0-4)
- `duration` - Spin time (5.2s - 9s)

### Adding New Settings

1. Add UI toggle in HTML settings section
2. Add state property in state object
3. Add localStorage load/save in `load()`/`save()`
4. Bind event listener in events section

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

Simply upload `index.php` to any PHP-capable host.

## Important Notes for AI Assistants

1. **Single File:** All code is in `index.php`. Don't create separate JS/CSS files.
2. **No Dependencies:** Never add npm packages or CDN links.
3. **German UI:** User-facing text is in German.
4. **Browser APIs:** Use feature detection for optional APIs (vibration, clipboard).
5. **Escape User Input:** Always use `escapeHtml()` for user-provided content.
6. **State Management:** Modify the central state object, then call `save()` and `updateUI()`.
7. **Canvas Redraws:** After state changes affecting wheel, call `draw()`.
8. **Preserve Structure:** Maintain the existing code organization and comment sections.
