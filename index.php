<?php
// Rad.gauditz.com — Glücksrad Deluxe
// Sven Gauditz — gauditz.com

declare(strict_types=1);

// Security Headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: no-referrer-when-downgrade');
?><!doctype html>
<html lang="de" data-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="color-scheme" content="dark light">

  <title>Glücksrad Deluxe – Rad.gauditz.com</title>
  <meta name="description" content="Glücksrad Deluxe von gauditz.com: Einträge hinzufügen, drehen, Gewinner ziehen (auch N Gewinner), No-Repeat, Auto-Spin, Export/Import & Share-Link – alles lokal im Browser.">

  <link rel="stylesheet" href="css/style.css">
</head>
<body class="safeTop safeBottom">

  <canvas id="confetti"></canvas>

  <div class="wrap">

    <!-- TOPBAR -->
    <div class="topbar">
      <div class="brand">
        <div class="logo">🎡</div>
        <div>
          <h1>Glücksrad Deluxe</h1>
          <p>
            Trag deine Einträge ein, dreh das Rad und lass den Zufall entscheiden. Mit No-Repeat, Auto-Spin, N-Gewinner,
            Export/Import & Share-Link – alles läuft lokal im Browser.
          </p>
        </div>
      </div>

      <div class="topActions">
        <div class="pill"><span class="dot"></span> lokal & offline</div>
        <button class="btn btnGhost" id="toggleTheme" type="button" title="Hell/Dunkel">🌙 / ☀️</button>
        <button class="btn btnGhost" id="btnFullscreen" type="button" title="Fullscreen">⛶</button>
      </div>
    </div>

    <!-- MAIN GRID -->
    <div class="grid">

      <!-- LEFT: WHEEL -->
      <div class="card">

        <div class="cardPad">
          <div class="cardTitle">Glücksrad</div>
          <p class="cardSub">
            Tipp: <b>Space</b> oder <b>Enter</b> dreht. <b>N</b> zieht mehrere Gewinner. <b>R</b> reset. <b>T</b> Theme.
          </p>
        </div>

        <div class="stage">

          <!-- HUD -->
          <div class="hud">
            <div class="hudLeft">
              <div class="chip">Einträge: <b id="chipCount">0</b></div>
              <div class="chip">Drehungen: <b id="chipSpins">0</b></div>
            </div>
            <div class="hudRight">
              <div class="chip">Modus: <b id="chipMode">Fair</b></div>
            </div>
          </div>

          <!-- WHEEL -->
          <div class="wheelWrap">
            <div class="pointer"></div>
            <canvas id="wheel" width="900" height="900" aria-label="Glücksrad" role="img"></canvas>
            <div class="cap" id="capGo" title="Drehen">GO</div>
          </div>

        </div>

        <!-- STAGE BAR -->
        <div class="stageBar">
          <div class="btnRow">
            <button class="btn btnPrimary" id="btnSpin" type="button">🎡 Drehen</button>
            <button class="btn" id="btnAuto" type="button">⏱️ Auto</button>
            <button class="btn" id="btnRemoveWinner" type="button">➖ Gewinner entfernen</button>
          </div>

          <div class="btnRow" style="margin-top:10px;">
            <button class="btn" id="btnCopy" type="button">📋 Ergebnis kopieren</button>
            <button class="btn btnDanger" id="btnReset" type="button">↺ Reset</button>
          </div>
        </div>

        <!-- WINNER BANNER + TOOLS -->
        <div style="padding:12px 16px 16px; border-top:1px solid var(--stroke);">
          <div style="display:flex; gap:10px; align-items:center; justify-content:space-between; flex-wrap:wrap;">
            <div style="font-size:12px; color:var(--muted); font-weight:900;">Letztes Ergebnis</div>
            <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
              <button class="btn" id="btnShare" type="button" title="Share-Link kopieren">🔗 Share</button>
              <button class="btn" id="btnExport" type="button" title="Export JSON kopieren">⬇️ Export</button>
              <button class="btn" id="btnImport" type="button" title="Import JSON">⬆️ Import</button>
            </div>
          </div>

          <div id="winnerBanner" style="
            margin-top:12px;
            border:1px solid var(--stroke);
            border-radius:18px;
            padding:14px;
            background:rgba(0,0,0,.14);
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            flex-wrap:wrap;
          ">
            <div style="display:flex; align-items:center; gap:12px; min-width:0;">
              <div id="winnerBadge" style="
                width:44px;height:44px;border-radius:16px;
                border:1px solid var(--stroke);
                display:flex;align-items:center;justify-content:center;
                background:rgba(255,255,255,.06);
                font-weight:950;
              ">🎯</div>

              <div style="min-width:0;">
                <div id="winnerText" style="font-weight:950; font-size:16px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:560px;">
                  —
                </div>
                <div id="winnerSub" style="color:var(--muted2); font-size:12px; margin-top:2px;">
                  —
                </div>
              </div>
            </div>

            <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
              <button class="btn" id="btnDrawN" type="button" title="Mehrere Gewinner ziehen (ohne Duplikate)">🏆 Ziehe N</button>
              <button class="btn" id="btnNoRepeat" type="button" title="Wiederholungen vermeiden">🧠 No-Repeat: ON</button>
            </div>
          </div>
        </div>

      </div>

      <!-- RIGHT: CONTROL PANEL -->
      <div class="card panel">

        <!-- ENTRIES -->
        <div class="section">
          <div class="sectionHead">
            <div>
              <h3>Einträge</h3>
              <p>Eine Zeile = ein Segment<br>Optional Gewichtung: Name | 3</p>
            </div>
          </div>

          <div class="sectionBody">
            <textarea id="entriesInput" placeholder="Pizza
