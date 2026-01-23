<?php
// Rad.gauditz.com — Glücksrad Deluxe (Single File)
// Sven Gauditz — gauditz.com
// Hinweis: Diese Datei ist komplett standalone (keine externen Assets nötig).

declare(strict_types=1);

// Optional: Security Header (kannst du im Hosting auch per Header setzen)
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: no-referrer-when-downgrade');
// CSP ist bei inline CSS/JS tricky – daher bewusst nicht aggressiv gesetzt.
?><!doctype html>
<html lang="de" data-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="color-scheme" content="dark light">

  <title>Glücksrad Deluxe – Rad.gauditz.com</title>
  <meta name="description" content="Glücksrad Deluxe von gauditz.com: Einträge hinzufügen, drehen, Gewinner ziehen (auch N Gewinner), No-Repeat, Auto-Spin, Export/Import & Share-Link – alles lokal im Browser.">

  <style>
    :root{
      --bg1:#0b1220;
      --bg2:#0e1a2f;
      --bg3:#0a0f1c;

      --card: rgba(255,255,255,.06);
      --card2: rgba(255,255,255,.04);
      --stroke: rgba(255,255,255,.12);

      --text: rgba(255,255,255,.92);
      --muted: rgba(255,255,255,.70);
      --muted2: rgba(255,255,255,.56);

      --accent: #79e2ff;
      --accent2:#6ef3b1;
      --warn:#ffd37a;
      --danger:#ff6b6b;

      --shadow: 0 30px 90px rgba(0,0,0,.45);
      --shadow2: 0 20px 60px rgba(0,0,0,.38);

      --radius: 22px;
      --radius2: 18px;

      --pad: 18px;
      --pad2: 14px;

      --max: 1240px;

      --focus: 0 0 0 4px rgba(121,226,255,.18);
    }

    html[data-theme="light"]{
      --bg1:#f2f7ff;
      --bg2:#eef3ff;
      --bg3:#ffffff;

      --card: rgba(0,0,0,.05);
      --card2: rgba(0,0,0,.03);
      --stroke: rgba(0,0,0,.10);

      --text: rgba(0,0,0,.88);
      --muted: rgba(0,0,0,.60);
      --muted2: rgba(0,0,0,.48);

      --shadow: 0 30px 90px rgba(0,0,0,.18);
      --shadow2: 0 20px 60px rgba(0,0,0,.14);

      --focus: 0 0 0 4px rgba(121,226,255,.24);
    }

    *{ box-sizing:border-box; }
    html, body{ height:100%; }
    body{
      margin:0;
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Apple Color Emoji","Segoe UI Emoji";
      color: var(--text);

      /* Wichtig: kein "Neustart" beim Scrollen -> fixed Background + cover */
      background:
        radial-gradient(1200px 800px at 20% 10%, rgba(121,226,255,.22), transparent 60%),
        radial-gradient(900px 700px at 85% 20%, rgba(110,243,177,.18), transparent 62%),
        radial-gradient(900px 700px at 60% 90%, rgba(255,211,122,.12), transparent 62%),
        linear-gradient(180deg, var(--bg1), var(--bg2) 55%, var(--bg3));
      background-attachment: fixed;
      background-size: cover;
      background-repeat: no-repeat;

      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      overflow-x:hidden;
    }

    /* iOS safe areas */
    .safeTop{ padding-top: env(safe-area-inset-top); }
    .safeBottom{ padding-bottom: env(safe-area-inset-bottom); }

    /* Confetti canvas overlay */
    #confetti{
      position:fixed;
      inset:0;
      pointer-events:none;
      z-index: 9999;
    }

    .wrap{
      width: min(var(--max), calc(100% - 28px));
      margin: 18px auto 30px;
    }

    /* Topbar */
    .topbar{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap: 16px;
      padding: 18px 18px 16px;
      border-radius: var(--radius);
      border: 1px solid var(--stroke);
      background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.03));
      box-shadow: var(--shadow2);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }

    .brand{
      display:flex;
      gap: 14px;
      align-items:flex-start;
      min-width: 0;
    }
    .logo{
      width: 48px;
      height: 48px;
      border-radius: 18px;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size: 22px;
      border: 1px solid var(--stroke);
      background: rgba(0,0,0,.18);
      flex: 0 0 auto;
      box-shadow: 0 10px 26px rgba(0,0,0,.25);
    }

    .brand h1{
      margin:0;
      font-size: 20px;
      line-height: 1.15;
      letter-spacing: .2px;
      font-weight: 950;
    }
    .brand p{
      margin: 6px 0 0;
      color: var(--muted);
      font-size: 13px;
      line-height: 1.35;
      max-width: 720px;
    }

    .topActions{
      display:flex;
      gap: 10px;
      align-items:center;
      flex-wrap:wrap;
      justify-content:flex-end;
    }
    .pill{
      display:flex;
      align-items:center;
      gap: 8px;
      padding: 10px 12px;
      border-radius: 999px;
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.04);
      font-size: 12px;
      color: var(--muted);
      font-weight: 850;
    }
    .pill .dot{
      width:10px;
      height:10px;
      border-radius:999px;
      background: var(--accent2);
      box-shadow: 0 0 0 3px rgba(110,243,177,.18);
      flex:0 0 auto;
    }

    /* Grid */
    .grid{
      margin-top: 16px;
      display:grid;
      grid-template-columns: 1.25fr .75fr;
      gap: 16px;
      align-items:start;
    }

    .card{
      border-radius: var(--radius);
      border: 1px solid var(--stroke);
      background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.03));
      box-shadow: var(--shadow);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      overflow:hidden;
    }

    .cardPad{
      padding: 16px 16px 10px;
      border-bottom: 1px solid var(--stroke);
      background: rgba(0,0,0,.12);
    }
    html[data-theme="light"] .cardPad{
      background: rgba(255,255,255,.55);
    }

    .cardTitle{
      margin:0;
      font-size: 15px;
      letter-spacing: .2px;
      font-weight: 950;
    }
    .cardSub{
      margin: 6px 0 0;
      color: var(--muted);
      font-size: 12px;
      line-height: 1.35;
    }

    /* Stage (wheel area) */
    .stage{
      position:relative;
      padding: 16px;
    }

    .hud{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 10px;
      flex-wrap:wrap;
      margin-bottom: 12px;
    }
    .hudLeft, .hudRight{
      display:flex;
      gap: 10px;
      flex-wrap:wrap;
    }
    .chip{
      padding: 9px 12px;
      border-radius: 999px;
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.04);
      font-size: 12px;
      font-weight: 900;
      color: var(--muted);
      display:flex;
      gap: 6px;
      align-items:center;
    }
    .chip b{
      color: var(--text);
      font-weight: 950;
    }

    .wheelWrap{
      position:relative;
      width: min(560px, 100%);
      margin: 0 auto;
      aspect-ratio: 1/1;
      display:grid;
      place-items:center;
    }

    #wheel{
      width: 100%;
      height: 100%;
      display:block;
      border-radius: 50%;
      filter: drop-shadow(0 30px 70px rgba(0,0,0,.55));
    }

    .pointer{
      position:absolute;
      top: -8px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 0;
      border-left: 16px solid transparent;
      border-right: 16px solid transparent;
      border-bottom: 30px solid rgba(255,255,255,.92);
      filter: drop-shadow(0 12px 18px rgba(0,0,0,.35));
      z-index: 5;
    }
    html[data-theme="light"] .pointer{
      border-bottom-color: rgba(0,0,0,.82);
    }

    .cap{
      position:absolute;
      width: 84px;
      height: 84px;
      border-radius: 26px;
      display:grid;
      place-items:center;
      font-weight: 950;
      letter-spacing: .4px;
      border: 1px solid var(--stroke);
      background: linear-gradient(180deg, rgba(255,255,255,.12), rgba(255,255,255,.06));
      box-shadow: 0 25px 60px rgba(0,0,0,.35);
      user-select:none;
      cursor:pointer;
      z-index: 6;
    }
    .cap:active{ transform: scale(.98); }

    /* Stage bar buttons */
    .stageBar{
      padding: 14px 16px 16px;
      border-top: 1px solid var(--stroke);
      background: rgba(0,0,0,.10);
    }
    html[data-theme="light"] .stageBar{
      background: rgba(255,255,255,.60);
    }

    .btnRow{
      display:flex;
      gap: 10px;
      flex-wrap:wrap;
    }
    .btn{
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.06);
      color: var(--text);
      border-radius: 16px;
      padding: 12px 14px;
      font-weight: 950;
      font-size: 13px;
      cursor:pointer;
      transition: .16s ease;
      min-height: 46px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      gap: 8px;
      user-select:none;
    }
    .btn:hover{
      transform: translateY(-1px);
      background: rgba(255,255,255,.10);
    }
    .btn:active{ transform: translateY(0); }
    .btn:focus{ outline:none; box-shadow: var(--focus); }

    .btnPrimary{
      border-color: rgba(121,226,255,.45);
      background: linear-gradient(180deg, rgba(121,226,255,.22), rgba(121,226,255,.10));
    }
    .btnDanger{
      border-color: rgba(255,107,107,.45);
      background: linear-gradient(180deg, rgba(255,107,107,.20), rgba(255,107,107,.10));
    }
    .btnGhost{
      min-height: 42px;
      padding: 10px 12px;
      border-radius: 14px;
    }

    /* Right panel */
    .panel{
      overflow: hidden;
    }
    .section{
      border-bottom: 1px solid var(--stroke);
    }
    .section:last-child{ border-bottom:0; }
    .sectionHead{
      padding: 14px 16px 10px;
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap: 12px;
      background: rgba(0,0,0,.08);
    }
    html[data-theme="light"] .sectionHead{
      background: rgba(255,255,255,.55);
    }
    .sectionHead h3{
      margin:0;
      font-size: 13px;
      font-weight: 950;
      letter-spacing: .2px;
    }
    .sectionHead p{
      margin: 6px 0 0;
      font-size: 12px;
      color: var(--muted);
      line-height: 1.3;
    }
    .sectionBody{
      padding: 14px 16px 16px;
    }

    textarea{
      width:100%;
      min-height: 210px;
      resize: vertical;
      border-radius: 18px;
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.05);
      color: var(--text);
      padding: 12px 12px;
      font-weight: 800;
      outline:none;
      line-height: 1.35;
    }
    textarea:focus{ box-shadow: var(--focus); }

    .toggle{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 12px;
      padding: 12px 12px;
      border-radius: 18px;
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.04);
      margin-bottom: 10px;
    }
    .toggle b{
      display:block;
      font-size: 13px;
      font-weight: 950;
    }
    .toggle span{
      display:block;
      margin-top: 4px;
      color: var(--muted2);
      font-size: 12px;
      line-height: 1.2;
    }

    .switch{
      width: 56px;
      height: 34px;
      border-radius: 999px;
      border: 1px solid var(--stroke);
      background: rgba(0,0,0,.18);
      position:relative;
      cursor:pointer;
      flex: 0 0 auto;
      box-shadow: inset 0 0 0 2px rgba(255,255,255,.03);
    }
    html[data-theme="light"] .switch{
      background: rgba(0,0,0,.08);
    }
    .switch .knob{
      position:absolute;
      top: 4px;
      left: 4px;
      width: 26px;
      height: 26px;
      border-radius: 14px;
      background: rgba(255,255,255,.86);
      box-shadow: 0 12px 25px rgba(0,0,0,.25);
      transition: .18s ease;
    }
    .switch[data-on="true"]{
      background: linear-gradient(180deg, rgba(121,226,255,.28), rgba(110,243,177,.18));
      border-color: rgba(121,226,255,.40);
    }
    .switch[data-on="true"] .knob{
      left: calc(100% - 4px - 26px);
    }

    .tiles{
      display:grid;
      grid-template-columns: repeat(3, minmax(0,1fr));
      gap: 10px;
    }
    .tile{
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.04);
      border-radius: 18px;
      padding: 12px;
      min-height: 72px;
      display:flex;
      flex-direction:column;
      justify-content:center;
      gap: 6px;
    }
    .tile small{
      color: var(--muted2);
      font-weight: 850;
      font-size: 12px;
    }
    .tile b{
      font-size: 15px;
      font-weight: 950;
      color: var(--text);
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }

    .history{
      display:flex;
      flex-direction:column;
      gap: 10px;
    }
    .hItem{
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.04);
      border-radius: 18px;
      padding: 12px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 12px;
    }
    .hLeft{
      display:flex;
      align-items:center;
      gap: 10px;
      min-width:0;
    }
    .hBadge{
      width: 40px;
      height: 40px;
      border-radius: 16px;
      border: 1px solid var(--stroke);
      display:flex;
      align-items:center;
      justify-content:center;
      background: rgba(0,0,0,.16);
      flex: 0 0 auto;
    }
    .hText{
      min-width:0;
    }
    .hText b{
      display:block;
      font-weight: 950;
      font-size: 13px;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
      max-width: 360px;
    }
    .hText small{
      display:block;
      margin-top: 4px;
      color: var(--muted2);
      font-weight: 850;
      font-size: 12px;
    }

    .foot{
      margin-top: 14px;
      color: var(--muted2);
      font-size: 12px;
      text-align:center;
      padding: 10px 0 0;
    }

    /* Inputs for autoEvery / drawCount */
    .row2{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: 8px;
    }
    .field{
      border: 1px solid var(--stroke);
      border-radius: 18px;
      background: rgba(255,255,255,.04);
      padding: 10px 12px;
    }
    .labelRow{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 8px;
      margin-bottom: 8px;
    }
    .labelRow label{
      font-size: 12px;
      font-weight: 950;
      color: var(--text);
    }
    .labelRow .hint{
      font-size: 12px;
      font-weight: 850;
      color: var(--muted2);
    }
    input[type="number"]{
      width:100%;
      border: 1px solid var(--stroke);
      border-radius: 14px;
      background: rgba(255,255,255,.06);
      color: var(--text);
      padding: 10px 10px;
      font-weight: 900;
      outline:none;
    }
    input[type="number"]:focus{ box-shadow: var(--focus); }

    /* ===== Toast ===== */
    .toast{
      position:fixed;
      right:18px;
      bottom:18px;
      z-index:99999;
      width:min(420px, calc(100vw - 36px));
      padding:14px 14px 14px 12px;
      border-radius:18px;
      border:1px solid var(--stroke);
      background: linear-gradient(180deg, rgba(255,255,255,.10), rgba(255,255,255,.05));
      box-shadow: 0 20px 70px rgba(0,0,0,.35);
      display:flex;
      gap:12px;
      align-items:flex-start;
      transform: translateY(20px);
      opacity:0;
      pointer-events:none;
      transition: .28s ease;
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
    .toast.show{
      transform: translateY(0);
      opacity:1;
      pointer-events:auto;
    }
    .toast .tIcon{
      width:44px;
      height:44px;
      border-radius:16px;
      border:1px solid var(--stroke);
      display:flex;
      align-items:center;
      justify-content:center;
      background: rgba(0,0,0,.18);
      font-size:20px;
      flex:0 0 auto;
    }
    .toast .tMsg{
      color: var(--muted);
      font-size:13px;
      line-height:1.35;
      min-width:0;
    }
    .toast .tMsg b{
      color: var(--text);
      font-weight:950;
    }
    .toast .tClose{
      margin-left:auto;
      border:none;
      background: rgba(255,255,255,.06);
      color: var(--text);
      border:1px solid var(--stroke);
      border-radius:14px;
      padding:10px 12px;
      font-weight:950;
      cursor:pointer;
      transition:.18s ease;
    }
    .toast .tClose:hover{
      transform: translateY(-1px);
      background: rgba(255,255,255,.10);
    }

    /* Mobile */
    @media (max-width: 980px){
      .grid{
        grid-template-columns: 1fr;
      }
      .brand p{ max-width: none; }
      .tiles{ grid-template-columns: 1fr 1fr; }
      .hText b{ max-width: 220px; }
    }

    @media (max-width: 520px){
      .wrap{ width: calc(100% - 18px); margin: 12px auto 22px; }
      .topbar{ padding: 14px; }
      .logo{ width:44px;height:44px;border-radius:16px; }
      .brand h1{ font-size: 18px; }
      .stage{ padding: 14px; }
      .cap{ width: 78px; height: 78px; border-radius: 24px; }
      .btn{ width: 100%; justify-content:center; }
      .btnRow{ flex-direction:column; }
      .row2{ grid-template-columns: 1fr; }
      .tiles{ grid-template-columns: 1fr; }
    }
  </style>
</head>
<!-- PART 2/4 – kompletter <body> (alles HTML) -->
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
          <span>Was bedeutet „Fairer Modus“?</span>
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
          <span>Was ist „No-Repeat“?</span>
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
	<script>
(() => {
  const faq = document.getElementById("faq");
  if(!faq) return;

  const items = Array.from(faq.querySelectorAll(".faqItem"));

  function closeAll(except){
    items.forEach(it=>{
      if(it === except) return;
      const a = it.querySelector(".faqA");
      const ic = it.querySelector(".faqIcon");
      if(a) a.style.display = "none";
      if(ic) ic.textContent = "+";
    });
  }

  items.forEach(it=>{
    const q = it.querySelector(".faqQ");
    const a = it.querySelector(".faqA");
    const ic = it.querySelector(".faqIcon");
    if(!q || !a || !ic) return;

    q.addEventListener("click", ()=>{
      const open = a.style.display !== "none" && a.style.display !== "";
      if(open){
        a.style.display = "none";
        ic.textContent = "+";
      }else{
        closeAll(it);
        a.style.display = "block";
        ic.textContent = "–";
      }
    });
  });

  // Optional: erstes Element geöffnet
  // const first = items[0];
  // first?.querySelector(".faqQ")?.click();
})();
</script>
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

<!-- PART 2/4 Ende -->
<!-- PART 3/4 – komplettes JavaScript (alle Features) -->
<script>
(() => {
  "use strict";

  /* =========================
     Helpers
  ========================== */
  const $  = (sel, el=document) => el.querySelector(sel);
  const $$ = (sel, el=document) => Array.from(el.querySelectorAll(sel));
  const clamp = (n, a, b) => Math.max(a, Math.min(b, n));
  const rnd = (a,b) => a + Math.random() * (b-a);

  const fmtTime = () => new Date().toLocaleTimeString();

  function escapeHtml(s){
    return String(s).replace(/[&<>"]/g, c => ({ "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;" }[c]));
  }

  function copyText(text){
    if (navigator.clipboard?.writeText) return navigator.clipboard.writeText(text);
    const ta = document.createElement("textarea");
    ta.value = text;
    document.body.appendChild(ta);
    ta.select();
    document.execCommand("copy");
    ta.remove();
    return Promise.resolve();
  }

  /* =========================
     Elements
  ========================== */
  const wheel = $("#wheel");
  const ctx = wheel.getContext("2d");

  const confetti = $("#confetti");
  const cctx = confetti.getContext("2d");

  const capGo = $("#capGo");

  const entriesInput = $("#entriesInput");

  const btnSpin = $("#btnSpin");
  const btnAuto = $("#btnAuto");
  const btnRemoveWinner = $("#btnRemoveWinner");
  const btnCopy = $("#btnCopy");
  const btnReset = $("#btnReset");

  const toggleTheme = $("#toggleTheme");
  const btnFullscreen = $("#btnFullscreen");

  const chipCount = $("#chipCount");
  const chipSpins = $("#chipSpins");
  const chipMode = $("#chipMode");

  const statSpins = $("#statSpins");
  const statItems = $("#statItems");
  const statTop = $("#statTop");

  const historyList = $("#historyList");

  const swFair = $("#toggleFair");
  const swSound = $("#toggleSound");
  const swHaptic = $("#toggleHaptic");
  const swHistory = $("#toggleHistory");

  const btnShare = $("#btnShare");
  const btnExport = $("#btnExport");
  const btnImport = $("#btnImport");
  const btnDrawN  = $("#btnDrawN");
  const btnNoRepeat = $("#btnNoRepeat");

  const winnerBadge  = $("#winnerBadge");
  const winnerText   = $("#winnerText");
  const winnerSub    = $("#winnerSub");

  const autoEveryEl = $("#autoEvery");
  const drawCountEl = $("#drawCount");

  const presetSelect = $("#presetSelect");
  const btnShuffle = $("#btnShuffle");
  const btnColors = $("#btnColors");

  // Toast
  const toastEl = $("#toast");
  const toastIcon = $("#toastIcon");
  const toastMsg = $("#toastMsg");
  const toastClose = $("#toastClose");
  let toastTimer = null;

  function showToast(icon, title, text){
    if(!toastEl) return;
    toastIcon.textContent = icon || "✨";
    toastMsg.innerHTML = `<b>${escapeHtml(title||"Info")}</b><br>${escapeHtml(text||"")}`;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(()=>toastEl.classList.remove("show"), 3200);
  }
  toastClose?.addEventListener("click", ()=>toastEl.classList.remove("show"));

  /* =========================
     Local Storage
  ========================== */
  const LS_KEY = "gauditz_wheel_deluxe_singlefile_v1";

  function readSwitch(el){ return el?.dataset?.on === "true"; }
  function setSwitch(el, on){ if(el) el.dataset.on = on ? "true" : "false"; }

  function load(){
    try{
      const raw = localStorage.getItem(LS_KEY);
      if(!raw) return null;
      return JSON.parse(raw);
    }catch(e){ return null; }
  }

  function save(){
    if(!readSwitch(swHistory)) return;
    try{
      localStorage.setItem(LS_KEY, JSON.stringify({
        entriesInput: entriesInput.value,
        fair: readSwitch(swFair),
        sound: readSwitch(swSound),
        haptic: readSwitch(swHaptic),
        historyEnabled: readSwitch(swHistory),
        history: state.history,
        spins: state.spins,
        lastWinner: state.lastWinner,
        removeWinnerMode: state.removeWinnerMode,
        noRepeat: state.noRepeat,
        autoEvery: state.autoEvery,
        drawCount: state.drawCount,
        theme: document.documentElement.getAttribute("data-theme") || "dark"
      }));
    }catch(e){}
  }

  function clearSaved(){
    try{ localStorage.removeItem(LS_KEY); }catch(e){}
  }

  /* =========================
     State + Palette
  ========================== */
  const PALETTE = [
    "#79e2ff","#6ef3b1","#ffd37a","#ff6b6b","#ffffff",
    "#2a9d8f","#e9c46a","#457b9d","#6d597a","#f4a261",
    "#e76f51","#a78bfa","#22c55e","#38bdf8","#fb7185","#facc15"
  ];

  let state = {
    items: [],
    spins: 0,
    history: [],
    lastWinner: null,
    lastIndex: null,
    removeWinnerMode: false,
    noRepeat: true,
    autoEvery: 0,
    drawCount: 1
  };

  let angle = 0;
  let spinning = false;
  let autoTimer = null;

  /* =========================
     Presets
  ========================== */
  const PRESETS = {
    yesno: [
      { label:"Ja",  weight:1 },
      { label:"Nein", weight:1 }
    ],
    food: [
      { label:"Pizza", weight:3 },
      { label:"Burger", weight:2 },
      { label:"Sushi", weight:2 },
      { label:"Pasta", weight:2 },
      { label:"Döner", weight:1 },
      { label:"Salat", weight:1 },
    ],
    teams: [
      { label:"Team Blau", weight:1 },
      { label:"Team Rot", weight:1 },
      { label:"Team Grün", weight:1 },
      { label:"Team Gelb", weight:1 },
    ],
    chores: [
      { label:"Müll raus", weight:1 },
      { label:"Spülmaschine", weight:1 },
      { label:"Staubsaugen", weight:1 },
      { label:"Wischen", weight:1 },
      { label:"Wäsche", weight:1 },
      { label:"Kochen", weight:1 },
    ],
    numbers: Array.from({length:10}, (_,i)=>({ label:String(i+1), weight:1 }))
  };

  /* =========================
     Parsing
  ========================== */
  function parseItems(text){
    const lines = String(text||"").split("\n").map(l=>l.trim()).filter(Boolean);
    const items = [];
    let ci = 0;

    for(const line of lines){
      const parts = line.split("|").map(p=>p.trim());
      const label = (parts[0]||"").slice(0,60).trim();
      if(!label) continue;

      let weight = 1;
      if(parts[1]){
        const w = Number(parts[1]);
        if(Number.isFinite(w)) weight = clamp(Math.round(w), 1, 999);
      }

      items.push({
        label,
        weight,
        color: PALETTE[ci++ % PALETTE.length]
      });

      if(items.length >= 60) break;
    }

    if(items.length < 2){
      return [
        {label:"Option A", weight:1, color:PALETTE[0]},
        {label:"Option B", weight:1, color:PALETTE[1]},
      ];
    }
    return items;
  }

  function applyPreset(key){
    const list = PRESETS[key];
    if(!list || list.length < 2) return;

    const items = [];
    for(let i=0;i<list.length;i++){
      items.push({
        label: list[i].label,
        weight: clamp(Number(list[i].weight || 1), 1, 999),
        color: PALETTE[i % PALETTE.length]
      });
    }
    state.items = items;
    entriesInput.value = state.items.map(it=>`${it.label} | ${it.weight}`).join("\n");
    draw();
    renderHistory();
    updateUI();
    save();
    showToast("🧠","Preset geladen", key);
  }

  /* =========================
     Weighted pick (with exclude)
  ========================== */
  function pickIndex(exclude = new Set()){
    const fair = readSwitch(swFair);
    const items = state.items;

    let total = 0;
    const cum = [];
    const map = [];

    for(let i=0;i<items.length;i++){
      if(exclude.has(items[i].label)) continue;
      const w = fair ? 1 : items[i].weight;
      total += w;
      cum.push(total);
      map.push(i);
    }
    if(total <= 0 || !cum.length) return -1;

    let r = Math.random() * total;
    for(let k=0;k<cum.length;k++){
      if(r < cum[k]) return map[k];
    }
    return map[map.length-1];
  }

  /* =========================
     Canvas sizing
  ========================== */
  function dpr(){
    return Math.max(1, Math.min(2, window.devicePixelRatio || 1));
  }

  function resizeWheel(){
    const box = wheel.getBoundingClientRect();
    const scale = dpr();
    wheel.width  = Math.floor(box.width * scale);
    wheel.height = Math.floor(box.height * scale);
    ctx.setTransform(scale, 0, 0, scale, 0, 0);
    draw();
  }

  function resizeConfetti(){
    const scale = dpr();
    confetti.width = Math.floor(window.innerWidth * scale);
    confetti.height = Math.floor(window.innerHeight * scale);
    cctx.setTransform(scale,0,0,scale,0,0);
  }

  /* =========================
     Draw wheel
  ========================== */
  function draw(){
    const box = wheel.getBoundingClientRect();
    const W = box.width;
    const H = box.height;

    ctx.clearRect(0,0,W,H);

    const items = state.items;
    const n = items.length;
    if(n < 2) return;

    const cx = W/2, cy = H/2;
    const radius = Math.min(W,H) * 0.44;
    const slice = (Math.PI*2) / n;

    // outer ring
    ctx.save();
    ctx.beginPath();
    ctx.arc(cx, cy, radius + 12, 0, Math.PI*2);
    ctx.fillStyle = "rgba(255,255,255,.05)";
    ctx.fill();
    ctx.restore();

    ctx.save();
    ctx.translate(cx, cy);
    ctx.rotate(angle);

    for(let i=0;i<n;i++){
      const it = items[i];
      const start = i*slice;
      const end = start + slice;

      ctx.beginPath();
      ctx.moveTo(0,0);
      ctx.arc(0,0,radius,start,end);
      ctx.closePath();
      ctx.fillStyle = it.color;
      ctx.fill();

      ctx.lineWidth = 2;
      ctx.strokeStyle = "rgba(255,255,255,.14)";
      ctx.stroke();

      // label
      ctx.save();
      ctx.rotate(start + slice/2);
      ctx.textAlign = "right";
      ctx.textBaseline = "middle";
      ctx.font = "900 16px system-ui";

      ctx.shadowColor = "rgba(0,0,0,.45)";
      ctx.shadowBlur = 10;
      ctx.fillStyle = "rgba(0,0,0,.75)";
      ctx.fillText(it.label, radius-18, 2);

      ctx.shadowBlur = 0;
      ctx.fillStyle = "rgba(255,255,255,.92)";
      ctx.fillText(it.label, radius-18, 0);

      ctx.restore();
    }

    ctx.restore();

    // inner glow stroke
    ctx.save();
    ctx.beginPath();
    ctx.arc(cx, cy, radius + 1, 0, Math.PI*2);
    ctx.strokeStyle = "rgba(121,226,255,.18)";
    ctx.lineWidth = 2;
    ctx.stroke();
    ctx.restore();
  }

  /* =========================
     Pointer index
  ========================== */
  function normalize(a){
    const TWO = Math.PI*2;
    a = a % TWO;
    if(a < 0) a += TWO;
    return a;
  }

  function indexAtPointer(){
  const n = state.items.length;
  const slice = (Math.PI*2)/n;
  const a = normalize(-angle - Math.PI/2); // oben
  return Math.floor(a / slice) % n;
}

  /* =========================
     Audio (WebAudio)
  ========================== */
  let audioCtx = null;

  function ensureAudio(){
    if(!readSwitch(swSound)) return null;
    const AC = window.AudioContext || window.webkitAudioContext;
    if(!AC) return null;
    if(!audioCtx) audioCtx = new AC();
    if(audioCtx.state === "suspended") audioCtx.resume().catch(()=>{});
    return audioCtx;
  }

  function beep(freq=440, dur=0.05, type="sine", gain=0.02){
    if(!readSwitch(swSound)) return;
    const a = ensureAudio();
    if(!a) return;

    const o = a.createOscillator();
    const g = a.createGain();
    o.type = type;
    o.frequency.value = freq;
    g.gain.value = gain;
    o.connect(g); g.connect(a.destination);
    o.start();
    o.stop(a.currentTime + dur);
  }

  function tickSound(){ beep(880, 0.02, "square", 0.012); }
  function winSound(){
    beep(523.25, 0.08, "sine", 0.03);
    setTimeout(()=>beep(659.25, 0.08, "sine", 0.03), 90);
    setTimeout(()=>beep(783.99, 0.10, "sine", 0.03), 180);
  }

  function vibe(pattern){
    if(!readSwitch(swHaptic)) return;
    if(!navigator.vibrate) return;
    navigator.vibrate(pattern);
  }

  /* =========================
     Confetti
  ========================== */
  let particles = [];

  function fireConfetti(){
    resizeConfetti();
    const W = window.innerWidth;
    const H = window.innerHeight;
    const colors = ["#79e2ff","#6ef3b1","#ffd37a","#ff6b6b","#ffffff","#a78bfa"];
    particles = [];

    for(let i=0;i<170;i++){
      particles.push({
        x: W/2 + rnd(-40,40),
        y: H*0.20 + rnd(-10,10),
        vx: rnd(-6,6),
        vy: rnd(-16,-6),
        g: rnd(0.25,0.45),
        a: rnd(0, Math.PI*2),
        va: rnd(-0.22,0.22),
        s: rnd(2,5),
        c: colors[Math.floor(Math.random()*colors.length)],
        life: rnd(150,230),
      });
    }

    let last = performance.now();
    const step = (t) => {
      const dt = Math.min(32, t-last);
      last = t;

      cctx.clearRect(0,0,window.innerWidth, window.innerHeight);

      particles.forEach(p=>{
        p.x += p.vx * dt/16;
        p.y += p.vy * dt/16;
        p.vy += p.g * dt/16;
        p.a += p.va * dt/16;
        p.life -= dt/16;

        cctx.save();
        cctx.translate(p.x, p.y);
        cctx.rotate(p.a);
        cctx.globalAlpha = clamp(p.life/90, 0, 1);
        cctx.fillStyle = p.c;
        cctx.fillRect(-p.s, -p.s, p.s*2.2, p.s*1.4);
        cctx.restore();
      });

      particles = particles.filter(p => p.life > 0 && p.y < H + 60);

      if(particles.length) requestAnimationFrame(step);
      else cctx.clearRect(0,0,window.innerWidth, window.innerHeight);
    };

    requestAnimationFrame(step);
  }

  /* =========================
     Spin animation
  ========================== */
  function easeOutCubic(t){ return 1 - Math.pow(1-t, 3); }

  function spinToIndex(winIdx, durationSec=6, power=7){
  if(spinning) return;

  ensureAudio();
  spinning = true;

  const n = state.items.length;
  const slice = (Math.PI * 2) / n;

  // Gewinner-Segment-Mitte
  const centerAngle = (winIdx + 0.5) * slice;

  // Pfeil ist OBEN => -90°
  const desiredBase = (-Math.PI/2) - centerAngle;

  const TWO = Math.PI * 2;

  // Startwinkel normalisieren
  const startAngle = angle;
  const startNorm = normalize(startAngle);
  const desiredNorm = normalize(desiredBase);

  // Kleinste Differenz (wir wollen aber gleich "viele" Turns dazu addieren)
  let diff = desiredNorm - startNorm;

  // diff in [0..2π)
  diff = normalize(diff);

  // Wir drehen "clockwise" (negativ), damit es sich wie vorher anfühlt:
  // delta soll negativ sein => diff - 2π ist negativ oder wir ziehen Turns ab.
  // Turns = viele Runden, jedes Mal!
  const minTurns = 8;
  const extraTurns = Math.floor(Math.random() * 5); // 0..4
  const turns = minTurns + extraTurns;

  // delta ist negativ (clockwise): erst viele Umdrehungen, dann auf Ziel
  const delta = -(turns * TWO) + diff;

  const finalAngle = startAngle + delta;

  // Dauer an Turns koppeln (immer "erst schnell, dann langsamer")
  const T = clamp(5200 + turns * 250, 5200, 9000); // ms (5.2s bis max 9s)

  let lastTick = null;
  const t0 = performance.now();

  const frame = (t) => {
    const p = clamp((t - t0)/T, 0, 1);
    const e = easeOutCubic(p);

    angle = startAngle + (finalAngle - startAngle) * e;
    draw();

    const idxNow = indexAtPointer();
    if(idxNow !== lastTick){
      lastTick = idxNow;
      tickSound();
      vibe(8);
    }

    if(p < 1) requestAnimationFrame(frame);
    else{
      spinning = false;
      onWin(winIdx);
    }
  };

  requestAnimationFrame(frame);
}

  function spin(){
    if(state.items.length < 2) return;

    showToast("🎡","Dreht…","Viel Glück 😄");

    // No-Repeat: vermeide letztes Ergebnis, wenn möglich
    let idx = -1;
    const tries = 10;
    for(let i=0;i<tries;i++){
      const candidate = pickIndex();
      if(candidate < 0) continue;
      if(state.noRepeat && state.lastIndex !== null && candidate === state.lastIndex) continue;
      idx = candidate;
      break;
    }
    if(idx < 0) idx = pickIndex();
    if(idx < 0) idx = Math.floor(Math.random()*state.items.length);

    const duration = clamp(5.5 + (state.items.length > 20 ? 0.8 : 0), 4, 9);
    const power = clamp(6 + (state.items.length > 20 ? 1 : 0), 4, 10);

    spinToIndex(idx, duration, power);
  }

  function drawNWinners(){
    const N = clamp(Number(drawCountEl?.value || state.drawCount || 1), 1, 10);
    state.drawCount = N;

    showToast("🏆","Ziehe N","Mehrere Gewinner werden gezogen…");

    const winners = [];
    const used = new Set();

    for(let i=0;i<N;i++){
      const idx = pickIndex(used);
      if(idx < 0) break;
      winners.push(state.items[idx]);
      used.add(state.items[idx].label);
    }

    if(!winners.length){
      winnerText.textContent = "—";
      winnerSub.textContent = "Keine Gewinner (zu wenig Einträge)";
      showToast("⚠️","Zu wenig Einträge","Für N Gewinner brauchst du genug Optionen.");
      return;
    }

    // Banner
    winnerBadge.textContent = "🏆";
    winnerText.textContent = winners.map(w=>w.label).join(" · ");
    winnerSub.textContent = `N=${winners.length} · ${fmtTime()}`;

    // History
    state.spins++;
    state.history.unshift({ t: fmtTime(), label: winners.map(w=>w.label).join(" · ") });
    state.history = state.history.slice(0, 20);

    winSound();
    vibe([20,30,20]);
    fireConfetti();

    renderHistory();
    updateUI();
    save();
  }

  function onWin(winIdx){
    const win = state.items[winIdx];
    if(!win) return;

    state.lastWinner = win.label;
    state.lastIndex = winIdx;
    state.spins++;

    // Banner
    winnerBadge.textContent = "🎯";
    winnerText.textContent  = win.label;
    winnerSub.textContent   = `${readSwitch(swFair) ? "Fair" : "Gewichtet"} · ${fmtTime()}`;

    // History
    state.history.unshift({ t: fmtTime(), label: win.label });
    state.history = state.history.slice(0, 20);

    // Remove Winner mode
    if(state.removeWinnerMode){
      state.items.splice(winIdx, 1);
      if(state.items.length < 2){
        state.items = [
          {label:"Option A", weight:1, color:PALETTE[0]},
          {label:"Option B", weight:1, color:PALETTE[1]},
        ];
      }
      entriesInput.value = state.items.map(it => `${it.label} | ${it.weight}`).join("\n");
    }

    winSound();
    vibe([20,30,20]);
    fireConfetti();

    renderHistory();
    updateUI();
    draw();
    save();
  }

  /* =========================
     History render + stats
  ========================== */
  function renderHistory(){
    historyList.innerHTML = "";

    if(!state.history.length){
      historyList.innerHTML = `
        <div class="hItem">
          <div class="hLeft">
            <div class="hBadge">✨</div>
            <div class="hText">
              <b>Noch keine Ergebnisse</b>
              <small>Dreh das Rad 😄</small>
            </div>
          </div>
          <div class="hRight">—</div>
        </div>
      `;
      return;
    }

    for(const h of state.history){
      const row = document.createElement("div");
      row.className = "hItem";
      row.innerHTML = `
        <div class="hLeft">
          <div class="hBadge">🎯</div>
          <div class="hText">
            <b title="${escapeHtml(h.label)}">${escapeHtml(h.label)}</b>
            <small>${escapeHtml(h.t)}</small>
          </div>
        </div>
        <div class="hRight">
          <button class="btn" style="min-height:40px; padding:10px 12px; border-radius:14px;" type="button">📋</button>
        </div>
      `;
      row.querySelector("button").addEventListener("click", async ()=>{
        await copyText(h.label);
        showToast("📋","Kopiert", "Ergebnis in Zwischenablage.");
      });
      historyList.appendChild(row);
    }
  }

  function topResultText(){
    const counts = {};
    for(const h of (state.history || [])){
      const parts = String(h.label||"").split("·").map(s=>s.trim()).filter(Boolean);
      for(const p of parts){
        counts[p] = (counts[p]||0) + 1;
      }
    }
    const entries = Object.entries(counts);
    if(!entries.length) return "—";
    entries.sort((a,b)=>b[1]-a[1]);
    const [name, c] = entries[0];
    const total = entries.reduce((sum, [,v])=>sum+v, 0) || 1;
    const pct = Math.round((c/total)*100);
    return `${name} (${pct}%)`;
  }

  function updateUI(){
    chipCount.textContent = String(state.items.length);
    chipSpins.textContent = String(state.spins);
    chipMode.textContent  = readSwitch(swFair) ? "Fair" : "Gewichtet";

    statSpins.textContent = String(state.spins);
    statItems.textContent = String(state.items.length);
    statTop.textContent = topResultText();

    btnRemoveWinner.textContent = state.removeWinnerMode ? "➕ Gewinner behalten" : "➖ Gewinner entfernen";
    btnNoRepeat.textContent = state.noRepeat ? "🧠 No-Repeat: ON" : "🧠 No-Repeat: OFF";
  }

  /* =========================
     Auto Spin
  ========================== */
  function updateAutoSpin(){
    if(autoTimer){ clearInterval(autoTimer); autoTimer = null; }

    const sec = clamp(Number(autoEveryEl?.value || 0), 0, 120);
    state.autoEvery = sec;

    if(sec > 0){
      btnAuto.textContent = "⏹️ Auto Stop";
      autoTimer = setInterval(()=>{
        if(!spinning) spin();
      }, sec * 1000);
      showToast("⏱️","Auto-Spin aktiv", `${sec}s Intervall`);
    }else{
      btnAuto.textContent = "⏱️ Auto";
      showToast("⏱️","Auto-Spin aus", "0 Sekunden");
    }
    save();
  }

  /* =========================
     Export / Import / Share
  ========================== */
  function exportConfig(){
    const cfg = {
      entries: entriesInput.value,
      fair: readSwitch(swFair),
      sound: readSwitch(swSound),
      haptic: readSwitch(swHaptic),
      historyEnabled: readSwitch(swHistory),
      removeWinnerMode: state.removeWinnerMode,
      noRepeat: state.noRepeat,
      autoEvery: state.autoEvery,
      drawCount: state.drawCount,
      theme: document.documentElement.getAttribute("data-theme") || "dark"
    };
    return JSON.stringify(cfg, null, 2);
  }

  function importConfig(obj){
    if(!obj || typeof obj !== "object") return false;

    if(typeof obj.entries === "string") entriesInput.value = obj.entries;
    setSwitch(swFair, !!obj.fair);
    setSwitch(swSound, obj.sound !== false);
    setSwitch(swHaptic, obj.haptic !== false);
    setSwitch(swHistory, obj.historyEnabled !== false);

    state.removeWinnerMode = !!obj.removeWinnerMode;
    state.noRepeat = obj.noRepeat !== false;
    state.autoEvery = clamp(Number(obj.autoEvery || 0), 0, 120);
    state.drawCount = clamp(Number(obj.drawCount || 1), 1, 10);

    autoEveryEl.value = String(state.autoEvery);
    drawCountEl.value = String(state.drawCount);

    if(obj.theme === "light" || obj.theme === "dark"){
      document.documentElement.setAttribute("data-theme", obj.theme);
    }

    state.items = parseItems(entriesInput.value);
    draw();
    renderHistory();
    updateUI();
    save();
    return true;
  }

  function shareLink(){
    const cfg = exportConfig();
    const b64 = btoa(unescape(encodeURIComponent(cfg)))
      .replace(/\+/g,"-").replace(/\//g,"_").replace(/=+$/,"");
    const url = new URL(location.href);
    url.searchParams.set("c", b64);
    return url.toString();
  }

  function tryLoadFromURL(){
    const qs = new URLSearchParams(location.search);
    const c = qs.get("c");
    if(!c) return false;

    let str = c.replace(/-/g,"+").replace(/_/g,"/");
    const pad = str.length % 4;
    if(pad) str += "=".repeat(4-pad);

    try{
      const json = decodeURIComponent(escape(atob(str)));
      const obj = JSON.parse(json);
      importConfig(obj);
      showToast("🔗","Share geladen","Konfiguration aus dem Link übernommen.");
      return true;
    }catch(e){
      showToast("⚠️","Share-Link defekt","Konnte Konfiguration nicht laden.");
      return false;
    }
  }

  /* =========================
     Events
  ========================== */
  function bindSwitch(el){
    el.addEventListener("click", ()=>{
      setSwitch(el, !readSwitch(el));

      if(el === swHistory && !readSwitch(swHistory)){
        clearSaved();
        showToast("🧹","Speichern aus","Lokale Daten gelöscht.");
      }else{
        showToast("⚙️","Einstellung", "Aktualisiert.");
      }

      updateUI();
      draw();
      save();
    });
  }

  btnSpin.addEventListener("click", spin);
  capGo.addEventListener("click", spin);

  btnDrawN.addEventListener("click", drawNWinners);

  btnNoRepeat.addEventListener("click", ()=>{
    state.noRepeat = !state.noRepeat;
    updateUI();
    save();
    showToast("🧠","No-Repeat", state.noRepeat ? "Aktiv" : "Aus");
  });

  btnAuto.addEventListener("click", ()=>{
    if(state.autoEvery > 0){
      autoEveryEl.value = "0";
      updateAutoSpin();
    }else{
      if(Number(autoEveryEl.value||0) === 0) autoEveryEl.value = "3";
      updateAutoSpin();
    }
  });

  autoEveryEl.addEventListener("input", updateAutoSpin);

  drawCountEl.addEventListener("input", ()=>{
    state.drawCount = clamp(Number(drawCountEl.value||1), 1, 10);
    save();
  });

  btnRemoveWinner.addEventListener("click", ()=>{
    state.removeWinnerMode = !state.removeWinnerMode;
    updateUI();
    save();
    showToast("➖","Gewinner entfernen", state.removeWinnerMode ? "Aktiv" : "Aus");
  });

  btnCopy.addEventListener("click", async ()=>{
    if(!state.lastWinner){
      showToast("ℹ️","Noch kein Ergebnis","Dreh zuerst das Rad.");
      return;
    }
    await copyText(state.lastWinner);
    winnerSub.textContent = "Kopiert ✓";
    showToast("📋","Kopiert", "Letztes Ergebnis in Zwischenablage.");
  });

  btnReset.addEventListener("click", ()=>{
    state.spins = 0;
    state.history = [];
    state.lastWinner = null;
    state.lastIndex = null;
    state.removeWinnerMode = false;

    state.items = parseItems(entriesInput.value);
    renderHistory();
    updateUI();
    draw();

    winnerBadge.textContent = "🎯";
    winnerText.textContent = "—";
    winnerSub.textContent = "Reset durchgeführt";

    if(!readSwitch(swHistory)) clearSaved();
    save();
    showToast("↺","Reset","Alles zurückgesetzt.");
  });

  entriesInput.addEventListener("input", ()=>{
    state.items = parseItems(entriesInput.value);
    draw();
    updateUI();
    save();
  });

  bindSwitch(swFair);
  bindSwitch(swSound);
  bindSwitch(swHaptic);
  bindSwitch(swHistory);

  toggleTheme.addEventListener("click", ()=>{
    const root = document.documentElement;
    const cur = root.getAttribute("data-theme") || "dark";
    root.setAttribute("data-theme", cur === "dark" ? "light" : "dark");
    save();
    showToast("🌙","Theme", root.getAttribute("data-theme")==="dark" ? "Dark" : "Light");
  });

  btnFullscreen.addEventListener("click", ()=>{
    if(!document.fullscreenElement){
      document.documentElement.requestFullscreen?.().catch(()=>{});
    }else{
      document.exitFullscreen?.().catch(()=>{});
    }
  });

  btnExport.addEventListener("click", async ()=>{
    const json = exportConfig();
    await copyText(json);
    showToast("⬇️","Export", "JSON kopiert ✓");
  });

  btnImport.addEventListener("click", ()=>{
    const raw = prompt("Config JSON einfügen:");
    if(!raw) return;
    try{
      const obj = JSON.parse(raw);
      const ok = importConfig(obj);
      showToast(ok ? "⬆️" : "⚠️", ok ? "Import ok" : "Import fehlgeschlagen", ok ? "Konfiguration übernommen." : "Bitte JSON prüfen.");
    }catch(e){
      showToast("⚠️","Import fehlgeschlagen","Ungültiges JSON.");
    }
  });

  btnShare.addEventListener("click", async ()=>{
    const url = shareLink();
    await copyText(url);
    showToast("🔗","Share-Link", "Link kopiert ✓");
  });

  presetSelect.addEventListener("change", ()=>{
    const v = presetSelect.value;
    if(v === "custom") return;
    applyPreset(v);
    presetSelect.value = "custom";
  });

  btnShuffle.addEventListener("click", ()=>{
    for(let i=state.items.length-1;i>0;i--){
      const j = Math.floor(Math.random()*(i+1));
      [state.items[i], state.items[j]] = [state.items[j], state.items[i]];
    }
    entriesInput.value = state.items.map(it=>`${it.label} | ${it.weight}`).join("\n");
    draw();
    updateUI();
    save();
    showToast("🔀","Gemischt","Segmente neu gemischt.");
  });

  btnColors.addEventListener("click", ()=>{
    state.items.forEach((it,i)=> it.color = PALETTE[i % PALETTE.length]);
    draw();
    save();
    showToast("🎨","Farben","Neue Farben vergeben.");
  });

  // keyboard shortcuts
  window.addEventListener("keydown", (e)=>{
    const tag = e.target?.tagName || "";
    const inField = ["INPUT","TEXTAREA","SELECT"].includes(tag);
    if(inField) return;

    if(e.key === " " || e.key === "Enter"){ e.preventDefault(); spin(); }
    if(e.key.toLowerCase() === "f"){ btnFullscreen.click(); }
    if(e.key.toLowerCase() === "t"){ toggleTheme.click(); }
    if(e.key.toLowerCase() === "n"){ drawNWinners(); }
    if(e.key.toLowerCase() === "r"){ btnReset.click(); }
    if(e.key === "Escape"){
      if(document.fullscreenElement) document.exitFullscreen?.().catch(()=>{});
    }
  });

  /* =========================
     Init
  ========================== */
  function init(){
    // URL config priority
    const loadedFromURL = tryLoadFromURL();

    if(!loadedFromURL){
      const saved = load();
      if(saved){
        if(typeof saved.entriesInput === "string") entriesInput.value = saved.entriesInput;
        setSwitch(swFair, !!saved.fair);
        setSwitch(swSound, saved.sound !== false);
        setSwitch(swHaptic, saved.haptic !== false);
        setSwitch(swHistory, saved.historyEnabled !== false);

        state.history = Array.isArray(saved.history) ? saved.history : [];
        state.spins = Number(saved.spins || 0);
        state.lastWinner = saved.lastWinner || null;
        state.removeWinnerMode = !!saved.removeWinnerMode;
        state.noRepeat = saved.noRepeat !== false;
        state.autoEvery = clamp(Number(saved.autoEvery || 0), 0, 120);
        state.drawCount = clamp(Number(saved.drawCount || 1), 1, 10);

        autoEveryEl.value = String(state.autoEvery);
        drawCountEl.value = String(state.drawCount);

        if(saved.theme === "light" || saved.theme === "dark"){
          document.documentElement.setAttribute("data-theme", saved.theme);
        }
      }
    }

    state.items = parseItems(entriesInput.value);

    // Banner init
    winnerBadge.textContent = "🎯";
    winnerText.textContent  = state.lastWinner || "—";
    winnerSub.textContent   = state.lastWinner ? `Letztes Ergebnis · ${fmtTime()}` : "—";

    renderHistory();
    updateUI();

    resizeWheel();
    resizeConfetti();
    draw();

    window.addEventListener("resize", ()=>{
      resizeWheel();
      resizeConfetti();
    });

    // auto spin init
    updateAutoSpin();

    // Save initial
    save();
  }

  init();

})();
</script>

<!-- PART 3/4 Ende -->
<!-- PART 4/4 – Datei-Ende + SEO FAQ JSON-LD -->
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
        "text":"Du trägst deine Optionen als Zeilen ein (optional mit Gewichtung über \"Name | Zahl\"). Danach klickst du auf „Drehen“ oder „GO“. Das Rad wählt per Zufall ein Segment aus und zeigt das Ergebnis an."
      }
    },
    {
      "@type":"Question",
      "name":"Was bedeutet „Fairer Modus“?",
      "acceptedAnswer":{
        "@type":"Answer",
        "text":"Im fairen Modus haben alle Einträge die gleiche Chance – unabhängig von einer Gewichtung. Ist der faire Modus aus, werden Gewichtungen berücksichtigt."
      }
    },
    {
      "@type":"Question",
      "name":"Was ist „No-Repeat“?",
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
        "text":"Ja. Stelle „N Gewinner“ ein und klicke auf „Ziehe N“. Es werden mehrere unterschiedliche Gewinner gezogen (ohne Duplikate)."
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
        "text":"Wenn „Verlauf speichern“ aktiv ist, werden Einträge, Einstellungen und Ergebnisse lokal im Browser gespeichert (LocalStorage). Es werden keine Daten an einen Server übertragen."
      }
    },
    {
      "@type":"Question",
      "name":"Wie funktioniert der Share-Link?",
      "acceptedAnswer":{
        "@type":"Answer",
        "text":"Mit „Share“ wird ein Link kopiert, der deine Konfiguration enthält. Öffnet jemand den Link, wird das Rad automatisch mit deinen Einstellungen geladen."
      }
    },
    {
      "@type":"Question",
      "name":"Wie importiere oder exportiere ich meine Einstellungen?",
      "acceptedAnswer":{
        "@type":"Answer",
        "text":"Mit „Export“ kopierst du ein JSON deiner Konfiguration. Mit „Import“ kannst du ein JSON wieder einfügen und laden."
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