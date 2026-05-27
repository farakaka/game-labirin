<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Game Labirin</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',sans-serif;background:#0f172a;color:#e2e8f0;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;min-height:100vh;padding:1.5rem 1rem}
h1{font-size:1.6rem;margin-bottom:1rem;letter-spacing:1px;color:#f8fafc}
#hud{display:flex;gap:12px;margin-bottom:1rem;flex-wrap:wrap;justify-content:center}
.badge{background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.12);border-radius:8px;padding:6px 16px;font-size:14px;color:#94a3b8}
.badge span{color:#f8fafc;font-weight:600}
canvas{display:block;border:2px solid rgba(255,255,255,0.12);border-radius:12px}
#controls{display:grid;grid-template-columns:repeat(3,52px);grid-template-rows:repeat(2,52px);gap:6px;margin-top:1rem}
#controls button{width:52px;height:52px;border:1px solid rgba(255,255,255,0.15);border-radius:10px;background:rgba(255,255,255,0.06);color:#f8fafc;font-size:20px;cursor:pointer;transition:background .1s,transform .1s}
#controls button:hover{background:rgba(255,255,255,0.14)}
#controls button:active{transform:scale(0.93)}
#msg{margin-top:1rem;font-size:14px;color:#64748b;text-align:center;min-height:20px;max-width:360px}
#win-msg{margin-top:.5rem;font-size:1.1rem;color:#4ade80;font-weight:600;min-height:24px;text-align:center}
#new-btn{margin-top:1rem;padding:9px 28px;border:1px solid rgba(255,255,255,0.2);border-radius:10px;background:rgba(255,255,255,0.07);color:#f8fafc;font-size:14px;cursor:pointer;transition:background .15s}
#new-btn:hover{background:rgba(255,255,255,0.14)}
.legend{display:flex;gap:16px;margin-top:.75rem;font-size:12px;color:#64748b}
.legend-item{display:flex;align-items:center;gap:6px}
.dot{width:14px;height:14px;border-radius:50%}
</style>
</head>
<body>
<h1>🌀 Game Labirin</h1>

<div id="hud">
  <div class="badge">Langkah: <span id="steps">0</span></div>
  <div class="badge">Level: <span id="lvl">1</span></div>
  <div class="badge">Ukuran: <span id="sz">15×15</span></div>
</div>

<canvas id="c"></canvas>

<div class="legend">
  <div class="legend-item"><div class="dot" style="background:#3b82f6"></div> Start</div>
  <div class="legend-item"><div class="dot" style="background:#ec4899"></div> Kamu</div>
  <div class="legend-item"><div class="dot" style="background:#22c55e"></div> Finish</div>
</div>

<div id="controls">
  <div></div>
  <button id="btn-up"    aria-label="Atas">&#8593;</button>
  <div></div>
  <button id="btn-left"  aria-label="Kiri">&#8592;</button>
  <button id="btn-down"  aria-label="Bawah">&#8595;</button>
  <button id="btn-right" aria-label="Kanan">&#8594;</button>
</div>

<div id="msg">Gunakan tombol di atas atau &#8593;&#8595;&#8592;&#8594; keyboard!</div>
<div id="win-msg"></div>
<button id="new-btn">&#x21BA; Labirin Baru</button>

<script>
const CELL = 28;
let COLS = 15, ROWS = 15;
let W, H, canvas, ctx, grid, player, steps, won, level = 1;

function init() {
  canvas = document.getElementById('c');
  ctx = canvas.getContext('2d');
  newGame();
}

function setSize() {
  W = COLS * CELL; H = ROWS * CELL;
  canvas.width = W; canvas.height = H;
  document.getElementById('sz').textContent = COLS + '×' + ROWS;
}

function mkGrid() {
  grid = [];
  for (let r = 0; r < ROWS; r++) {
    grid[r] = [];
    for (let c = 0; c < COLS; c++)
      grid[r][c] = { top:true, right:true, bottom:true, left:true, visited:false };
  }
}

function carve(r, c) {
  grid[r][c].visited = true;
  const dirs = shuffle([0,1,2,3]);
  const DR = [-1,0,1,0], DC = [0,1,0,-1];
  const OPP = ['bottom','left','top','right'];
  const WALLS = ['top','right','bottom','left'];
  for (const d of dirs) {
    const nr = r + DR[d], nc = c + DC[d];
    if (nr >= 0 && nr < ROWS && nc >= 0 && nc < COLS && !grid[nr][nc].visited) {
      grid[r][c][WALLS[d]] = false;
      grid[nr][nc][OPP[d]] = false;
      carve(nr, nc);
    }
  }
}

function shuffle(a) {
  for (let i = a.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [a[i], a[j]] = [a[j], a[i]];
  }
  return a;
}

function newGame() {
  if (level > 1) {
    if (level <= 3) { COLS = 19; ROWS = 19; }
    else if (level <= 6) { COLS = 23; ROWS = 23; }
    else { COLS = 27; ROWS = 27; }
  } else { COLS = 15; ROWS = 15; }
  setSize();
  mkGrid();
  carve(0, 0);
  player = { r: 0, c: 0 };
  steps = 0; won = false;
  document.getElementById('steps').textContent = 0;
  document.getElementById('msg').textContent = 'Gunakan tombol di atas atau keyboard!';
  document.getElementById('win-msg').textContent = '';
  draw();
}

function draw() {
  ctx.fillStyle = '#1e293b';
  ctx.fillRect(0, 0, W, H);

  for (let r = 0; r < ROWS; r++)
    for (let c = 0; c < COLS; c++) {
      ctx.fillStyle = '#0f172a';
      ctx.fillRect(c*CELL+1, r*CELL+1, CELL-2, CELL-2);
    }

  ctx.strokeStyle = '#475569';
  ctx.lineWidth = 4.0;
  for (let r = 0; r < ROWS; r++)
    for (let c = 0; c < COLS; c++) {
      const x = c*CELL, y = r*CELL, cell = grid[r][c];
      ctx.beginPath();
      if (cell.top)    { ctx.moveTo(x,y);      ctx.lineTo(x+CELL,y); }
      if (cell.right)  { ctx.moveTo(x+CELL,y); ctx.lineTo(x+CELL,y+CELL); }
      if (cell.bottom) { ctx.moveTo(x,y+CELL); ctx.lineTo(x+CELL,y+CELL); }
      if (cell.left)   { ctx.moveTo(x,y);      ctx.lineTo(x,y+CELL); }
      ctx.stroke();
    }

  roundRect(0, 0, CELL, CELL, '#1d4ed8', 4);
  drawLabel(0, 0, 'S', '#93c5fd');

  roundRect((COLS-1)*CELL, (ROWS-1)*CELL, CELL, CELL, '#15803d', 4);
  drawLabel((COLS-1)*CELL, (ROWS-1)*CELL, 'F', '#86efac');

  const px = player.c*CELL + CELL/2, py = player.r*CELL + CELL/2;
  ctx.beginPath();
  ctx.arc(px, py, CELL/2 - 4, 0, Math.PI*2);
  ctx.fillStyle = '#db2777';
  ctx.fill();
  ctx.fillStyle = '#fce7f3';
  ctx.font = 'bold 13px sans-serif';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';
  ctx.fillText('●', px, py);
}

function roundRect(x, y, w, h, color, r) {
  ctx.fillStyle = color;
  ctx.beginPath();
  ctx.roundRect(x+2, y+2, w-4, h-4, r);
  ctx.fill();
}

function drawLabel(x, y, txt, color) {
  ctx.fillStyle = color;
  ctx.font = 'bold 12px sans-serif';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';
  ctx.fillText(txt, x + CELL/2, y + CELL/2);
}

function move(dr, dc) {
  if (won) return;
  const { r, c } = player, cell = grid[r][c];
  if (dr===-1 && cell.top)    return;
  if (dr=== 1 && cell.bottom) return;
  if (dc===-1 && cell.left)   return;
  if (dc=== 1 && cell.right)  return;
  player.r += dr; player.c += dc;
  steps++;
  document.getElementById('steps').textContent = steps;
  draw();
  if (player.r === ROWS-1 && player.c === COLS-1) {
    won = true;
    level++;
    document.getElementById('lvl').textContent = level;
    document.getElementById('win-msg').textContent =
      '🎉 Selamat! Selesai dalam ' + steps + ' langkah! Level ' + level + ' menanti...';
    document.getElementById('msg').textContent = 'Klik "Labirin Baru" untuk lanjut!';
  }
}

document.addEventListener('keydown', e => {
  const map = { ArrowUp:[-1,0], ArrowDown:[1,0], ArrowLeft:[0,-1], ArrowRight:[0,1] };
  if (map[e.key]) { e.preventDefault(); move(...map[e.key]); }
});

document.getElementById('btn-up').onclick    = () => move(-1, 0);
document.getElementById('btn-down').onclick  = () => move( 1, 0);
document.getElementById('btn-left').onclick  = () => move( 0,-1);
document.getElementById('btn-right').onclick = () => move( 0, 1);
document.getElementById('new-btn').onclick   = () => newGame();

init();
</script>
</body>
</html>