Burger | 2
Döner
Pasta
Salat">Pizza
Burger | 2
Sushi | 2
Pasta | 2
Döner
Salat</textarea>

            <div class="btnRow" style="margin-top:10px;">
              <select id="presetSelect" aria-label="Preset wählen" style="
                flex:1;
                border:1px solid var(--stroke);
                border-radius:14px;
                background:rgba(255,255,255,.06);
                color:var(--text);
                padding:12px 12px;
                font-weight:900;
                outline:none;
              ">
                <option value="custom">Preset wählen…</option>
                <option value="yesno">✅ Ja / ❌ Nein</option>
                <option value="food">🍕 Essen</option>
                <option value="teams">👥 Teams</option>
                <option value="chores">🧹 Haushalt</option>
                <option value="numbers">🔢 Zahlen 1–10</option>
              </select>
            </div>

            <div class="btnRow" style="margin-top:10px;">
              <button class="btn" id="btnShuffle" type="button">🔀 Mischen</button>
              <button class="btn" id="btnColors" type="button">🎨 Farben</button>
            </div>
          </div>
        </div>

        <!-- SETTINGS -->
        <div class="section">
          <div class="sectionHead">
            <div>
              <h3>Einstellungen</h3>
              <p>Animation, Zufall & Feedback</p>
            </div>
          </div>

          <div class="sectionBody">

            <div class="toggle">
              <div>
                <b>Fairer Modus</b>
                <span>Alle Einträge gleich wahrscheinlich</span>
              </div>
              <div class="switch" data-on="true" id="toggleFair">
                <div class="knob"></div>
              </div>
            </div>

            <div class="toggle">
              <div>
                <b>Sound</b>
                <span>Klick- & Gewinner-Sound</span>
              </div>
              <div class="switch" data-on="true" id="toggleSound">
                <div class="knob"></div>
              </div>
            </div>

            <div class="toggle">
              <div>
                <b>Haptik</b>
                <span>Vibration auf Mobilgeräten</span>
              </div>
              <div class="switch" data-on="true" id="toggleHaptic">
                <div class="knob"></div>
              </div>
            </div>

            <div class="toggle">
              <div>
                <b>Verlauf speichern</b>
                <span>History & Einstellungen im Browser behalten</span>
              </div>
              <div class="switch" data-on="true" id="toggleHistory">
                <div class="knob"></div>
              </div>
            </div>

            <div class="row2">
              <div class="field">
                <div class="labelRow">
                  <label for="autoEvery">Auto-Spin (Sek.)</label>
                  <span class="hint">0 = aus</span>
                </div>
                <input id="autoEvery" type="number" min="0" max="120" value="0">
              </div>

              <div class="field">
                <div class="labelRow">
                  <label for="drawCount">N Gewinner</label>
                  <span class="hint">1–10</span>
                </div>
                <input id="drawCount" type="number" min="1" max="10" value="1">
              </div>
            </div>

          </div>
        </div>

        <!-- STATS -->
        <div class="section">
          <div class="sectionHead">
            <div>
              <h3>Statistik</h3>
              <p>Seit dem letzten Reset</p>
            </div>
          </div>

          <div class="sectionBody">
            <div class="tiles">
              <div class="tile">
                <small>Drehungen</small>
                <b id="statSpins">0</b>
              </div>
              <div class="tile">
                <small>Einträge</small>
                <b id="statItems">0</b>
              </div>
              <div class="tile">
                <small>Top Ergebnis</small>
                <b id="statTop">—</b>
              </div>
            </div>
          </div>
        </div>

        <!-- HISTORY -->
        <div class="section">
          <div class="sectionHead">
            <div>
              <h3>Verlauf</h3>
              <p>Letzte Ergebnisse</p>
            </div>
          </div>

          <div class="sectionBody">
            <div class="history" id="historyList"></div>
          </div>
        </div>

      </div>
    </div>

    <!-- INFO CARD -->
    <div class="card" style="margin-top:16px;">
      <div class="cardPad">
        <h2 class="cardTitle">Flexibles Online-Glücksrad mit Gewichtung & fairem Modus</h2>
        <p class="cardSub">Volle Kontrolle oder komplette Fairness.</p>
      </div>

      <div class="sectionBody" style="color:var(--muted); line-height:1.7;">
        <p>
          Du entscheidest selbst, wie der Zufall arbeitet.
          Im <b>fairen Modus</b> haben alle Einträge exakt die gleiche Chance.
          Alternativ kannst du <b>Gewichtungen</b> vergeben,
          um bestimmte Optionen wahrscheinlicher zu machen.
        </p>

        <p>
          Ergänzt wird das Ganze durch Funktionen wie <b>No-Repeat</b>,
          <b>Auto-Spin</b> und das Ziehen von <b>mehreren Gewinnern</b>.
          Dadurch eignet sich das Glücksrad sowohl für Spiele als auch für strukturierte Entscheidungen.
        </p>
      </div>
    </div>

    <!-- FAQ CARD -->
    <div class="card" style="margin-top:16px;">
      <div class="cardPad">
        <div class="cardTitle">FAQ – Glücksrad Deluxe</div>
        <p class="cardSub">Kurz & knackig: Alles, was Besucher wissen wollen.</p>
      </div>

      <div class="sectionBody">
        <div id="faq" style="display:flex; flex-direction:column; gap:10px;">

          <div class="faqItem" style="border:1px solid var(--stroke); border-radius:18px; background:rgba(255,255,255,.04); overflow:hidden;">
            <button class="faqQ btn" type="button" style="width:100%; justify-content:space-between; border:none; border-radius:0; background:transparent;">
              <span>Wie funktioniert das Glücksrad?</span>
              <span class="faqIcon" style="font-weight:950;">+</span>
            </button>
            <div class="faqA" style="display:none; padding:0 14px 14px; color:var(--muted); line-height:1.5;">
              Du trägst deine Optionen als Zeilen ein (optional mit Gewichtung über <b>Name | Zahl</b>). Danach klickst du auf <b>Drehen</b> oder <b>GO</b>. Das Ergebnis erscheint sofort im Banner – inklusive Zeitstempel.
            </div>
          </div>

          <div class="faqItem" style="border:1px solid var(--stroke); border-radius:18px; background:rgba(255,255,255,.04); overflow:hidden;">
            <button class="faqQ btn" type="button" style="width:100%; justify-content:space-between; border:none; border-radius:0; background:transparent;">
              <span>Was bedeutet „Fairer Modus"?</span>
              <span class="faqIcon" style="font-weight:950;">+</span>
            </button>
            <div class="faqA" style="display:none; padding:0 14px 14px; color:var(--muted); line-height:1.5;">
              Im <b>fairen Modus</b> haben alle Einträge die gleiche Chance – egal welche Gewichtung du eingibst. Wenn fair aus ist, werden Gewichtungen berücksichtigt.
            </div>
          </div>

          <div class="faqItem" style="border:1px solid var(--stroke); border-radius:18px; background:rgba(255,255,255,.04); overflow:hidden;">
            <button class="faqQ btn" type="button" style="width:100%; justify-content:space-between; border:none; border-radius:0; background:transparent;">
              <span>Wie nutze ich Gewichtungen richtig?</span>
              <span class="faqIcon" style="font-weight:950;">+</span>
            </button>
            <div class="faqA" style="display:none; padding:0 14px 14px; color:var(--muted); line-height:1.5;">
              Schreib z.B. <b>Pizza | 3</b> und <b>Salat | 1</b>. Pizza hat dann (bei ausgeschaltetem Fair-Modus) ungefähr die dreifache Chance im Vergleich zu Salat.
            </div>
          </div>

          <div class="faqItem" style="border:1px solid var(--stroke); border-radius:18px; background:rgba(255,255,255,.04); overflow:hidden;">
            <button class="faqQ btn" type="button" style="width:100%; justify-content:space-between; border:none; border-radius:0; background:transparent;">
              <span>Was ist „No-Repeat"?</span>
              <span class="faqIcon" style="font-weight:950;">+</span>
            </button>
            <div class="faqA" style="display:none; padding:0 14px 14px; color:var(--muted); line-height:1.5;">
              <b>No-Repeat</b> versucht zu verhindern, dass zweimal direkt hintereinander das gleiche Ergebnis erscheint. Bei sehr wenigen Einträgen kann eine Wiederholung trotzdem vorkommen.
            </div>
          </div>

          <div class="faqItem" style="border:1px solid var(--stroke); border-radius:18px; background:rgba(255,255,255,.04); overflow:hidden;">
            <button class="faqQ btn" type="button" style="width:100%; justify-content:space-between; border:none; border-radius:0; background:transparent;">
              <span>Kann ich mehrere Gewinner auf einmal ziehen?</span>
              <span class="faqIcon" style="font-weight:950;">+</span>
            </button>
            <div class="faqA" style="display:none; padding:0 14px 14px; color:var(--muted); line-height:1.5;">
              Ja. Stell <b>N Gewinner</b> ein und klick auf <b>Ziehe N</b>. Dann werden mehrere verschiedene Gewinner gezogen (ohne Duplikate).
            </div>
          </div>

          <div class="faqItem" style="border:1px solid var(--stroke); border-radius:18px; background:rgba(255,255,255,.04); overflow:hidden;">
            <button class="faqQ btn" type="button" style="width:100%; justify-content:space-between; border:none; border-radius:0; background:transparent;">
              <span>Was macht Auto-Spin?</span>
              <span class="faqIcon" style="font-weight:950;">+</span>
            </button>
            <div class="faqA" style="display:none; padding:0 14px 14px; color:var(--muted); line-height:1.5;">
              Auto-Spin dreht automatisch alle X Sekunden. Mit <b>0</b> ist Auto-Spin aus. Ideal für kleine Challenges oder wenn du ohne Nachdenken immer wieder ziehen willst.
            </div>
          </div>

          <div class="faqItem" style="border:1px solid var(--stroke); border-radius:18px; background:rgba(255,255,255,.04); overflow:hidden;">
            <button class="faqQ btn" type="button" style="width:100%; justify-content:space-between; border:none; border-radius:0; background:transparent;">
              <span>Speichert das Tool meine Daten?</span>
              <span class="faqIcon" style="font-weight:950;">+</span>
            </button>
            <div class="faqA" style="display:none; padding:0 14px 14px; color:var(--muted); line-height:1.5;">
              Wenn <b>Verlauf speichern</b> aktiv ist, werden Einträge & Einstellungen <b>nur lokal im Browser</b> gespeichert. Es gibt keine Server-Speicherung und keine Übertragung deiner Inhalte.
            </div>
          </div>

          <div class="faqItem" style="border:1px solid var(--stroke); border-radius:18px; background:rgba(255,255,255,.04); overflow:hidden;">
            <button class="faqQ btn" type="button" style="width:100%; justify-content:space-between; border:none; border-radius:0; background:transparent;">
              <span>Wie funktionieren Share-Link, Export & Import?</span>
              <span class="faqIcon" style="font-weight:950;">+</span>
            </button>
            <div class="faqA" style="display:none; padding:0 14px 14px; color:var(--muted); line-height:1.5;">
              <b>Share</b> kopiert einen Link mit deiner Konfiguration. <b>Export</b> kopiert ein JSON. <b>Import</b> lädt ein JSON wieder rein. So kannst du Sets speichern oder mit Freunden teilen.
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="foot">
      © <?php echo date('Y'); ?> <a href="https://gauditz.com">gauditz.com</a> · Glücksrad Deluxe · lokal & datenschutzfreundlich
    </div>
    <p>&nbsp;</p>
  </div>

  <!-- Toast -->
  <div class="toast" id="toast" role="status" aria-live="polite" aria-atomic="true">
    <div class="tIcon" id="toastIcon">✨</div>
    <div class="tMsg" id="toastMsg"><b>Info</b><br>—</div>
    <button class="tClose" id="toastClose" type="button">✕</button>
  </div>

  <!-- JavaScript -->
  <script src="js/faq.js"></script>
  <script src="js/app.js"></script>

  <!-- SEO FAQ JSON-LD -->
  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@type":"FAQPage",
    "mainEntity":[
      {
        "@type":"Question",
        "name":"Wie funktioniert das Glücksrad?",
        "acceptedAnswer":{
          "@type":"Answer",
          "text":"Du trägst deine Optionen als Zeilen ein (optional mit Gewichtung über \"Name | Zahl\"). Danach klickst du auf „Drehen" oder „GO". Das Rad wählt per Zufall ein Segment aus und zeigt das Ergebnis an."
        }
      },
      {
        "@type":"Question",
        "name":"Was bedeutet „Fairer Modus"?",
        "acceptedAnswer":{
          "@type":"Answer",
          "text":"Im fairen Modus haben alle Einträge die gleiche Chance – unabhängig von einer Gewichtung. Ist der faire Modus aus, werden Gewichtungen berücksichtigt."
        }
      },
      {
        "@type":"Question",
        "name":"Was ist „No-Repeat"?",
        "acceptedAnswer":{
          "@type":"Answer",
          "text":"No-Repeat versucht zu verhindern, dass direkt zweimal hintereinander das gleiche Ergebnis gezogen wird. Wenn es nur sehr wenige Einträge gibt, kann eine Wiederholung trotzdem vorkommen."
        }
      },
      {
        "@type":"Question",
        "name":"Kann ich mehrere Gewinner gleichzeitig ziehen?",
        "acceptedAnswer":{
          "@type":"Answer",
          "text":"Ja. Stelle „N Gewinner" ein und klicke auf „Ziehe N". Es werden mehrere unterschiedliche Gewinner gezogen (ohne Duplikate)."
        }
      },
      {
        "@type":"Question",
        "name":"Was macht Auto-Spin?",
        "acceptedAnswer":{
          "@type":"Answer",
          "text":"Auto-Spin dreht das Rad automatisch in einem festen Intervall (Sekunden). Mit 0 Sekunden ist Auto-Spin deaktiviert."
        }
      },
      {
        "@type":"Question",
        "name":"Werden Daten gespeichert?",
        "acceptedAnswer":{
          "@type":"Answer",
          "text":"Wenn „Verlauf speichern" aktiv ist, werden Einträge, Einstellungen und Ergebnisse lokal im Browser gespeichert (LocalStorage). Es werden keine Daten an einen Server übertragen."
        }
      },
      {
        "@type":"Question",
        "name":"Wie funktioniert der Share-Link?",
        "acceptedAnswer":{
          "@type":"Answer",
          "text":"Mit „Share" wird ein Link kopiert, der deine Konfiguration enthält. Öffnet jemand den Link, wird das Rad automatisch mit deinen Einstellungen geladen."
        }
      },
      {
        "@type":"Question",
        "name":"Wie importiere oder exportiere ich meine Einstellungen?",
        "acceptedAnswer":{
          "@type":"Answer",
          "text":"Mit „Export" kopierst du ein JSON deiner Konfiguration. Mit „Import" kannst du ein JSON wieder einfügen und laden."
        }
      },
      {
        "@type":"Question",
        "name":"Warum ist das Tool datenschutzfreundlich?",
        "acceptedAnswer":{
          "@type":"Answer",
          "text":"Alles läuft direkt im Browser. Es gibt keine Accounts, kein Tracking und keine Server-Speicherung. Optional wird lokal im Browser gespeichert."
        }
      }
    ]
  }
  </script>

</body>
</html>
