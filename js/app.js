/**
 * Gluecksrad Deluxe - Main Application
 * Sven Gauditz - gauditz.com
 */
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
  const importFileInput = $("#importFile");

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
        lastResultText: state.lastResultText,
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
    lastResultText: null,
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

      cctx.clearRect(0, 0, confetti.width, confetti.height);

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
      else cctx.clearRect(0, 0, confetti.width, confetti.height);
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
      state.lastResultText = null;
      showToast("⚠️","Zu wenig Einträge","Für N Gewinner brauchst du genug Optionen.");
      return;
    }

    // Banner
    const resultStr = winners.map(w=>w.label).join(" · ");
    state.lastResultText = resultStr;
    winnerBadge.textContent = "🏆";
    winnerText.textContent = resultStr;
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
    state.lastResultText = win.label;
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
    if(!state.lastResultText){
      showToast("ℹ️","Noch kein Ergebnis","Dreh zuerst das Rad.");
      return;
    }
    await copyText(state.lastResultText);
    winnerSub.textContent = "Kopiert ✓";
    showToast("📋","Kopiert", "Ergebnis in Zwischenablage.");
  });

  btnReset.addEventListener("click", ()=>{
    state.spins = 0;
    state.history = [];
    state.lastWinner = null;
    state.lastIndex = null;
    state.lastResultText = null;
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

  function doImportFromText(raw){
    if(!raw || !raw.trim()) return false;
    try{
      const obj = JSON.parse(raw);
      return importConfig(obj);
    }catch(e){
      return false;
    }
  }

  btnImport.addEventListener("click", ()=>{
    if(importFileInput){
      importFileInput.value = "";
      importFileInput.click();
    }else{
      const raw = prompt("Config JSON einfügen:");
      const ok = doImportFromText(raw || "");
      showToast(ok ? "⬆️" : "⚠️", ok ? "Import ok" : "Import fehlgeschlagen", ok ? "Konfiguration übernommen." : "Ungültiges JSON.");
    }
  });

  if(importFileInput){
    importFileInput.addEventListener("change", ()=>{
      const file = importFileInput.files?.[0];
      if(!file) return;
      const reader = new FileReader();
      reader.onload = ()=>{
        const ok = doImportFromText(reader.result);
        showToast(ok ? "⬆️" : "⚠️", ok ? "Import ok" : "Import fehlgeschlagen", ok ? "Konfiguration übernommen." : "Bitte JSON-Datei prüfen.");
      };
      reader.readAsText(file, "utf-8");
    });
  }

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
        state.lastResultText = saved.lastResultText || null;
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
    winnerText.textContent  = state.lastResultText || state.lastWinner || "—";
    winnerSub.textContent   = (state.lastResultText || state.lastWinner) ? `Letztes Ergebnis · ${fmtTime()}` : "—";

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
